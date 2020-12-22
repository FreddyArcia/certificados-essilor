<!DOCTYPE html>
<html lang="es-es" class="html">
<head>
    <title>{!! $title !!} | Dashboard</title>
    <meta charset="utf-8">
    <link rel="icon" href="" type="image/jpeg"/>
    <meta http-equiv=”Content-Type” content=”text/html; charset=ISO-8859-1″/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <base href="{!! URL::to('/').'/' !!}"/>
    <link href="{{ asset('css/app_admin.css') }}" rel="stylesheet" type="text/css"/>
    @yield('headers')
</head>
<body class="body" id="body">
<div class="contGeneral" id="contGeneral">
    @yield('content')
</div>
<footer id="footer" class="footer sectionFullWidth dark">
</footer>
</body>
<script src="{{ asset('js/app_admin.js') }}"></script>
@yield('scripts')
</html>
