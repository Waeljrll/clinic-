<!DOCTYPE html>
<html lang="en">

@include('client.layouts.partials.header')

<body class="d-flex flex-column min-vh-100">

    @include('client.layouts.partials.nav')

    <main class="flex-grow-1">
        @yield('front-content')
    </main>

    @include('client.layouts.partials.footer')

    @include('client.layouts.partials.scripts')

</body>

</html>
