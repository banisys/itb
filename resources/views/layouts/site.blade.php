<!DOCTYPE html>
<html lang="fa">
<head>
	@include('parts.head')
</head>
<body dir="rtl" class="{{ isset($css_class) ? $css_class : '' }}">

<div id="app">
	{{--
	@include('parts.header-banner')
	--}}

	@include('parts.header')

	<main id="main">
		<div class="container">
			<div id="main-content" class="bg-white">
				@yield('content')
			</div>
		</div>
	</main>

	@include('parts.footer')

	<button id="go2Top" class="scrollToTop" @click.prevent="go2Top">
		<i class="fa fa-chevron-up"></i>
	</button>
</div>


@include('parts.richdata')
@include('parts.scripts')
</body>
</html>

