@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <?php
        $total = $module->widget->data['items']->count();

        $sub = ceil($total / $module->widget->params->columns_count);
        $sm = 12 / $module->widget->params->columns_count;
        ?>
        <div class="container">
            <div class="row">
                @foreach($module->widget->data['items'] as $link)
                    @if ($loop->index % $sub == 0)
                        <ul class="col-sm-{{ $sm }}">
                            @endif
                            <li><a href="{{ $link->url }}">{{ $link->title }}</a></li>
                            @if ($loop->index % $sub == $sub - 1 || $loop->index == $total - 1)
                        </ul>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
@endsection

