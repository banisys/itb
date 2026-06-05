<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "{{ $guaranty->name }}",
        "image": "{{ $guaranty->image->url['small'] }}",
        "@id": "{{ $guaranty->link }}",
        @if (!empty($guaranty->website))
            "url": "{{ $guaranty->website }}",
        @endif
        "telephone": "{{ $guaranty->tel }}",
        "priceRange": "IRR",
        "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $guaranty->address }}",
        "addressCountry": "IR"
        }
    }
</script>
