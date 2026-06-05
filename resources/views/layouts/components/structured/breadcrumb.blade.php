@if (isset($page) && $page->breadcrumb)
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                @foreach ($page->breadcrumb as $breadcrumb_item)
                {
                    "@type": "ListItem",
                    "position": {{ $loop->index + 1 }},
                    "name": "{{ $breadcrumb_item->label }}",
                    "item": "{{ $breadcrumb_item->link }}"
                }
                @if ($loop->index < count($page->breadcrumb) - 1)
                    ,
                @endif
                @endforeach
            ]
        }
    </script>
@endif