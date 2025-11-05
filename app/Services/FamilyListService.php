<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FamilyListService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.api_url');
    }

    public function syncFamilyMember($customerId, $data)
    {
        $familyMembers = [];
        if (isset($data['fl_name']) && is_array($data['fl_name'])) {
            foreach ($data['fl_name'] as $index => $name) {
                $flId = (int) ($data['fl_id'][$index] ?? 0);

                $familyMembers[] = [
                    'fl_id'       => $flId,
                    'fl_relation' => $flId > 0 ? $data['fl_relation'][$index] : $data['fl_relation'][$index] ?? 'Family',
                    'fl_name'     => $name,
                    'fl_dob'      => $data['fl_dob'][$index] ?? date('Y-m-d'),
                ];
            }
        }

        $response = Http::post($this->baseUrl."/customers/{$customerId}/families/sync", $familyMembers);

        return $response->json();
    }

    public function deleteFamilyMember($id)
    {
        $response = Http::delete($this->baseUrl."/families/{$id}");

        return $response->json();
    }
}