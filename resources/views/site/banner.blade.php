<div class="box text-center banner-container">
    <amp-list width="{{ $width }}" height="{{ $height }}"
              layout="responsive" src="{{ $endPoint }}" binding="refresh">
        <template type="amp-mustache">
            <div class="banner">
                <a href="@{{link}}" target="@{{target}}"
                   rel="@{{rel}}">
                    @{{ #module_type }}
                        <amp-video loop autoplay muted
                                   width="{{ $width }}"
                                   height="{{ $height }}"
                                   layout="responsive">
                            <source src="@{{url.xx}}"
                                    type="video/mp4" />
                            <div fallback>
                                <p>This browser does not support the video element.</p>
                            </div>
                        </amp-video>
                    @{{ /module_type }}
                    @{{ ^module_type }}
                        <amp-img src="@{{url.xx}}"
                                 width="{{ $width }}"
                                 height="{{ $height }}"
                                 alt="@{{alt}}"
                                 title="@{{title}}"
                                 layout="intrinsic">
                        </amp-img>
                    @{{ /module_type }}
                </a>
            </div>
        </template>
    </amp-list>
</div>
