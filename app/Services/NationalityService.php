<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NationalityService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.api_url');
    }

    public function getAllNationalities()
    {
        $response = Http::get($this->baseUrl.'/nationalities');

        return $response->json();
    }

    public function formatForOptions($nationalities): array
    {
        $options = ['' => 'Select Nationality'];
        foreach ($nationalities as $nationality) {
            $options[$nationality['nationality_id']] = $nationality['nationality_name'];
        }

        return $options;
    }
}
