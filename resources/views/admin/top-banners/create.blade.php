@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Top Banner')</h1>
    @component('admin.top-banners.form',['top_banner' => (object) [],'type' => 'create'])@endcomponent
@endsection