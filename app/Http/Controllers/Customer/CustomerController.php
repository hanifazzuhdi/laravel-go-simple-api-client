<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Services\FamilyListService;
use App\Services\NationalityService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private CustomerService $customerService;

    private NationalityService $nationalityService;

    private FamilyListService $familyListService;

    public function __construct(CustomerService $customerService, NationalityService $nationalityService, FamilyListService $familyListService)
    {
        $this->customerService    = $customerService;
        $this->nationalityService = $nationalityService;
        $this->familyListService  = $familyListService;
    }

    public function index()
    {
        $customers = $this->customerService->getAllCustomers();

        abort_if($customers['code'] != 200, $customers['code'], 'Failed to fetch customers from API');

        return view('pages.customer.index', [
            'customers' => $customers['data']
        ]);
    }

    public function edit($customerId)
    {
        $customer = $this->customerService->getCustomerById($customerId);
        abort_if($customer['code'] != 200, $customer['code'], 'Failed to fetch customers from API');

        $nationalities = $this->nationalityService->getAllNationalities();
        abort_if($nationalities['code'] != 200, $nationalities['code'], 'Failed to fetch customers from API');

        return view('pages.customer.edit', [
            'customer'      => $customer['data'],
            'nationalities' => $this->nationalityService->formatForOptions($nationalities['data'])
        ]);
    }

    public function update($customerId, Request $request)
    {
        $customer = $this->customerService->getCustomerById($customerId);
        abort_if($customer['code'] != 200, $customer['code'], 'Failed to fetch customers from API');

        $updateCustomerData = $this->customerService->updateCustomerData($customer['data'], $request->all());
        abort_if($updateCustomerData['code'] != 200, $updateCustomerData['code'], 'Failed to update customer data');

        $syncFamilyMember = $this->familyListService->syncFamilyMember($customerId, $request->all());
        abort_if($syncFamilyMember['code'] != 200, $syncFamilyMember['code'], 'Failed to update customer data');

        return redirect()->route('customers.index')->with('success', "Customer with ID {$customerId} has been updated successfully.");
    }
}
