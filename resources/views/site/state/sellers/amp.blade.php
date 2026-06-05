@extends('layouts.amp')

@section('content')
    <h1>{{ $page->name }}</h1>

    @foreach ($sellers as $seller)
        @component('site.seller.components.amp.detail', ['seller' => $seller, 'full' => false])
        @endcomponent
    @endforeach

    {{-- pagination --}}
    @if ($sellers->lastPage() > 1)
        <div class="box num-fa">
            {{ $sellers->onEachSide(2)->links('pagination::bootstrap-4') }}
        </div>
    @endif
    {{-- pagination --}}

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">

        <form method="get" action="{{ route('site.state.sellers.amp', ['state_alias' => $state->alias]) }}" target="_top" class="search-form ml-1">
            <input type="text" class="form-control bg-it bg-it-search" name="q" value="{{ $q }}" placeholder="جستجوی فروشگاه در استان {{ $state->name }}"/>
            <button type="submit" class="btn btn-success"><i class="it it-search"></i></button>
        </form>


        <select class="form-control bg-it bg-it-filter sm" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ route('site.state.sellers.amp', ['state_alias' => $state->alias]) }}">@lang('City')</option>

            @foreach($cities as $city)
                <option value="{{ route('site.city.sellers.amp', ['state_alias' => $state->alias, 'city_alias' => $city->alias]) }}">{{ $city->name }}</option>
            @endforeach

        </select>

    </div>
    {{-- bottom-buttons --}}

@endsection
