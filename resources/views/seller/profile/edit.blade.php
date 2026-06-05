@extends('layouts.front')

@section('content')
    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-edit"></i> @lang('Edit User Info')
    </h1>

    <hr />

    {{ Form::model($user, ['method' => 'PATCH', 'route' => ['seller.profile.update']]) }}
        <div class="card shadow-lg">
            <h5 class="card-header">
                {{ $user->name }}
            </h5>
            <div class="card-body">
                @include('seller.profile.form')
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-save"></i> @lang('Save')</button>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <a class="btn btn-danger" href="{{ route('seller.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                    </div>
                </div>
            </div>
        </div>
    {{ Form::close() }}
@endsection


