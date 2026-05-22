<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Dashboard')</title>

    {{-- ✅ MUST be inside head --}}
    @include('admin.dashboards.layouts.head-links')
</head>
@stack('scripts')
<body>

<!-- ===============================================-->
<!-- Main Content -->
<!-- ===============================================-->
<main class="main" id="top">
    <div class="container" data-layout="container">

        {{-- ✅ Falcon container script --}}
        @include('admin.dashboards.layouts.script-main')
    @include('admin.dashboards.layouts.sidebar')

        {{-- ================= CONTENT ================= --}}
        <div class="content">

            {{-- Optional top navbar --}}
            @include('admin.dashboards.layouts.navbar')

            {{-- Page Content --}}
            <div class="card mb-3">
                <div class="card-body">
                    @yield('admin_content')
                </div>
            </div>

            {{-- Footer --}}
            @include('admin.dashboards.layouts.footer')
       
        </div>

    </div>
</main>
<!-- ===============================================-->
<!-- End Main Content -->
<!-- ===============================================-->

{{-- ✅ JS MUST be at bottom --}}
@include('admin.dashboards.layouts.footer-scripts')
@yield('scripts')
</body>
</html>
