<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RealtimeServices
{
    protected $baseUrl;
    protected $secret;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('REALTIME_DATABASE_URL'), '/');
        $this->secret  = env('REALTIME_DATABASE_SECRET');
    }

    private function endpoint($path)
    {
        return "{$this->baseUrl}/{$path}.json?auth={$this->secret}";
    }

    // CREATE / PUSH
    public function push($path, $data)
    {
        return Http::post($this->endpoint($path), $data)->json();
    }

    // SET / REPLACE
    public function set($path, $data)
    {
        return Http::put($this->endpoint($path), $data)->json();
    }

    // GET
    public function get($path)
    {
        return Http::get($this->endpoint($path))->json();
    }

    // UPDATE (PATCH)
    public function update($path, $data)
    {
        return Http::patch($this->endpoint($path), $data)->json();
    }

    // DELETE
    public function delete($path)
    {
        return Http::delete($this->endpoint($path))->json();
    }
}
