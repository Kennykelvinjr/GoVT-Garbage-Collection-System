{{-- Global stylesheets --}}
<link rel="stylesheet" type="text/css" href="{{ asset('assets/fonts/inter/inter.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/icons/phosphor/styles.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/ltr/all.min.css') }}">
{{-- /global stylesheets --}}

{{-- Custom css file --}}
@stack('head-css')
{{-- /custom css file --}}

{{-- Core JS files --}}
<script src="{{ asset('assets/js/configurator.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
{{-- /core JS files --}}

<script src="{{ asset('assets/js/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/components/notifications/noty.min.js') }}"></script>
<script src="{{ asset('assets/js/components/notifications/sweet_alert.min.js') }}"></script>

@stack('head-script')

<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/pages/extra_noty.js') }}"></script>

{{-- SWEET ALERT --}}
<script src="{{ asset('assets/js/components/notifications/sweet_alert.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/extra_sweetalert.js') }}"></script>

@stack('head-scriptTwo')

<script src="{{ asset('assets/loader.js') }}"></script>
