<?php

namespace App\Lib\Traits;

use App\Models\File;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;

trait FileTrait
{

    private function createWebPFile($image_file, $file_name, $fileable_id, $fileable_type, $directory, $resize_type, $width, $height = null): string
    {
        $file_name = str_replace('.jpg', '.webp', $file_name);
        $file_name = str_replace('.png', '.webp', $file_name);
        if ($resize_type === 'fixed') {
            $image_file->resize($width, $height);
        } else {
            $image_file->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
            });
        }
        $image_file->save(storage_path('app/public/' . $directory . $file_name));
        $image_file->reset();
        File::query()->create
        ([
            'fileable_id' => $fileable_id,
            'fileable_type' => $fileable_type,
            'path' => $directory . $file_name
        ]);
        return $directory . $file_name;
    }

    private function resizeImg(
        $key,
        $sizes,
        $option_size,
        $main_file_name,
        $webp,
        $image_file,
        $fileable_id,
        $fileable_type,
        $directory
    ): array
    {
        $alternatives = [];
        foreach ($sizes as $size_key => $size) {
            $file_name = $key . '-' . $size_key . '-' . $main_file_name;
            if ($webp) {
                $alternatives[$size_key . '_webp'] = $this->createWebPFile
                (
                    $image_file,
                    $file_name,
                    $fileable_id,
                    $fileable_type,
                    $directory,
                    'relative',
                    $size * $option_size
                );
            }
            $image_file->resize($size * $option_size, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $image_file->save(storage_path('app/public/' . $directory . $file_name));
            $image_file->reset();
            File::query()->create
            ([
                'fileable_id' => $fileable_id,
                'fileable_type' => $fileable_type,
                'path' => $directory . $file_name
            ]);
            $alternatives[$size_key] = $directory . $file_name;
        }
        return $alternatives;
    }

    private function storeClassicFile($path, $file, $directory, $fileable_id, $fileable_type, $resize_type = '', $options = [], $webp = false, $pick_color = true): array
    {
        if (!\Illuminate\Support\Facades\File::exists(storage_path($path))) {
            \Illuminate\Support\Facades\File::makeDirectory(storage_path($path), $mode = 0777, true, true);
        }
        $image_file = Image::make($file->getRealPath());
        $image_file->backup();
        if ($pick_color) {
            $bc_advice = $image_file->pickColor(1, 1, 'hex');
        }
        $main_file_name = uniqid() . '.' . $file->getClientOriginalExtension();
        $image_file->save(storage_path($path . $main_file_name));
        File::create
        ([
            'fileable_id' => $fileable_id,
            'fileable_type' => $fileable_type,
            'path' => $directory . $main_file_name
        ]);
        $alternatives = [];
        if ($resize_type === 'fixed') {
            foreach ($options as $key => $size) {
                $file_name = $key . $main_file_name;
                if ($webp) {
                    $alternatives[$key . '_webp'] = $this->createWebPFile($image_file, $file_name, $fileable_id, $fileable_type, $directory, $resize_type, $size[0], $size[1]);
                }
                $image_file->resize($size[0], $size[1]);
                $image_file->save(storage_path('app/public/' . $directory . $file_name));
                $image_file->reset();
                File::query()->create
                ([
                    'fileable_id' => $fileable_id,
                    'fileable_type' => $fileable_type,
                    'path' => $directory . $file_name
                ]);
                $alternatives[$key] = $directory . $file_name;
            }
        } else if ($resize_type === 'fixed-relative') {
            foreach ($options as $option) {
                $results = $this->resizeImg(
                    $option['key'],
                    $option['sizes'],
                    $option['size'],
                    $main_file_name,
                    $webp,
                    $image_file,
                    $fileable_id,
                    $fileable_type,
                    $directory
                );
                $alternatives[$option['key']] = $results;
                $image_file->reset();
            }
        } else {
            /*
            $alternatives = $this->resizeImg(
                '',
                $options,
                $main_file_name,
                $webp,
                $image_file,
                $fileable_id,
                $fileable_type,
                $directory
            );
            */
        }
        return [
            'alternatives' => $alternatives,
            'main' => $directory . $main_file_name,
            'bc_advice' => $bc_advice ?? null,
        ];
    }

    private function storeNormalFile($file, $filePath, $dbPath, $details, $justThumbnails = false, $original = null, $thumbnails = null, $checked_at = null, $created_at = null): void
    {
        $fileName = Helper::secureUpload($file, $filePath);
        $details['path'] = $dbPath . $fileName;
        if ($checked_at) {
            $details['checked_at'] = $checked_at;
        }
        if ($created_at) {
            $details['created_at'] = $created_at;
        }
        $file = new File($details);
        $file->save();
        if ($thumbnails && $original) {
            Helper::makeThumbnails($original . $fileName, File::$sizes[$thumbnails]);
            if ($justThumbnails) {
                Storage::delete('public/' . $file->path);
            }
        }
    }

    private function storeBase64File($base64, $fileType, $filePath, $dbPath, $maxSize, $details, $justThumbnails = false, $original = null, $thumbnails = null, $checked_at = null, $created_at = null): string
    {
        try {
            $temp_storage = Storage::disk('local');
            $image = ImageManager::gd()->read($base64);
            $encoded = $image->encode(new JpegEncoder(quality: 90));

            $md5 = md5(rand(10000000, 999999999) . time() . microtime());
            $temp_storage->put('/app/' . $md5 . '.' . $fileType,  $encoded->toString());
            $size = $temp_storage->size('/app/' . $md5 . '.' . $fileType);
            if ($size / 1024 > $maxSize) {
                $temp_storage->delete('/app/' . $md5 . '.' . $fileType);
                return 'max-size';
            }
            $path = Storage::disk('local')->path('/app/' . $md5 . '.' . $fileType);
            $file = new Http\UploadedFile($path, $md5 . '.' . $fileType, null, null, true);
            $this->storeNormalFile($file, $filePath, $dbPath, $details, $justThumbnails, $original, $thumbnails, $checked_at, $created_at);
            $temp_storage->delete('/app/' . $md5 . '.' . $fileType);
            return 'success';
        } catch (\Exception  $e) {
            return 'failed';
        }
    }

    private function destroyFile($file): void
    {
        if (!$file) {
            return;
        }
        // Get file
        $info = pathinfo($file->path);
        // Delete file from disk
        if(isset(File::$sizes[$file->fileable_type])){
            foreach (File::$sizes[$file->fileable_type] as $prefix => $size) {
                // delete original image and webp image
                Storage::delete('public/' . $file->path);
                Storage::delete('public/' . str_replace('.' . $info['extension'], '.webp', $file->path));
                // delete thumbnails image and webp
                Storage::delete('public/' . str_replace('.' . $info['extension'], '-' . $prefix . '.' . $info['extension'],
                        $file->path));
                Storage::delete('public/' . str_replace('.' . $info['extension'], '-' . $prefix . '.webp',
                        $file->path));
            }
        }
        // Delete file from database
        $file->delete();
    }
}
