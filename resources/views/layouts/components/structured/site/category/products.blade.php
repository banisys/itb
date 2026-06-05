@if ($category->faqs->count())
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
            @foreach ($category->faqs as $faq)
                {
                    "@type": "Question",
                    "name": "{{ $faq->question }}",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "{{ $faq->answer }}"
                    }
                }
                @if ($loop->index < $category->faqs->count() - 1)
                ,
                @endif
            @endforeach
            ]
        }
    </script>
@endif



