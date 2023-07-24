<?php

namespace App\Service;

use App\Models\User;
use Carbon\Carbon;

class FileHandler
{
    public static function upload_files($file, $path)
    {
        if (!file_exists(storage_path('app/'.$path))) {
            mkdir(storage_path('app/'.$path), 0755, true);
        }
        $fileName = time() . mt_rand(300, 9000) . '.' . $file->getClientOriginalExtension();
        try {
            $file->storeAs($path, $fileName);
        } catch (\Throwable $th) {
            return false;
        }
        return $fileName;
    }
}