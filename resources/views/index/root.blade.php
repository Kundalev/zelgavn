<?php
if((!empty($_GET['utm_content']) || !empty($_GET['utm_medium']) || !empty($_GET['utm_source']) || !empty($_GET['utm_campaign']) || !empty($_GET['utm_keyword'])) && empty($_SESSION['utm_mark'])){
    $utm_mark = [];
    if(!empty($_GET['utm_content'])){
        $utm_mark['utm_content'] = htmlspecialchars($_GET['utm_content']);
    }
    if(!empty($_GET['utm_medium'])){
        $utm_mark['utm_medium'] = htmlspecialchars($_GET['utm_medium']);
    }
    if(!empty($_GET['utm_source'])){
        $utm_mark['utm_source'] = htmlspecialchars($_GET['utm_source']);
    }
    if(!empty($_GET['utm_campaign'])){
        $utm_mark['utm_campaign'] = htmlspecialchars($_GET['utm_campaign']);
    }
    if(!empty($_GET['utm_keyword'])){
        $utm_mark['utm_keyword'] = htmlspecialchars($_GET['utm_keyword']);
    }
    session(['utm_mark' => $utm_mark]);
}
    $cache_v = 31;


    // $roistat = "https://cloud.roistat.com/api/site/1.0/158086/event/register?" . http_build_query([
    //     'event' => 'new_lead',
    //     'visit' => array_key_exists('roistat_visit', $_COOKIE) ? $_COOKIE['roistat_visit'] : 'nocookie'
    // ]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, shrink-to-fit=no, initial-scale=1.0">
    @if(isset($seo_view) && $seo_view)
        {!! $seo_view !!}
    @else
        <title>
            @if(View::hasSection('pageTitle'))
                @yield('pageTitle') | Зеленая гавань
            @else
                Зеленая гавань
            @endif
        </title>
    @endif
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('../assets/index/img/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('../assets/index/img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('../assets/index/img/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('../assets/index/img/favicon/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('../assets/index/img/favicon/safari-pinned-tab.svg') }}" color="#228e16">
    <link rel="shortcut icon" href="{{ asset('../assets/index/img/favicon/favicon.ico') }}">
    <meta name="msapplication-TileColor" content="#00a300">
    <meta name="msapplication-config" content="{{ asset('../assets/index/img/favicon/browserconfig.xml') }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="facebook-domain-verification" content="5eylv3hp4eo7msog2o6mgq07ss8w20" />
    <link rel="stylesheet" href="{{ timed_asset('assets/index/css/style.css') }}">

    @stack('styles')
    <link rel="stylesheet" href="{{ timed_asset('assets/index/css/custom.css') }}">
    @auth
    <link rel="stylesheet" href="{{ timed_asset('assets/index/css/dev.css') }}">
    @endauth
    <link rel="stylesheet" href="{{ asset('assets/index/css/image-compare-viewer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/svgstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/libs/jquery.formstyler.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/libs/jquery.formstyler.theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/libs/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/libs/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/custom-paa.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/rangeSlider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/index/css/alerts.min.css') }}">
{{--    <link rel="stylesheet" href="{{ asset('assets/index/css/snow.css') }}">--}}


    @stack('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.css"/>
    <link rel="stylesheet" href="{{ asset('assets/index/css/tiny-slider.css') }}">
    <script async crossorigin="anonymous" type="application/javascript" src="https://widget.videoforce.io/e37bdf45-91a8-4954-a9e2-ab23232e8302"></script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-MF6GQ4N');</script>
    <!-- End Google Tag Manager -->
    <!-- BEGIN JIVOSITE INTEGRATION WITH ROISTAT -->
    <script>
        (function(w, d, s, h) {
            w.roistatWithJivoSiteIntegrationWebHook = 'https://cloud.roistat.com/integration/webhook?key=c20374e69a3df603e9595711d549a9a1';
            var p = d.location.protocol == "https:" ? "https://" : "http://";
            var u = "/static/marketplace/JivoSite/script.js";
            var js = d.createElement(s); js.async = 1; js.src = p+h+u; var js2 = d.getElementsByTagName(s)[0]; js2.parentNode.insertBefore(js, js2);
        })(window, document, 'script', 'cloud.roistat.com');
    </script>
    <!-- END JIVOSITE INTEGRATION WITH ROISTAT -->
    <!-- BEGIN JIVOSITE INTEGRATION WITH ROISTAT -->

    <script type='text/javascript'>
        var getCookie = window.getCookie = function (name) {
            var matches = document.cookie.match(new RegExp("(?:^|; )" + name.replace(/([.$?*|{}()[]\/+^])/g, '$1') + "=([^;]*)"));
            return matches ? decodeURIComponent(matches[1]) : 'nocookie';
        };

        function jivo_onLoadCallback() {
            var visit = getCookie('roistat_visit');
            if (visit === 'nocookie') {
                window.onRoistatAllModulesLoaded = function () {
                    window.roistat.registerOnVisitProcessedCallback(function () {
                        jivo_api.setUserToken(window.roistat.getVisit());
                    });
                };
            } else {
                jivo_api.setUserToken(visit);
            }
        }

    </script>
{{--    {!! htmlScriptTagJsApi() !!}--}}
    <!-- END JIVOSITE INTEGRATION WITH ROISTAT -->
</head>
<body class="@yield('body-class')">
{{--<div id="snow-animation-container"></div>--}}
<!-- <div id="particles-js"></div> --> 

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MF6GQ4N" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


@include('index.layouts.header')


@yield('content')

@include('index.layouts.footer')
@include('index.layouts.modal-menu')

@include('index.layouts.modal')
<!--
     	@if(empty($_COOKIE['cookies_presentation']))
       <div class="b-presentation">
            <div class="b-presentations__wrap">
                    <button class="b-presentation__close" type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg viewBox="0 0 18 18" fill="none">
                            <path d="M1 17L9 9M17 1L9 9M1 1L9 9M9 9L17 17" stroke="white" stroke-width="2" stroke-linecap="round"></path>
                        </svg>
                    </button>
                <a target="_blank" href="https://zelgavan.by/immovables" class="b-presentation__link">
                    <img src="{{ asset('assets/index/img/banner_desk.webp') }}" class="b-presentation__img-desk" />
                </a>
                <a target="_blank" href="https://zelgavan.by/immovables" class="b-presentation__mob-wrap">
                    <img src="{{ asset('assets/index/img/banner-mobile.webp') }}" class="b-presentation__img-mob" />
                </a>
            </div>
        </div> 
	@endif 
-->

@stack('before_scripts')
<script src="{{ timed_asset('assets/index/js/app.js') }}"></script>
<script src="{{ asset('assets/index/js/image-compare-viewer.js') }}"></script>
<script src="{{ timed_asset('assets/index/js/alerts.min.js') }}"></script>
<script src="{{ timed_asset('assets/index/js/custom.js') }}"></script>
<script src="{{ asset('assets/index/js/libs/jquery.formstyler.min.js') }}"></script>
<script src="{{ asset('assets/index/js/libs/jquery.inputmask.min.js') }}"></script>
<script src="{{ asset('assets/index/js/libs/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/index/js/libs/jquery.magnific-popup.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.js"></script>
<script src="{{ asset('assets/index/js/tiny-slider.js') }}"></script>
<script src="{{ asset('assets/index/js/rangeSlider.js') }}"></script>
<script src="{{ timed_asset('assets/index/js/client.js') }}"></script>

<script src="{{ asset('assets/index/js/particles.min.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js?render=6Ld23i4pAAAAAGYqFSYVsXFhX_O_Z9xksOmSGy0m"></script>

@stack('scripts')
	
@if(View::hasSection('chat_widget'))
	@yield('chat_widget')
@else
	<script src="//code.jivosite.com/widget/EASoWztJXy" async></script>
	<!-- Start of REVE Chat Script-->

    <!--script type='text/javascript'>

    window.$_REVECHAT_API || (function(d, w) { var r = $_REVECHAT_API = function(c) {r._.push(c);}; w.__revechat_account='2767692';w.__revechat_version=2;

       r._= []; var rc = d.createElement('script'); rc.type = 'text/javascript'; rc.async = true; rc.setAttribute('charset', 'utf-8');

       rc.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'static.revechat.com/widget/scripts/new-livechat.js?'+new Date().getTime();

       var s = d.getElementsByTagName('script')[0]; s.parentNode.insertBefore(rc, s);

    })(document, window);

    </script-->

    <!-- End of REVE Chat Script -->
@endif

<!-- BEGIN JIVOSITE INTEGRATION WITH ROISTAT -->
<script>
    (function (w, d, s, h) {

        w.roistatWithJivoSiteIntegrationWebHook = 'https://cloud.roistat.com/integration/webhook?key=ae85aa8a8b9ede41faadea6664d55505';
        var p = d.location.protocol == "https:" ? "https://" : "http://";
        var u = "/static/marketplace/JivoSite/script.js";
        var js = d.createElement(s);
        js.async = 1;
        js.src = p + h + u;
        var js2 = d.getElementsByTagName(s)[0];
        js2.parentNode.insertBefore(js, js2);
    })(window, document, 'script', 'cloud.roistat.com');
</script>
<!-- END JIVOSITE INTEGRATION WITH ROISTAT -->

<!-- Roistat Counter Start --> 
<script> 
(function(w, d, s, h, id) { 
    w.roistatProjectId = id; w.roistatHost = h; 
    var p = d.location.protocol == "https:" ? "https://" : "http://"; 
    var u = /^.*roistat_visit=[^;]+(.*)?$/.test(d.cookie) ? "/dist/module.js" : "/api/site/1.0/"+id+"/init?referrer="+encodeURIComponent(d.location.href); 
    var js = d.createElement(s); js.charset="UTF-8"; js.async = 1; js.src = p+h+u; var js2 = d.getElementsByTagName(s)[0]; js2.parentNode.insertBefore(js, js2); 
})(window, document, 'script', 'cloud.roistat.com', 'd2e66c57ce19a2d0a145f8e6fb8b12c8'); 
</script> 
<!-- Roistat Counter End -->

<!-- Yandex.Metrika counter --> <script type="text/javascript" > (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)}; m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)}) (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym"); ym(49900438, "init", { clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true, trackHash:true }); </script> <noscript><div><img src="https://mc.yandex.ru/watch/49900438" style="position:absolute; left:-9999px;" alt="" /></div></noscript> <!-- /Yandex.Metrika counter -->

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-145687558-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-145687558-1');

</script>

<script async src="//app.call-tracking.by/scripts/phones.js?289a647c-d452-427e-a7f7-99af1d00b977"></script>


 <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
 <script>
    $(document).ready(function() {
    $("#recipient-phone").mask("+375 (99) 99-99-999");
  });
</script>
     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
     <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment-with-locales.min.js"></script>
 <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/js/bootstrap-datetimepicker.min.js"></script>
 <script type="text/javascript">
 $(function () {
     $('#datetimepicker1').datetimepicker({
                   locale: 'ru'
                });
 });


 </script>
    <!--script>
        (function(w,d,u){
            var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
            var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://cdn-ru.bitrix24.ru/b15064632/crm/site_button/loader_8_mifr10.js');
    </script-->

</body>
</html>
