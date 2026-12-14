<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="scroll-behavior:smooth;">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Анастасия Милова — Laravel + Livewire Developer' }}</title>
    <meta name="description" content="Разработка современных сайтов на Laravel + Livewire. Лендинги, корпоративные сайты, системы управления заказами. От 15 000 ₽.">

    <meta property="og:title" content="{{ $title ?? 'Анастасия Милова — Laravel + Livewire Developer' }}">
    <meta property="og:description" content="Разработка современных сайтов на Laravel + Livewire. Лендинги, корпоративные сайты, системы управления заказами. От 15 000 ₽.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->is('/') ? url('/').'/' : url()->current() }}">
    <meta property="og:site_name" content="Анастасия Милова — разработка сайтов">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:image" content="{{ asset('images/typingme1.jpeg') }}?v=2">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="839">
    <meta property="og:image:alt" content="Анастасия Милова — разработка сайтов">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Анастасия Милова — Laravel + Livewire Developer' }}">
    <meta name="twitter:description" content="Разработка современных сайтов на Laravel + Livewire. Лендинги, корпоративные сайты, системы управления заказами. От 15 000 ₽.">
    <meta name="twitter:image" content="{{ asset('images/typingme1.jpeg') }}?v=2">

    <link rel="icon" href="{{ asset('images/fav1.jpeg') }}" type="image/jpeg">
    <link rel="preload" as="image" href="{{ asset('images/landingbg.jpeg') }}" fetchpriority="high">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="preconnect" href="https://bunny.net">
    <link href="https://bunny.net" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://jsdelivr.net"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=115072183', 'ym');

        ym(115072183, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/115072183" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</head>
    <body class="font-sans antialiased bg-cover bg-center bg-no-repeat overflow-x-hidden" style="scroll-behavior:smooth; background-image: url('{{ asset('images/landingbg.jpeg') }}');">
        <div class="min-h-screen">
            <livewire:layout.navigation-landing />

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
