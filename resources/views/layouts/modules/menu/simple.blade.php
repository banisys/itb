@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <ul>
            @foreach($module->widget->data['items'] as $item)
                <li><a href="{{ URL::to($item->link) }}">{{ $item->name }}</a></li>
            @endforeach
        </ul>
    @endif
@endsection

