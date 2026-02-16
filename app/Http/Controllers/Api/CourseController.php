<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    // mengambil semua course dengan filter dan pagination (PUBLIC)
    public function index(Request $request)
    {
        $query = Course::with(['topic', 'language', 'creator']);

        // Filter berdasarkan topik
        if ($request->has('topic_id')) {
            $query->where('topic_id', $request->topic_id);
        }

        // Filter berdasarkan bahasa
        if ($request->has('language_id')) {
            $query->where('language_id', $request->language_id);
        }

        // Filter berdasarkan level
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // Search berdasarkan judul
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $courses = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $courses
        ], 200);
    }

    // mengambil detail course berdasarkan id (PUBLIC)
    public function show($id)
    {
        $course = Course::with(['topic', 'language', 'creator'])->find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $course
        ], 200);
    }

    // membuat course baru (Admin only)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic_id' => 'required|exists:topics,id',
            'language_id' => 'required|exists:languages,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'thumbnail_url' => 'required|string|url',
            'level' => 'required|in:ALL LEVEL,BEGINNER,INTERMEDIATE,ADVANCE'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $course = Course::create([
            'topic_id' => $request->topic_id,
            'language_id' => $request->language_id,
            'created_by_id' => auth()->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'price' => $request->price,
            'discount_rate' => $request->discount_rate ?? 0,
            'thumbnail_url' => $request->thumbnail_url,
            'level' => $request->level
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'data' => $course->load(['topic', 'language', 'creator'])
        ], 201);
    }

    // melakukan update course (Admin only)
    public function update(Request $request, $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'topic_id' => 'sometimes|required|exists:topics,id',
            'language_id' => 'sometimes|required|exists:languages,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'short_description' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'thumbnail_url' => 'sometimes|required|string|url',
            'level' => 'sometimes|required|in:ALL LEVEL,BEGINNER,INTERMEDIATE,ADVANCE'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $course->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Course updated successfully',
            'data' => $course->load(['topic', 'language', 'creator'])
        ], 200);
    }

    // melakukan hapus course (Admin only)
    public function destroy($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully'
        ], 200);
    }
}