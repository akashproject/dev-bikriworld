<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="msapplication-TileColor" content="#0E0E0E">
    <meta name="template-color" content="#0E0E0E">
    <meta name="description" content="Index page">
    <meta name="keywords" content="index, page">
    <meta name="author" content="">
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('/assets/frontend/images/template/favicon.svg') }}">
    <link href="{{ url('/assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('/assets/frontend/css/customer.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('/assets/frontend/css/plugins/magnific-popup.css') }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>

<body>
    @include('layouts.header')
    {{ $slot }}
    @include('layouts.footer')
    <script>
        let globalUrl = "{{ env("APP_URL") }}"
    </script>
    <script src="{{ url('assets/frontend/js/vendors/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/jquery-3.6.0.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="{{ url('assets/frontend/js/vendors/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/waypoints.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/wow.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/magnific-popup.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/select2.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/isotope.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/scrollup.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/swiper-bundle.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/noUISlider.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/slider.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/counterup.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/jquery.countdown.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/jquery.elevatezoom.js') }}"></script>
    <script src="{{ url('assets/frontend/js/vendors/slick.js') }}"></script>
    <script src="{{ url('assets/frontend/js/main.js') }}"></script>
    <script src="{{ url('assets/frontend/js/shop.js') }}"></script>
    <script src="{{ url('assets/frontend/js/customer.js') }}"></script>
</body>

</html>