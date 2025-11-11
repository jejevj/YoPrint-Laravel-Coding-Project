<?php
// app/Jobs/ProcessCsvUpload.php


namespace App\Jobs;

use App\Models\Upload;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ProcessCsvUpload implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public $uploadId;

    public function __construct($uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function handle()
    {
        // Get the uploaded file details
        $upload = Upload::find($this->uploadId);
        if (!$upload) {
            Log::error('Upload not found: ' . $this->uploadId);
            return;
        }

        $filePath = storage_path('app/public/uploads/' . $upload->file_name);
        $upload->status = 'processing';
        $upload->save();

        // Process the CSV file
        try {
            // Use League CSV library to read the CSV
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0); // Set the first row as headers
            $records = $csv->getRecords();

            DB::beginTransaction();

            foreach ($records as $record) {
                $record = array_map(function ($value) {
                    // Remove non-UTF-8 characters
                    return mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                }, $record);

                // Handle UPSERT logic using UNIQUE_KEY
                Product::updateOrCreate(
                    ['unique_key' => $record['UNIQUE_KEY']], // Unique constraint
                    [
                        'product_title' => $record['PRODUCT_TITLE'],
                        'product_description' => $record['PRODUCT_DESCRIPTION'],
                        'style_number' => $record['STYLE#'],
                        'sanmar_mainframe_color' => $record['SANMAR_MAINFRAME_COLOR'],
                        'size' => $record['SIZE'],
                        'color_name' => $record['COLOR_NAME'],
                        'piece_price' => $record['PIECE_PRICE'],
                    ]
                );
            }

            DB::commit();
            $upload->status = 'completed';
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing CSV file: ' . $e->getMessage());
            $upload->status = 'failed';
        } finally {
            $upload->processed_at = now();
            $upload->save();
        }
    }
}
