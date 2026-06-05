<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "{{ $seller->store_name }}",
        @if ($seller->logo)
        "image": "{{ $seller->logo->url['original'] }}",
        @else
        "image": "{{ asset('uploadfiles/no-logo.png') }}",
        @endif
    "@id": "{{ $seller->link }}",
        @if ($seller->website)
        "url": "{{ $seller->website }}",
         @endif
    "telephone": "{{ $seller->tel }}",
        "priceRange": "IRR",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $seller->address }}",
            @if ($seller->user && $seller->user->city)
        "addressLocality": "{{ $seller->user->city->name }}",
                @if ($seller->user->city->state)
            "addressRegion": "{{ $seller->user->city->state->name }}",
                @endif
    @endif
    "addressCountry": "IR"
}
}

</script>
