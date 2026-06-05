@extends('layouts.front')

@section('content')
    <h1>@lang('Edit User Info')</h1>

    {{ Form::model($user, ['method' => 'PATCH', 'route' => ['user.profile.update']]) }}
        <div class="card">
            <h5 class="card-header">
                {{ $user->name }}
                <a href="{{ route('user.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
            </h5>
            <div class="card-body">
                @include('user.profile.form')
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-primary" type="submit" name="save" value="apply">
                            <i class="fa fa-save"></i> @lang('Save')</button>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <a class="btn btn-danger" href="{{ route('user.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
                    </div>
                </div>
            </div>
        </div>
    {{ Form::close() }}
@endsection


