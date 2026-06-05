@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        @php
            $showlinks = $params->links != 0;
            $showdescription = $params->showdescription == 1;
        @endphp

        <div class="row">
            <div class="{{ $showlinks ? 'col-xl-6 col-lg-6 ' : 'col-xl-12 col-lg-12 ' }}col-md-12 col-sm-12 col-12 posts"
                 style="{{ $showlinks ? 'border-left:1px dashed #ccc;' : '' }}">
                @foreach ($module->widget->data['posts'] as $post)
                    <div class="row">
                        <div class="col-3">
                            <img src="{{ $post->image }}" width="{{ $params->imagewidth }}" height="{{ $params->imageheight }}"
                                 alt="{{ $post->alt }}" title="{{ $post->title }}" class="fix_image" /></div>
                        <div class="col-9">
                            <h3 class="post-title"><a href="{{ $post->link }}">{{ $post->title }}</a></h3>
                            @if ($showdescription)
                                <p class="post-content">{{ $post->content }}...</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($showlinks)
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 links">
                    <ul>
                        @foreach ($module->widget->data['links'] as $post)
                            <li><a href="{{ $post->link }}">{{ $post->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif
@endsection