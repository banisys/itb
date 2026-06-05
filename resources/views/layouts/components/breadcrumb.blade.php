@if (isset($modules) && isset($modules['position-6']) && $modules['position-6']->count())
    <div class="container p-0">
        <div id="breadcrumb" class="mb-2">
            @foreach ($modules['position-6'] as $module)
                @if ($module->widget && $module->widget->data)
                    @if (isset($module->widget->data) && isset($module->widget->data['items']))
                        <nav>
                            <ol class="breadcrumb shadow-sm">
                                @foreach($module->widget->data['items'] as $key => $child)
                                    @if ($loop->index === count($module->widget->data['items']) - 1)
                                        <li
                                                @if(!$key)
                                                    class="mr-1 breadcrumb-item  bg-white"
                                                @else
                                                    class="breadcrumb-item  bg-white"
                                                @endif
                                        >
                                            &nbsp;
                                            {{ $child->label }}
                                            &nbsp;
                                        </li>
                                    @else
                                        <li
                                                @if(!$key)
                                                    class="mr-1 breadcrumb-item  bg-white"
                                                @else
                                                    class="breadcrumb-item  bg-white"
                                                @endif
                                        >
                                            <a href="{{ $child->link }}">
                                                @if ($loop->index === 0)
                                                    <i class="it it-home" title="{{ $child->label }}"></i>
                                                @else
                                                    {{ $child->label }}
                                                @endif
                                            </a>
                                            @if($key && $key + 1 !== count($module->widget->data['items']))
                                                <span class="it it-arrow-left"></span>
                                            @endif
                                        </li>
                                    @endif
                                @endforeach
                            </ol>
                        </nav>
                    @else
                        <div class="shadow-sm bg-white mt-4 mb-1 p-2 rounded">
                            {!! $module->widget->content !!}
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
    </div>
@elseif(isset($items))
    <div class="container">
        <div id="breadcrumb" class="mb-2">
            <nav>
                <ol class="breadcrumb shadow-sm bg-white">
                    @php
                        $last=$items->last();
                        $items=$items->slice(0, -1);
                    @endphp
                    @foreach($items as $key => $item)
                        <li
                                @if(!$key)
                                    class="mr-1 breadcrumb-item  bg-white"
                                @else
                                    class="breadcrumb-item  bg-white"
                                @endif
                        >
                            @if ($item->link)
                                <a href="{{ $item->link }}" title="{{ $item->title }}">
                                    @if ($item->icon)
                                        <i title="{{ $item->title }}" class="it it-{{ $item->icon }}"></i>
                                    @else
                                        {{ $item->name }}
                                    @endif
                                </a>
                            @else
                                @if ($item->icon)
                                    <i title="{{ $item->title }}" class="it it-{{ $item->icon }}"></i>
                                @else
                                    {{ $item->name }}
                                @endif
                            @endif
                            <span class="it it-arrow-left"></span>
                        </li>
                    @endforeach
                    {{--last item  --}}
                    <li class="breadcrumb-item  bg-white">
                        {{ $last->name }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
@elseif(isset($items_202110))
    <div id="breadcrumb" class="mb-2">
        <nav>
            <ol class="breadcrumb shadow-sm bg-white pl-2">
                @php
                    $last_item=$items_202110->last();
                    $items_202110=$items_202110->slice(0, -1);
                @endphp
                @foreach($items_202110 as $key => $item)

                    <li
                            @if(!$key)
                                class="mr-1 breadcrumb-item bg-white"
                            @else
                                class="breadcrumb-item bg-white"
                            @endif
                    >
                        @if ($item->link)
                            <a href="{{ $item->link }}" title="{{ $item->title }}">
                                @if ($item->icon)
                                    <i title="{{ $item->title }}" class="it it-{{ $item->icon }}"></i>
                                @else
                                    {{ $item->name }}
                                @endif
                            </a>
                        @else
                            @if ($item->icon)
                                <i title="{{ $item->title }}" class="it it-{{ $item->icon }}"></i>
                            @else
                                {{ $item->name }}
                            @endif
                        @endif
                        <span class="it it-arrow-left"></span>
                    </li>
                @endforeach
                {{--last item  --}}
                <li class="breadcrumb-item bg-white ml-2">
                    {{ $last_item->name }}
                </li>
            </ol>
        </nav>
    </div>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
        @foreach ($items_202110 as $item)
            {
                "@type": "ListItem",
                "position": {{ $loop->index + 1 }},
                "name": "{{ $item->name }}",
                "item": "{{ $item->link }}"
            }
            @if ($loop->index < count($items_202110) - 1)
                ,

            @endif
        @endforeach
        ]
    }


    </script>
@endif
