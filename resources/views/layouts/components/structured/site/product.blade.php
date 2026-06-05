<script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "Product",
    @if ($product->users_score_count > 0)
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "{{ $product->users_score_average }}",
        "ratingCount": "{{ $product->users_score_count }}"
    },
    @endif
    "description": "{{ $product->meta_description ? $product->meta_description : (strip_tags($product->description) ? mb_substr(strip_tags($product->description), 0, 200) : $product->name) }}",
    "name": "{{ $product->name }}",
    "alternateName": "{{ $product->title }}",
    "image": [
    @foreach ($images as $image)
        "{{ $image->url['original'] }}"
            @if ($loop->index < count($product->images) - 1)
            ,
        @endif
    @endforeach
    ],
    "sku": "{{ $product->id }}",
    @if ($product->part_number)
        "mpn": "{{ $product->part_number }}",
    @endif
    "brand": {
        "@type": "Brand",
        "name": "{{ $brand->name }}"
    },
    @if (isset($prices))
        "offers": {
            "@type": "AggregateOffer",
            "lowPrice": "{{ $prices['low_price'] ? $prices['low_price']->amount * 10 : 0 }}",
            "highPrice": "{{ $prices['high_price'] ? $prices['high_price']->amount * 10: 0 }}",
            @if ($prices['structured_price_valid_until'])
                "priceValidUntil": "{{ $prices['structured_price_valid_until'] }}",
            @endif
            "priceCurrency": "IRR",
            "itemCondition": "https://schema.org/NewCondition",
            "availability": "https://schema.org/{{ $prices['low_price'] ? 'InStock' : 'OutOfStock' }}",
            "offerCount": "{{ $prices['prices_online']->count() ? $prices['prices_online']->count() : $prices['prices_offline']->count() }}",
            "offers": [
                @foreach($all_prices as $price)
                    {
                        "@type": "Offer",
                        "price": "{{ $price->amount * 10 }}",
                                "priceCurrency": "IRR",
                                "name": "{{ $price->store_name }}",
                                @if ($price->url)
{{--                        "url": "{{ route('site.redirect.buy', ['id' => $price->id]) }}",--}}
                                    "url": "{{$price->bot_url}}"
                                @endif
                        "itemCondition": "http://schema.org/NewCondition",
                        "availability": "http://schema.org/InStock"
                    }
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            ]
        },
    @endif
"review": [
@foreach ($comments as $comment)
        {
            "@type": "Review",
            "author": {"@type": "Person", "name": "{{ ($comment->user) ? $comment->user->name : ($comment->name ? $comment->name : __('Noname')) }}"},
                "datePublished": "{{ substr($comment->updated_at, 0, 10) }}",

                @if (!empty($comment->score))
            "reviewRating": {
            "@type": "Rating",
            "bestRating": "5",
            "ratingValue": "{{ $comment->score }}",
                        "worstRating": "0"
                    },
                @endif

        "description": "{{ json_encode(str_replace('"', '', strip_tags($comment->text))) }}"
            }
            @if ($loop->index < $comments->count() - 1)
            ,
@endif
    @endforeach
    ]
}
</script>
@if ($faqs->count())
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
            @foreach ($faqs as $faq)
                {
                    "@type": "Question",
                    "name": "{{ $faq->question }}",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "{{ $faq->answer }}"
                    }
                }
                @if ($loop->index < $product->faqs->count() - 1)
                ,
                @endif
            @endforeach
            ]
        }
    </script>
@endif
