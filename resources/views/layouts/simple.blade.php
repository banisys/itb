<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.head')
</head>

<body style="position: fixed;top: 0;bottom: 0;left: 0;right: 0;background-color: #f4f4f4" dir="rtl"
      class="{{ isset($page) ? $page->css_class : '' }}">
<div id="app" class="h-100">
    @yield('content')
</div>

@include('layouts.last-scripts')

</body>
</html>

