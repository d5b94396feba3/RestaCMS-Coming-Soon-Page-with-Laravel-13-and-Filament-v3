<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function uploadImage(Request $request)
    {
        try {
            $request->validate([
                'upload' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            ]);

            if ($request->hasFile('upload')) {
                // Ensure storage/app/public/pages directory exists
                $targetDir = storage_path('app/public/pages');
                if (! File::exists($targetDir)) {
                    File::makeDirectory($targetDir, 0775, true, true);
                }

                // Store file in storage/app/public/pages
                $path = $request->file('upload')->store('pages', 'public');

                // Return full public URL required by CKEditor
                return response()->json([
                    'url' => asset('storage/' . $path)
                ]);
            }

            return response()->json([
                'error' => ['message' => 'No image file uploaded.']
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'error' => ['message' => 'Upload failed: ' . $e->getMessage()]
            ], 500);
        }
    }
}