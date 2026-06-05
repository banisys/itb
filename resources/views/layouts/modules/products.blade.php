@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        @if ($module->widget->params->layout == 'horizontal')
            <div style="height:193px;">
                <my-carousel
                        :images="{{ json_encode($module->widget->data['items']) }}"
                        with-caption
                >
                </my-carousel>
            </div>
        @else
            ...
        @endif
    @endif
@endsection