@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @foreach($module->widget->data['items'] as $child)
                    @if ($loop->index === count($module->widget->data['items']) - 1)
                        <li class="breadcrumb-item">{{ $child->label }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $child->link }}">{{ $child->label }}</a></li>
                    @endif
                @endforeach
            </ol>
        </nav>
        @php
            $page->breadcrumb = $module->widget->data['items'];
        @endphp
    @endif
@endsection
