{{-- Basic scripts BEGIN --}}
{{--
<script src="{{ asset('js/manifest.js') . '?' . \App\Models\Setting::get('version') }}"></script>
<script src="{{ asset('js/vendor.js') . '?' . \App\Models\Setting::get('version') }}"></script>
--}}

@if (isset($route_name) && $route_name === 'site.product')
{{--    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints(['js/product.js'. '?' . \App\Models\Setting::get('version')])}}--}}
{{--    <script src="{{ asset('js/product.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
@elseif(isset($route_name) && $route_name === 'seller.index')
{{--    <script src="{{ asset('js/seller.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
@else
{{--    <script src="{{ asset('js/app.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
{{--    @vite--}}
@endif
{{-- Basic scripts END --}}

{{-- Invisible captcha script BEGIN --}}
@if (\App\Models\Setting::get('recaptcha.status') == 1 && isset($captcha_form_id))
    <script src="https://www.google.com/recaptcha/api.js?hl=fa" defer></script>
    <script>
        function onSubmit{{ $captcha_form_id }} (token) {
            document.getElementById("{{ $captcha_form_id }}").submit();
        }
    </script>
@endif
{{-- Invisible captcha script END --}}

{{-- Structured data BEGIN --}}

@if (isset($page) && in_array($page->route_name , ['site.index', 'contact1', 'site.guaranty', 'site.seller', 'site.category.products']))
    @include('layouts.components.structured.' . $page->route_name)
@endif
@include('layouts.components.structured.breadcrumb')
{{-- Structured data END --}}

@if (Auth::user() && session('show_popup_messages') && Auth::user()->unreadAdminMessagesCount())
    <script>
        var count = '{{ Auth::user()->unreadAdminMessagesCount() }}';
        var role_id = '{{ Auth::user()->role_id }}';
        showPopupMessages(count, role_id);
    </script>
@endif

{{-- Start Microsoft clarity script --
<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "chh4q360nh");
</script>
{{-- End Microsoft clarity script --}}

{{-- Start Alexa Certify Javascript
<script type="text/javascript">
    _atrk_opts = {atrk_acct: "ZYrok1acFH008/", domain: "itbazar.com", dynamic: true};
    (function () {
        var as = document.createElement('script');
        as.type = 'text/javascript';
        as.async = true;
        as.src = "https://certify-js.alexametrics.com/atrk.js";
        var s = document.getElementsByTagName('script')[0];
        s.parentNode.insertBefore(as, s);
    })();
</script>
<noscript><img src="https://certify.alexametrics.com/atrk.gif?account=ZYrok1acFH008/" style="display:none" height="1"
               width="1" alt=""/></noscript>
{{-- End Alexa Certify Javascript --}}


{{-- Yandex.Metrika counter
<script type="text/javascript" >
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(65428345, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
    });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/65428345" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
{{-- Yandex.Metrika counter --}}
