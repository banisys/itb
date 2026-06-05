@extends('layouts.back')

@section('content')
    <h1>
        همه ی فروشگاه ها
        <span class="font-sm">
            لیست همه ی فروشگاه ها و فایل های من
        </span>
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-crm
                    :all-sales-experts="{{ $allSalesExperts }}"
                    :all-colors="{{ $allColors }}"
                    :all-states="{{ $allStates }}"
                    :all-cities="{{ $allCities }}"
                    :all-store-tags="{{ $allStoreTags }}"
                    :all-relation-tags="{{ $allRelationTags }}"
                    :all-relation2-tags="{{ $allRelation2Tags }}"
                    :crm-recently="{{ $crmRecently }}"
                    :user="{{ $user }}"
                    >
            </admin-crm>
        </div>
    </div>
@endsection
