@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)

        @if ($module->widget->params->layout === 'dropdown')
            <div class="nav-item dropdown float-left">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <i class="fa fa-user-circle"></i>
                        <span>
                            @if (\Illuminate\Support\Facades\Auth::check())
                                {{ \Illuminate\Support\Facades\Auth::user()->name }}
                            @else
                                ورود / عضویت
                            @endif
                        </span>

                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    @foreach($module->widget->data['items'] as $item)
                        @if ($item->link)
                            <a class="dropdown-item" href="{{ URL::to($item->link) }}">{{ $item->name }}</a>
                        @else
                            <div class="dropdown-divider"></div>
                        @endif
                    @endforeach
                </div>
            </div>
            @if (!\Illuminate\Support\Facades\Auth::check())
                <a href="{{ route('site.seller.create') }}" class="btn btn-info">@lang('Register Store')</a>
            @endif
        @endif

        @if ($module->widget->params->layout === 'vertical')
            <div class="list-group">
                @foreach($module->widget->data['items'] as $item)
                    @if ($item->link)
                        <a href="{{ URL::to($item->link) }}" class="list-group-item list-group-item-action">{{ $item->name }}</a>
                    @endif
                @endforeach
            </div>
        @endif

    @endif
@endsection

