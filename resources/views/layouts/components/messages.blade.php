@php
    $msg_types = ['success', 'danger', 'info', 'warning'];
@endphp
@if (count($errors) > 0)
    <div class="alert alert-danger">
        <strong>@lang('Error:') </strong>@lang('There were some problems with your input!')<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>@lang($error)</li>
            @endforeach
        </ul>
    </div>
@endif
@foreach ($msg_types as $msg_type)
    @if ($msg = Session::get($msg_type) ?? $$msg_type ?? null)
        @if (isset($style) && $style == 'toastr')
            <toastr-message :message="'@lang($msg)'" type="{{ $msg_type }}"></toastr-message>
        @else
            <div class="alert alert-{{ $msg_type }}">
                <strong>@lang(ucfirst($msg_type)): </strong>@lang($msg)
            </div>
        @endif
    @endif
@endforeach
@if (session('status') ?? $status ?? null)
    <div class="alert alert-info">
        {{ session('status') ?? $status }}
    </div>
@endif

