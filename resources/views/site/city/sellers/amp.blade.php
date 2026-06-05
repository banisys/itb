@extends('layouts.amp')

@section('content')
    <h1>{{ $page->name }}</h1>

    @foreach ($sellers as $seller)
        @component('site.seller.components.amp.detail', ['seller' => $seller, 'full' => false])
        @endcomponent
    @endforeach

    @if (!$sellers->count())
        <div class="alert alert-warning">@lang('Your search for keyword ":q" in state :s city :c does not have any result.', ['q' => $q, 's' => $state->name, 'c' => $city->name])</div>
    @endif

    {{-- pagination --}}
    @if ($sellers->lastPage() > 1)
        <div class="box num-fa">
            {{ $sellers->onEachSide(2)->links('pagination::bootstrap-4') }}
        </div>
    @endif
    {{-- pagination --}}

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">

        <form method="get" action="{{ route('site.city.sellers.amp', ['state_alias' => $state->alias, 'city_alias' => $city->alias]) }}"
              target="_top" class="search-form">
            <input type="text" class="form-control bg-it bg-it-search" name="q" value="{{ $q }}" placeholder="جستجوی فروشگاه در استان {{ $state->name }} شهر {{ $city->name }}"/>
            <button type="submit" class="btn btn-success"><i class="it it-search"></i></button>
        </form>

    </div>
    {{-- bottom-buttons --}}

@endsection
