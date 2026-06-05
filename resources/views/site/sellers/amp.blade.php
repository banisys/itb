@extends('layouts.amp')


@section('content')
    <h1>{{ $page->name }}</h1>

    @if(isset($sellers))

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

    @else
        @foreach ($states as $state)
            <h3><a href="{{ route('site.state.sellers.amp', [$state->alias]) }}">{{ $state->name }}</a></h3>
            <div class="box bg-silver">
                <div class="flex">
                    @foreach ($state->cities as $city)
                        @if ($cnt = $city->sellers_count)
                            <div class="w-50 silver">
                                <a href="{{ route('site.city.sellers.amp', ['state_alias' => $state->alias, 'city_alias' => $city->alias]) }}"
                                   title="{{ $city->alias }}">
                                    {{ $city->name }}
                                </a>
                                <span class="text-sm text-secondary">{{ $cnt }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif


    {{-- bottom-buttons --}}
    <div id="bottom-buttons">

        <form method="get" action="{{ route('site.sellers.amp') }}" target="_top" class="search-form ml-1">
            <input type="text" class="form-control bg-it bg-it-search" name="q" value="{{ $q }}" placeholder="جستجوی فروشگاه"/>
            <button type="submit" class="btn btn-success"><i class="it it-search"></i></button>
        </form>


        <select class="form-control bg-it bg-it-filter sm" on="change:AMP.navigateTo(url=event.value)">
            <option value="{{ route('site.sellers.amp') }}">@lang('State')</option>

            @foreach($states as $state)
                <option value="{{ route('site.state.sellers.amp', ['state_alias' => $state->alias]) }}">{{ $state->name }}</option>
            @endforeach

        </select>

    </div>
    {{-- bottom-buttons --}}

@endsection
