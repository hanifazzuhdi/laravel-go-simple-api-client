<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\FamilyListService;

class CustomerFamilyController extends Controller
{
    private FamilyListService $familyListService;

    public function __construct(FamilyListService $familyListService)
    {
        $this->familyListService = $familyListService;
    }

    public function delete($id)
    {
        $response = $this->familyListService->deleteFamilyMember($id);

        abort_if($response['code'] != 200, $response['code'], 'Failed to delete family member');

        return response()->json([
            'message' => 'Family member deleted successfully'
        ], 200);
    }
}
