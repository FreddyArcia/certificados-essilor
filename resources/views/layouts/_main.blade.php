<!DOCTYPE html>
<html lang="es-es" class="html">
<head>
    <title>{!! $title !!} | Certificados Essilor</title>
    <meta charset="utf-8">
    <link rel="icon" href="" type="image/jpeg"/>
    <meta http-equiv=”Content-Type” content=”text/html; charset=ISO-8859-1″/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="og:title" property="og:title" content="">
    <meta name="og:image" property="og:image" content=""/>
    <link href="" rel="canonical">
    <meta name="referrer" content="origin-when-cross-origin"/>
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <base href="{!! URL::to('/').'/' !!}"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('css/wizard.css') }}" rel="stylesheet" type="text/css"/>
@yield('headers')
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NJB7XZ9PZN"></script>
    <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());    gtag('config', 'G-NJB7XZ9PZN'); </script>
</head>
<body class="body" id="body">
<header id="header" class="header">
    <div class="sectionFullWidth">
        <h3 style="text-align: center;">Elige tu perfil y <span style="color: var(--colorTema1)"><b>verifica la autenticidad</b></span> de tus Lentes Essilor®.</h3>
        <span class="contLogo">
            <img src="{{asset('img/home/logoEssilorHeader.jpg')}}" alt="">
        </span>
    </div>
</header>
<div class="contGeneral" id="contGeneral">
    @yield('content')
</div>
<footer id="footer" class="footer sectionFullWidth dark">
    <p class="textBox" >Copyright ©️ 2021 Essilor Colombia - Todos los derechos reservados | <a href="{{route('dash')}}" class="linkGeneral" style="font-size: 1em;">Admin</a> </p>
</footer>
</body>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/util.js') }}"></script>
<script src="{{ asset('js/wizard.js') }}"></script>
@yield('scripts')
{{--
      Software developed by
      ╔════════════════════════════╗
      ║  ╔══╗ ╔══╗ ╔  ╗ ╔══╗ ╔══╗  ║
      ║  ║  ╗ ║ ╔╝ ║  ║ ║══╝ ║  ║  ║
      ║  ╚══╝ ╚ ╚  ╚══╝ ╚    ╚══╝  ║
      ║  ╔══╗ ╔══╗ ╔══╗ ═╦═  ╔══╗  ║
      ║  ╠══╣ ║ ╔╝ ║     ║   ╠══╣  ║
      ║  ╚  ╝ ╚ ╚  ╚══╝ ═╩═  ╚  ╝  ║
      ╚════════════════════════════╝
      Visit our website > arciait.com
--}}
</html>
