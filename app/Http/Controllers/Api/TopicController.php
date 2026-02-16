<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TopicController extends Controller
{
    // GET semua topics (PUBLIC)
    public function index()
    {
        $topics = Topic::whereNull('parent_id')
            ->with(['children'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Topics retrieved successfully',
            'data' => $topics
        ], 200);
    }

    // GET single topic (PUBLIC)
    public function show($id)
    {
        $topic = Topic::with(['parent', 'children'])->find($id);

        if (!$topic) {
            return response()->json([
                'success' => false,
                'message' => 'Topic not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Topic retrieved successfully',
            'data' => $topic
        ], 200);
    }

    // POST create topic (ADMIN ONLY)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:topics,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $topic = Topic::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Topic created successfully',
            'data' => $topic
        ], 201);
    }

    // PUT update topic (ADMIN ONLY)
    public function update(Request $request, $id)
    {
        $topic = Topic::find($id);

        if (!$topic) {
            return response()->json([
                'success' => false,
                'message' => 'Topic not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:topics,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validasi circular reference
        if ($request->has('parent_id') && $request->parent_id == $id) {
            return response()->json([
                'success' => false,
                'message' => 'Topic cannot be its own parent'
            ], 422);
        }

        $topic->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Topic updated successfully',
            'data' => $topic->fresh(['parent', 'children'])
        ], 200);
    }

    // DELETE topic (ADMIN ONLY)
    public function destroy($id)
    {
        $topic = Topic::find($id);

        if (!$topic) {
            return response()->json([
                'success' => false,
                'message' => 'Topic not found'
            ], 404);
        }

        // Check jika ada children
        if ($topic->children()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete topic with subtopics. Delete subtopics first.'
            ], 422);
        }

        // Check jika ada courses
        if ($topic->courses()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete topic with associated courses.'
            ], 422);
        }

        $topic->delete();

        return response()->json([
            'success' => true,
            'message' => 'Topic deleted successfully'
        ], 200);
    }
}