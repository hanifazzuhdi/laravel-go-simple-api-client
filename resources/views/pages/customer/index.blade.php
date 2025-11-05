@extends('layouts.app' )

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header py-3">
            Customers
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="customersTable">
                    <thead>
                    <tr>
                        <td>No</td>
                        <td>Customer</td>
                        <td>Action</td>
                    </tr>
                    </thead>
                    <tbody id="customersTableBody">
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex flex-column gap-2">
                                    <div>{{ trim($customer['cst_name']) }}</div>
                                    <div class="d-flex flex-column gap-1 small text-muted">
                                        <div>ID: {{ $customer['cst_id'] }}</div>
                                        <div>Nationality: {{ $customer['nationality']['nationality_name'] }}</div>
                                        <div>DOB: {{ $customer['cst_dob'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="/customers/{{ $customer['cst_id'] }}/edit" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No customers found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
