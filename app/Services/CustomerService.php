<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CustomerService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.api_url');
    }

    public function getAllCustomers()
    {
        $response = Http::get($this->baseUrl.'/customers');

        return $response->json();
    }

    public function getCustomerById($customerId)
    {
        $response = Http::get($this->baseUrl.'/customers/'.$customerId);

        return $response->json();
    }

    public function updateCustomerData($customerData, $data)
    {
        foreach ($data as $key => $value) {
            $customerData[$key] = $value;
        }

        $customerData['nationality_id'] = (int) $customerData['nationality_id'];

        $response = Http::put($this->baseUrl.'/customers/'.$customerData['cst_id'], $customerData);

        return $response->json();
    }
}