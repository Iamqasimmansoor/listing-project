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

    public static function generate_random_bio(){
        $strings = [
            "Dedicated kidney stone specialist with a passion for patient well-being. Combining expertise and empathy for pain-free living.",
            "Renowned kidney stone doctor, committed to personalized care. Striving to eliminate kidney stone troubles with advanced treatments and compassionate support.",
            "Leading the fight against kidney stones, one patient at a time. Pioneering innovative solutions for a stone-free future.",
            "Devoted to preventing and treating kidney stones. Bringing hope, expertise, and relief to patients for a healthier, stone-free life.",
            "Kidney stone expert, dedicated to your comfort and well-being. Transforming lives by eliminating the pain and challenges of kidney stones.",
            "Your partner in kidney stone care. Passionate about delivering comprehensive treatment and a life without stone-related pain.",
            "Kidney stone specialist with a heart for healing. Committed to transforming patients' lives by defeating kidney stones with compassion and expertise.",
            "Innovative kidney stone doctor, dedicated to delivering cutting-edge treatments and a pain-free future for all patients.",
            "Combining experience and empathy in kidney stone care. Committed to helping patients conquer kidney stones and embrace a stone-free life."
        ];
    
        // Use array_rand to get a random index from the array
        $randomIndex = array_rand($strings);
    
        // Return the randomly selected string
        return $strings[$randomIndex];
    }
}