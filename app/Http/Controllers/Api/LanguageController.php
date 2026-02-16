<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LanguageController extends Controller
{
    // GET all languages (PUBLIC)
    public function index()
    {
        $languages = Language::all();

        return response()->json([
            'success' => true,
            'data' => $languages
        ], 200);
    }

    // GET single language (PUBLIC)
    public function show($id)
    {
        $language = Language::with('courses')->find($id);

        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'Language not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $language
        ], 200);
    }

    // POST create language (ADMIN ONLY)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:languages,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $language = Language::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Language created successfully',
            'data' => $language
        ], 201);
    }

    // PUT update language (ADMIN ONLY)
    public function update(Request $request, $id)
    {
        $language = Language::find($id);

        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'Language not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:languages,name,' . $id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $language->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Language updated successfully',
            'data' => $language
        ], 200);
    }

    // DELETE language (ADMIN ONLY)
    public function destroy($id)
    {
        $language = Language::find($id);

        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'Language not found'
            ], 404);
        }

        $language->delete();

        return response()->json([
            'success' => true,
            'message' => 'Language deleted successfully'
        ], 200);
    }
}