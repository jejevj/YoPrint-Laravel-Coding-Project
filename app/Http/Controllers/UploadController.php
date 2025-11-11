<?php
// app/Http/Controllers/UploadController.php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Jobs\ProcessCsvUpload;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function index()
    {
        $uploads = Upload::orderBy('created_at', 'desc')->get();
        
        return view('upload', compact('uploads'));
    }


    public function info()
    {
    
        return view('info');
    }

    public function handleUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:102400', // 100MB max
        ]);

        // Store the uploaded file
        $file = $request->file('csv_file');
        $fileName = $file->getClientOriginalName();
        $path = $file->storeAs('uploads', $fileName, 'public');

        $fileHash = hash('sha256', $fileName);

        // Check if the file with this hash already exists in the database
        $existingUpload = Upload::where('file_hash', $fileHash)->first();

        // If the file exists, update the existing record
        if ($existingUpload) {
            // Optionally update other fields, such as the status or timestamp
            $existingUpload->status = 'pending';  // Set the status as 'pending'
            $existingUpload->save();  // Update the existing entry in the database

            // Still dispatch the job to reprocess the existing file
            dispatch(new ProcessCsvUpload($existingUpload->id));

            return response()->json([
                'success' => true,
                'message' => 'This file was already uploaded. Updated the existing record.',
                'upload' => $existingUpload
            ], 200);
        }

        $upload = Upload::create([
            'file_name' => $fileName, // Store the actual stored filename, not original
            'original_file_name' => $file->getClientOriginalName(), // Store original name separately if needed
            'file_hash' => $fileHash,
            'status' => 'pending',
        ]);

        // Dispatch the job to process the CSV
        dispatch(new ProcessCsvUpload($upload->id));

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully! Processing in the background.',
            'upload' => $upload
        ]);
    }
    public function getUploadStatus($uploadId)
    {
        // Find the upload by ID
        $upload = Upload::find($uploadId);

        // Check if the upload exists
        if (!$upload) {
            return response()->json([
                'success' => false,
                'message' => 'Upload not found'
            ], 404);
        }

        // Return the status and processed_at timestamp
        return response()->json([
            'success' => true,
            'status' => $upload->status, // Current upload status
            'processed_at' => $upload->processed_at,
        ]);
    }


}
