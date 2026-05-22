@extends('layouts.master')
@section('title', 'Home')
@section('front_content')

<!-- ============================================-->
<!-- Banner Section -->
<section class="py-0 overflow-hidden light" id="banner">

    <div class="bg-holder overlay bg-fixed"
         style="background-image: url('{{ asset('front/assets/img/elearning/bg2.jpg') }}');
                background-position: center bottom;">
    </div>

    <div class="container mt-5">
        <div class="row flex-center min-vh-100 pb-lg-9 pb-xl-0">
            <div class="col-md-11 col-lg-8 col-xl-4 text-center text-xl-start">
                <a class="btn btn-outline-danger mb-4 fs--1 border-2 rounded-pill" href="#!">
                    <span class="me-2">🎁</span>Become a pro
                </a>

                <h1 class="text-white fw-light">
                    Learn <span class="typed-text fw-bold"
                    data-typed-text='["new skills","in-demand tech","from experts","without limits"]'></span>
                    <br />anytime, anywhere
                </h1>

                <p class="lead text-white opacity-75">
                    Our platform provides high-quality educational content designed by experienced instructors.
                    Learn at your own pace, track your progress, and earn certificates upon completion.
                </p>

                <a class="btn btn-outline-light border-2 rounded-pill btn-lg mt-4 fs-0 py-2" href="#!">
                    Start Learning
                </a>
            </div>
        </div>
    </div>
</section>

</section>

<!-- WebApp Theme Section – Tight Spacing -->
<section class="py-5">
    <div class="container">
        <!-- Heading -->
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8 col-xl-7 col-xxl-6">
                <h1 class="fs-2 fs-sm-4 fs-md-5">WebApp theme of the future</h1>
                <p class="lead">Built on top of Bootstrap 5, super modular Falcon provides you gorgeous design &amp; streamlined UX for your WebApp.</p>
            </div>
        </div>

        <!-- PLAN -->
        <div class="row flex-center align-items-center mb-4">
            <div class="col-md col-lg-5 col-xl-4 ps-lg-6 mb-3 mb-md-0">
                <img class="img-fluid" src="../assets/img/icons/spot-illustrations/50.png" alt="" />
            </div>
            <div class="col-md col-lg-5 col-xl-4">
                <h5 class="text-danger mb-1"><span class="far fa-lightbulb me-2"></span>PLAN</h5>
                <h3 class="mb-2">Blueprint &amp; design</h3>
                <p class="mb-0">With Falcon as your guide, now you have a fine-tuned state-of-the-art tool to make your wireframe a reality.</p>
            </div>
        </div>

        <!-- BUILD -->
        <div class="row flex-center align-items-center mb-4">
            <div class="col-md col-lg-5 col-xl-4 pe-lg-6 order-md-2 mb-3 mb-md-0">
                <img class="img-fluid" src="../assets/img/icons/spot-illustrations/49.png" alt="" />
            </div>
            <div class="col-md col-lg-5 col-xl-4 order-md-1">
                <h5 class="text-info mb-1"><span class="far fa-object-ungroup me-2"></span>BUILD</h5>
                <h3 class="mb-2">38 Sets of components</h3>
                <p class="mb-0">Build any UI effortlessly with Falcon's robust set of layouts, 38 sets of built-in elements, carefully chosen colors, typography, and CSS helpers.</p>
            </div>
        </div>

        <!-- DEPLOY -->
        <div class="row flex-center align-items-center">
            <div class="col-md col-lg-5 col-xl-4 ps-lg-6 mb-3 mb-md-0">
                <img class="img-fluid" src="../assets/img/icons/spot-illustrations/48.png" alt="" />
            </div>
            <div class="col-md col-lg-5 col-xl-4">
                <h5 class="text-success mb-1"><span class="far fa-paper-plane me-2"></span>DEPLOY</h5>
                <h3 class="mb-2">Review and test</h3>
                <p class="mb-0">From IE to iOS, rigorously tested and optimized Falcon will give the near-perfect finishing to your webapp; from the landing page to the logout screen.</p>
            </div>
        </div>

    </div>
