@extends('layouts.back')

@section('content')
    <h1>
        @lang('CRM Files')
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-crm-files-list
                :all-sales-experts="{{ $allSalesExperts }}"
                :all-states="{{ $allStates }}"
                :all-cities="{{ $allCities }}"
                :all-cities-states="{{ json_encode($allCitiesStates) }}"
                :user="{{ $user }}">
            </admin-crm-files-list>
        </div>
    </div>
@endsection
