<!DOCTYPE html>
<html lang="en">
@include('layouts.partials.head')
<body>
    <div class="wrapper">
        @auth
           @include('layouts.partials.sidebar')
        @endauth
		<div class="main" style="background-image: url('{{ asset('assets/img/bg-web.jpg') }}'); background-size:cover">
            @include('layouts.partials.navbar')
			<main class="content position-relative">
				<div class="container-fluid p-0">
                    @auth
                        <h1 class="h3 mb-3"><strong>@yield('title')</strong></h1>
                    @endauth
                    @yield('content')
				</div>
			</main>
            @include('layouts.partials.footer')
		</div>
	</div>
    @include('layouts.partials.scripts')
</body>
</html>
