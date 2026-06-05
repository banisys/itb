@extends('layouts.front')

@section('content')
    <div class="container">

        {{-- breadcrumb --}}
        @component('layouts.components.breadcrumb', ['modules' => $modules])
        @endcomponent
        {{-- breadcrumb --}}
        <div class="shadow-sm bg-white rounded p-5 dsc num-fa mb-4">
            <h1 class="page-title text-black font-weight-bold">{{ $page->title }}</h1>
            {!! $page->description !!}
            @if(isset($show) && $show)
                <div class="text-center">
                    <form  action="{{route('seller.agreement')}}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$user->id}}" />
                        <button class="btn btn-primary text-lg" type="submit">با تمامی شرایط و مقررات موافقم</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
