@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Top Banner')</h1>
    @component('admin.top-banners.form',['top_banner' => $topbanner,'type' => 'edit'])@endcomponent
@endsection


