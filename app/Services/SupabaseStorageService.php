<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SupabaseStorageService
{
    protected string $baseUrl;
    protected string $bucket;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('SUPABASE_URL'), '/');
        $this->bucket = env('SUPABASE_BUCKET');
        $this->apiKey = env('SUPABASE_KEY'); // Gunakan Service Role Key
    }

    /**
     * Upload file ke Supabase Storage
     */
    public function upload(string $filePath, string $fileName): ?string
    {
        if (!file_exists($filePath)) {
            \Log::error("                                                                                               Supabase upload failed: File not found at {$filePath}");
            return null;
        }

        $fileContent = file_get_contents($filePath);
        $mime = mime_content_type($filePath);

        $url = "{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$fileName}";

        \Log::info("Uploading to Supabase", [
            'url' => $url,
            'bucket' => $this->bucket,
            'key_prefix' => substr($this->apiKey, 0, 10) . '...',
            'size' => strlen($fileContent),
        ]); //Logging


        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => $mime,
            'x-upsert' => 'true',
        ])->withBody($fileContent, $mime)
        ->put($url);

        \Log::info("Supabase response", [
            'status' => $response->status(),
            'body' => $response->body(),
        ]); //Logging

        if ($response->successful()) {
            return "{$this->baseUrl}/storage/v1/object/public/{$this->bucket}/{$fileName}";
        }

        \Log::error('Supabase upload failed: ' . $response->body());
        return null;
    }


}
