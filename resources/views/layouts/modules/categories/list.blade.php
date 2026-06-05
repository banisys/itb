@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->data)
        <ul>
            @foreach($module->data['children'] as $child)
                <li><a href="#">{{ $child->name }}</a></li>
            @endforeach
        </ul>
    @endif
@endsection

