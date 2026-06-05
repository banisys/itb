@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <div style="min-height: 171px;">
            <my-special-suggestion
                    :items="{{ json_encode($module->widget->data['items']) }}"
            >
            </my-special-suggestion>
        </div>
    @endif
@endsection