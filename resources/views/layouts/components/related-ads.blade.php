@if(count($relatedAds))
    <div id="related-ads" class="tab-ads">
        <tab-ads :ads="{{ json_encode($relatedAds) }}"
                 :related-ads-count="{{ json_encode($relatedAdsCount) }}"
                 :related-ads-link="{{ json_encode($relatedAdsLink) }}"></tab-ads>
    </div>
@endif