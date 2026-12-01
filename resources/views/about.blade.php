@extends('layouts.master')
@section('title' , 'About Us')

@section('css')
<link rel="stylesheet" href="{{asset('assets/css/demo.css')}}">
@endsection

<!-- @section('homepage') -->
@section('about-page')

<h1 class="bg-red">About Us</h1>


<!-- ================= ABOUT HERO ================= -->
<section class="relative overflow-hidden bg-[#14243A]">

    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/banners/about-banner.webp') }}"
             alt="Automotive spare parts"
             class="w-full h-full object-cover opacity-30">
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-[#14243A] via-[#14243A]/90 to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">

        <div class="max-w-3xl">

            <span class="inline-flex items-center gap-2 text-[#F36B38] uppercase tracking-[3px] text-sm font-semibold mb-5">
                <span class="w-8 h-[2px] bg-[#F36B38]"></span>
                About KLICK-IND
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight">
                Driven by Quality.
                <span class="text-[#F36B38]">Built on Trust.</span>
            </h1>

            <p class="text-gray-300 text-base sm:text-lg leading-8 mt-6 max-w-2xl">
                Your trusted destination for automotive parts and accessories.
                We make finding the right components simpler, more convenient
                and dependable for every customer.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">

                <a href="/shop"
                   class="inline-flex items-center gap-2 bg-[#F36B38] text-white px-7 py-3.5 rounded-lg font-semibold hover:bg-orange-600 transition duration-300">
                    Explore Products
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="/contact"
                   class="inline-flex items-center gap-2 border border-white/30 text-white px-7 py-3.5 rounded-lg font-semibold hover:bg-white hover:text-[#14243A] transition duration-300">
                    Contact Us
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= WHO WE ARE ================= -->
<section class="py-20 lg:py-24 bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

            <!-- Image -->
            <div class="relative">

                <div class="rounded-2xl overflow-hidden">
                    <img src="{{ asset('assets/images/about/about-us.webp') }}"
                         alt="Automotive parts and components"
                         class="w-full h-[380px] sm:h-[480px] object-cover">
                </div>

                <div class="absolute -bottom-6 -right-4 sm:-right-6 bg-[#F36B38] text-white p-6 sm:p-8 rounded-2xl shadow-xl max-w-[220px]">

                    <p class="text-3xl font-bold">
                        Automotive
                    </p>

                    <p class="text-sm text-white/90 mt-2">
                        Parts & Accessories
                    </p>

                </div>

            </div>


            <!-- Content -->
            <div class="lg:pl-6">

                <span class="text-[#F36B38] uppercase tracking-[3px] text-sm font-semibold">
                    Who We Are
                </span>

                <h2 class="text-3xl sm:text-4xl font-bold text-[#14243A] mt-4 leading-tight">
                    More Than Parts.
                    <span class="text-[#F36B38]">A Better Automotive Experience.</span>
                </h2>

                <p class="text-gray-600 leading-8 mt-6">
                    At KLICK-IND, we believe sourcing automotive parts should
                    be straightforward, convenient and reliable. We aim to bring
                    quality components and automotive essentials together in
                    one place to help customers find what they need.
                </p>

                <p class="text-gray-600 leading-8 mt-4">
                    From essential replacement components to vehicle accessories,
                    our focus is on making the shopping experience easier through
                    product variety, dependable service and a customer-first approach.
                </p>

                <p class="text-gray-600 leading-8 mt-4">
                    We are committed to building lasting relationships with our
                    customers by prioritising transparency, convenience and value.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= WHY CHOOSE US ================= -->
<section class="py-20 bg-[#F8F9FB]">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Heading -->
        <div class="text-center max-w-2xl mx-auto mb-14">

            <span class="text-[#F36B38] uppercase tracking-[3px] text-sm font-semibold">
                Why KLICK-IND
            </span>

            <h2 class="text-3xl sm:text-4xl font-bold text-[#14243A] mt-4">
                Why Choose Us?
            </h2>

            <p class="text-gray-600 mt-4 leading-7">
                We focus on delivering a seamless shopping experience
                with products, service and convenience you can rely on.
            </p>

        </div>


        <!-- Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">

                <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center text-[#F36B38] text-2xl">
                    <i class="fa-solid fa-award"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Quality Focus
                </h3>

                <p class="text-gray-600 text-sm leading-7 mt-3">
                    We prioritise quality and value when bringing automotive
                    components and accessories to our customers.
                </p>

            </div>


            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">

                <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center text-[#F36B38] text-2xl">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Product Variety
                </h3>

                <p class="text-gray-600 text-sm leading-7 mt-3">
                    Explore a diverse selection of automotive parts
                    and accessories across multiple categories.
                </p>

            </div>


            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">

                <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center text-[#F36B38] text-2xl">
                    <i class="fa-solid fa-handshake"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Customer First
                </h3>

                <p class="text-gray-600 text-sm leading-7 mt-3">
                    We strive to create a helpful, transparent
                    and customer-focused shopping experience.
                </p>

            </div>


            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">

                <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center text-[#F36B38] text-2xl">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Convenient Shopping
                </h3>

                <p class="text-gray-600 text-sm leading-7 mt-3">
                    Our online platform makes browsing and shopping
                    automotive essentials simple and accessible.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= MISSION & VISION ================= -->
<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Mission -->
            <div class="relative bg-[#14243A] rounded-2xl p-8 sm:p-12 overflow-hidden">

                <div class="absolute -right-10 -top-10 w-48 h-48 bg-[#F36B38]/10 rounded-full"></div>

                <div class="relative">

                    <div class="w-14 h-14 bg-[#F36B38] rounded-xl flex items-center justify-center text-white text-2xl">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold text-white mt-7">
                        Our Mission
                    </h2>

                    <p class="text-gray-300 leading-8 mt-5">
                        To simplify the automotive parts shopping experience
                        by offering convenient access to quality-focused products,
                        reliable service and customer-friendly solutions.
                    </p>

                </div>

            </div>


            <!-- Vision -->
            <div class="relative bg-[#F8F9FB] rounded-2xl p-8 sm:p-12 overflow-hidden">

                <div class="absolute -right-10 -top-10 w-48 h-48 bg-[#F36B38]/10 rounded-full"></div>

                <div class="relative">

                    <div class="w-14 h-14 bg-[#14243A] rounded-xl flex items-center justify-center text-white text-2xl">
                        <i class="fa-solid fa-eye"></i>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold text-[#14243A] mt-7">
                        Our Vision
                    </h2>

                    <p class="text-gray-600 leading-8 mt-5">
                        To become a trusted destination for automotive parts
                        and accessories by continually improving convenience,
                        product selection and customer experience.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= OUR VALUES ================= -->
<section class="py-20 bg-[#F8F9FB]">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-14">

            <span class="text-[#F36B38] uppercase tracking-[3px] text-sm font-semibold">
                What Drives Us
            </span>

            <h2 class="text-3xl sm:text-4xl font-bold text-[#14243A] mt-4">
                Our Core Values
            </h2>

            <p class="text-gray-600 leading-7 mt-4">
                The principles behind every interaction, product
                and experience we strive to deliver.
            </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Trust -->
            <div class="text-center px-6">

                <div class="w-20 h-20 mx-auto rounded-full bg-white shadow-sm flex items-center justify-center text-[#F36B38] text-3xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Trust & Transparency
                </h3>

                <p class="text-gray-600 leading-7 mt-3">
                    We believe honest communication and transparency
                    are the foundations of lasting customer relationships.
                </p>

            </div>


            <!-- Quality -->
            <div class="text-center px-6">

                <div class="w-20 h-20 mx-auto rounded-full bg-white shadow-sm flex items-center justify-center text-[#F36B38] text-3xl">
                    <i class="fa-solid fa-gem"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Quality & Value
                </h3>

                <p class="text-gray-600 leading-7 mt-3">
                    We aim to bring customers products that balance
                    quality, practicality and value.
                </p>

            </div>


            <!-- Customer -->
            <div class="text-center px-6">

                <div class="w-20 h-20 mx-auto rounded-full bg-white shadow-sm flex items-center justify-center text-[#F36B38] text-3xl">
                    <i class="fa-solid fa-users"></i>
                </div>

                <h3 class="text-xl font-bold text-[#14243A] mt-6">
                    Customer Commitment
                </h3>

                <p class="text-gray-600 leading-7 mt-3">
                    Every customer matters. We strive to make
                    every interaction helpful, simple and dependable.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->
<section class="py-20 bg-[#14243A]">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="relative overflow-hidden rounded-2xl bg-[#F36B38] px-8 py-12 sm:px-12 sm:py-16">

            <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full border-[40px] border-white/10"></div>

            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">

                <div class="max-w-2xl">

                    <h2 class="text-3xl sm:text-4xl font-bold text-white">
                        Ready to Find the Right Parts?
                    </h2>

                    <p class="text-white/90 leading-7 mt-4">
                        Explore our range of automotive parts and accessories
                        and find the essentials for your vehicle.
                    </p>

                </div>

                <a href="/shop"
                   class="shrink-0 inline-flex items-center gap-3 bg-[#14243A] text-white px-8 py-4 rounded-xl font-semibold hover:bg-[#1d3554] transition duration-300">
                    Shop Now
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>

@endsection


@section('javascript')

@endsection