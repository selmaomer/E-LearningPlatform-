<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('admin/assets/img/favicons/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('admin/assets/img/favicons/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin/assets/img/favicons/favicon-16x16.png') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin/assets/img/favicons/favicon.ico') }}">
<link rel="manifest" href="{{ asset('admin/assets/img/favicons/manifest.json') }}">
<meta name="msapplication-TileImage" content="{{ asset('admin/assets/img/favicons/mstile-150x150.png') }}">
<meta name="theme-color" content="#ffffff">

{{-- REQUIRED FIRST --}}
<script src="{{ asset('admin/assets/js/config.js') }}"></script>
<script src="{{ asset('admin/vendors/simplebar/simplebar.min.js') }}"></script>

<!-- Stylesheets -->
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<link href="{{ asset('admin/vendors/simplebar/simplebar.min.css') }}" rel="stylesheet">

<link href="{{ asset('admin/assets/css/theme-rtl.css') }}" rel="stylesheet" id="style-rtl">
<link href="{{ asset('admin/assets/css/theme.css') }}" rel="stylesheet" id="style-default">

<link href="{{ asset('admin/assets/css/user-rtl.css') }}" rel="stylesheet" id="user-style-rtl">
<link href="{{ asset('admin/assets/css/user.css') }}" rel="stylesheet" id="user-style-default">

<script>
  var isRTL = JSON.parse(localStorage.getItem('isRTL'));
  if (isRTL) {
    document.getElementById('style-default').disabled = true;
    document.getElementById('user-style-default').disabled = true;
    document.documentElement.setAttribute('dir', 'rtl');
  } else {
    document.getElementById('style-rtl').disabled = true;
    document.getElementById('user-style-rtl').disabled = true;
  }
</script>
