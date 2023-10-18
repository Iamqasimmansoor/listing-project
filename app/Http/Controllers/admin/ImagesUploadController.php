<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Service\FileHandler;
use App\Models\Listing;
use App\Models\Upload;
use League\Csv\Writer;
use League\Csv\Reader;
use Illuminate\Support\Facades\Storage;

class ImagesUploadController extends Controller
{
    private function generateUniqueFileName($originalFileName)
    {
        $extension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $basename = pathinfo($originalFileName, PATHINFO_FILENAME);

        $i = 1;
        $newFileName = $originalFileName;
        
        // Check if the file name already exists in the database
        while (\Storage::exists('public/listings/' . $newFileName)) {
            $newFileName = $basename . $i . '.' . $extension;
            $i++;
        }

        return $newFileName;
    }

    public function upload_images_view(){
        $uploads = Upload::get();
        return view('admin.upload_images', compact('uploads'));
    }

    public function upload_bulk_images(){
        return view('admin.upload_bulk_images');
    }

    public function upload_images_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp',         
        ],[
            'images.mimes' => 'Only "jpeg / png / jpg / webp" photo is supported',
            'images.image' => 'Only "jpeg / png / jpg / webp" photo is supported'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        $images = $request->file('images');
        $get_listing_images = Listing::pluck("photo");
        try {
            DB::beginTransaction();
            $uploads = Upload::first();
            $images_name = json_decode($uploads->images, true);
            foreach ($images as $image) {
                $originalFileName = $image->getClientOriginalName();
                $imageName = $this->generateUniqueFileName($originalFileName);
                $image->storeAs('public/listings', $imageName);
                array_push($images_name, 'storage/listings/'.$imageName);
            }
            $imagesNameEncoded = json_encode($images_name);
            $add_upload_entry = $uploads->update([
                'images' => $imagesNameEncoded
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Images uploaded successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function download_images_csv($id){
        $upload = Upload::where('id', $id)->first();
        if(!$upload){
            abort(404);
        }
        $jsonString = $upload->images;
        $imagePaths = json_decode($jsonString, true);
        
        $csvFileName = 'image_paths.csv';
        $csvFile = Writer::createFromString('');

        // Add each image path as a separate row in the CSV file
        foreach ($imagePaths as $imagePath) {
            $csvFile->insertOne([$imagePath]);
        }

        // Set the appropriate headers for the response
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $csvFileName . '"');

        echo $csvFile->toString();
        exit;
    }

    public function delete_images_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'file' => 'required|mimes:csv,txt,plain'
        ],[
            'file.mimes' => 'The file must be of type (.csv)'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        if($request->file->getClientOriginalExtension() != 'csv'){
            return response()->json(["success" => false, 'message' => 'The file must be of type (.csv)']);
        }
        try {
            DB::beginTransaction();
            $uploads = Upload::first();
            $uploaded_images = json_decode($uploads->images, true);
            $path = $request->file('file')->getRealPath();
            $csv = Reader::createFromPath($path, 'r');
            $csv->setHeaderOffset(0);
            $headers = $csv->getHeader();
            if(count($headers) != 1 || $headers[0] != 'image_path'){
                return response()->json(["success" => false, 'message' => 'The CSV can only have one column with header "image_path"']);
            }
            foreach ($csv as $row){
                $validator = \Validator::make($row, [
                    'image_path' => 'required',
                ]);
                if ($validator->fails()) {
                    continue;
                }
                $row['image_path'] = str_replace("\r", '', $row['image_path']);
                $image = explode('/',$row['image_path']);
                if($image[0] != 'storage' || $image[1] != 'listings' || count($image) != 3){
                    continue;
                }
                if (Storage::disk('public')->exists('listings/' . $image[2]) && in_array($row['image_path'], $uploaded_images)) {
                    Storage::disk('public')->delete('listings/' . $image[2]);
                    $uploaded_images = array_diff($uploaded_images, [$row['image_path']]);
                }
            }
            $imagesNameEncoded = json_encode($uploaded_images);
            $uploads->update([
                'images' => $imagesNameEncoded
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'File processed successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
