@extends('layouts.app')

@section('content')

    <div class="card">
        <div class="card-header py-3">
            Customer
        </div>
        <div class="card-body">
            {{ html()->form('POST', "/customers/{$customer['cst_id']}/sync")->open() }}

            {{ html()->label('Name')->class('form-label')->for('cst_name') }}
            {{ html()->input('text')->name('cst_name')->placeholder('Input your name')->id('cst_name')->required()->class('form-control mb-3')->value($customer['cst_name']) }}

            {{ html()->label('Date of Birth')->class('form-label')->for('cst_dob') }}
            {{ html()->input('date')->name('cst_dob')->placeholder('Choose date')->id('cst_dob')->required()->class('form-control mb-3')->value($customer['cst_dob'])->attribute('max', date('Y-m-d')) }}

            {{ html()->label('Nationality')->class('form-label')->for('nationality_id') }}
            {{ html()->select()->name('nationality_id')->options($nationalities)->id('nationality_id')->required()->class('form-select mb-3')->value($customer['nationality_id']) }}

            {{ html()->div('')->class('mb-3')->style("height:1px;border-top:1px solid #ddd")  }}
            {{ html()->div('<div>Family List</div><div class="text-info cursor-pointer" id="buttonAddFamily">+ Add Family</div>' )->class('d-flex justify-content-between align-items-center mb-3') }}

            <div id="familyListContainer">
                @foreach($customer['family_list'] as $familyIndex => $familyData)
                    <div class="row mb-3">
                        <div class="col-md-5">
                            {{ html()->label('Name')->class('form-label')->for('fl_name_' . ($familyIndex + 1)) }}
                            {{ html()->input('text')->name('fl_name[]')->required()->placeholder('Input family name')->id('fl_name_' . ($familyIndex + 1))->class('form-control')->value($familyData['fl_name']) }}
                        </div>
                        <div class="col-md-5">
                            {{ html()->label('Date of Birth')->class('form-label')->for('fl_dob_' . ($familyIndex + 1)) }}
                            {{ html()->date()->name('fl_dob[]')->required()->placeholder('Choose date')->id('fl_dob_' . ($familyIndex + 1))->class('form-control')->value($familyData['fl_dob'])->attribute('max', date('Y-m-d')) }}
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            {{ html()->button('Delete')->class('btn btn-danger btn-destroy-family')->type('button')->data('id', $familyData['fl_id']) }}
                        </div>
                        {{ html()->hidden()->name('fl_id[]')->value($familyData['fl_id']) }}
                        {{ html()->hidden()->name('fl_relation[]')->value($familyData['fl_relation']) }}
                    </div>
                @endforeach
            </div>

            {{ html()->button('Submit')->class('btn btn-primary mt-4')->type('submit') }}

            {{ html()->form()->close() }}
        </div>
    </div>

@endsection