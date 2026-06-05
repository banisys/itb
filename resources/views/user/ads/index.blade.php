@extends('layouts.app')

@section('content')
	<ad-list :ads="{{ json_encode($ads) }}" user-type="user"></ad-list>
@endsection