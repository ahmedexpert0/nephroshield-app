<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class OptimizeImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public $timeout = 120;
    public $tries = 3;

    protected $imagePath;
    protected $disk;

    public function __construct($imagePath, $disk = 'public')
    {
        $this->imagePath = $imagePath;
        $this->disk = $disk;
    }

    public function handle()
    {
        try {
            $fullPath = Storage::disk($this->disk)->path($this->imagePath);
            
            if (!file_exists($fullPath)) {
                Log::warning("Image not found: {$this->imagePath}");
                return;
            }

            // Optimize image
            $img = Image::make($fullPath);
            
            // Resize if too large (max 1200px width)
            if ($img->width() > 1200) {
                $img->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            
            // Compress with 75% quality
            $img->encode(null, 75);
            
            // Save optimized version
            $optimizedPath = str_replace('.', '_optimized.', $this->imagePath);
            Storage::disk($this->disk)->put($optimizedPath, (string) $img);
            
            // Replace original with optimized (optional)
            // Storage::disk($this->disk)->put($this->imagePath, (string) $img);
            
            Log::info("Image optimized successfully: {$this->imagePath}");
            
        } catch (\Exception $e) {
            Log::error("Image optimization failed: {$e->getMessage()}");
            $this->fail($e);
        }
    }
}