</section>

<!-- Features Section -->
<section class="bg-light text-center">
    <div class="container">
        <div class="row">
            <div class="col">
                <h1 class="fs-2 fs-sm-4 fs-md-5">Here's what's in it for you</h1>
                <p class="lead">Things you will get right out of the box with Falcon.</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-4">
                <div class="card card-span h-100">
                    <div class="card-span-img"><span class="fab fa-sass fs-4 text-info"></span></div>
                    <div class="card-body pt-6 pb-4">
                        <h5 class="mb-2">Bootstrap 5.x</h5>
                        <p>Build your webapp with the world's most popular front-end component library along with Falcon's 32 sets of carefully designed elements.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card card-span h-100">
                    <div class="card-span-img"><span class="fab fa-node-js fs-5 text-success"></span></div>
                    <div class="card-body pt-6 pb-4">
                        <h5 class="mb-2">SCSS &amp; Javascript files</h5>
                        <p>With your purchased copy of Falcon, you will get all the uncompressed & documented SCSS and Javascript source code files.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card card-span h-100">
                    <div class="card-span-img"><span class="fab fa-gulp fs-6 text-danger"></span></div>
                    <div class="card-body pt-6 pb-4">
                        <h5 class="mb-2">Gulp based workflow</h5>
                        <p>All the painful or time-consuming tasks in your development workflow such as compiling the SCSS or transpiring the JS are automated.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="bg-200 text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="swiper-container theme-slider" data-swiper='{"autoplay":true,"spaceBetween":5,"loop":true,"loopedSlides":5,"slideToClickedSlide":true}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="px-5 px-sm-6">
                                <p class="fs-sm-1 fs-md-2 fst-italic text-dark">Falcon is the best option if you are looking for a theme built with Bootstrap. On top of that, Falcon&apos;s creators and support staff are very brilliant and attentive to users&apos; needs.</p>
                                <p class="fs-0 text-600">- Scott Tolinski, Web Developer</p>
                                <img class="w-auto mx-auto" src="../assets/img/logos/google.png" alt="" height="45" />
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="px-5 px-sm-6">
                                <p class="fs-sm-1 fs-md-2 fst-italic text-dark">We&apos;ve become fanboys! Easy to change the modular design, great dashboard UI, enterprise-class support, fast loading time. What else do you want from a Bootstrap Theme?</p>
                                <p class="fs-0 text-600">- Jeff Escalante, Developer</p>
                                <img class="w-auto mx-auto" src="../assets/img/logos/netflix.png" alt="" height="30" />
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="px-5 px-sm-6">
                                <p class="fs-sm-1 fs-md-2 fst-italic text-dark">When I first saw Falcon, I was totally blown away by the care taken in the interface. It felt like something that I&apos;d really want to use and something I could see being a true modern replacement to the current class of Bootstrap themes.</p>
                                <p class="fs-0 text-600">- Liam Martens, Designer</p>
                                <img class="w-auto mx-auto" src="../assets/img/logos/paypal.png" alt="" height="45" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-nav">
                        <div class="swiper-button-next swiper-button-white"></div>
                        <div class="swiper-button-prev swiper-button-white"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call-to-Action Section -->
<section class="light position-relative text-white">
    <div class="bg-holder overlay"
         style="background-image: url('{{ asset('front/assets/img/generic/elearning-bg.jpg') }}');
                background-position: center;
                background-size: cover;">
    </div>

    <div class="container position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <p class="fs-3 fs-sm-4 text-white">
                    Join thousands of students learning new skills and advancing their careers through our online courses.
                </p>

                <button class="btn btn-outline-light border-2 rounded-pill btn-lg mt-4 fs-0 py-2" type="button">
                    Start Learning Today
                </button>
            </div>
        </div>
    </div>
</section>

@endsection
