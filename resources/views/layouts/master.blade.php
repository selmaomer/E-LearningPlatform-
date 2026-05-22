<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="viewport" content="width=device-width, initial-scale=1">

    
    {{-- Styles --}}
    @include('layouts.links')
</head>

<body>
    {{-- Page Wrapper --}}
    <main class="main" id="top">

        {{-- Navbar --}}
        @include('layouts.navbar')

        {{-- Page Content --}}
        <section class="content-wrapper pt-0">
            @yield('front_content')
        </section>

        {{-- Footer --}}
        @include('layouts.footer')
      
    </main>

    {{-- Scripts --}}
    @include('layouts.script')
      @yield('scripts')
</body>
</html>
