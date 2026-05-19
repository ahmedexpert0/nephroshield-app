<?php

namespace App\Http\Controllers;

use App\Jobs\OptimizeImageJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $file = $request->file('image');
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads/images', $filename, 'public');
        
        // Dispatch queue job for optimization
        OptimizeImageJob::dispatch($path);
        
        return response()->json([
            'message' => 'Image uploaded successfully',
            'path' => Storage::url($path),
            'optimizing' => true
        ]);
    }
    
    // Bulk optimize existing images
    public function bulkOptimize()
    {
        $images = Storage::disk('public')->files('images');
        
        foreach ($images as $image) {
            if (!str_contains($image, '_optimized')) {
                OptimizeImageJob::dispatch($image);
            }
        }
        
        return response()->json([
            'message' => 'Optimization jobs dispatched',
            'count' => count($images)
        ]);
    }
}