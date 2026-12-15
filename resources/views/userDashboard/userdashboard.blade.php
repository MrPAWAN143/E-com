
@extends('layouts.master')

@section('title', 'My Account')

@section('userDashboard')

@php
    $customerName = $user->name ?? 'Customer';
    $initials = collect(explode(' ', trim($customerName)))
        ->filter()
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<div class="bg-[#F8F9FB] min-h-screen py-8 md:py-12">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#F36B38] transition">
                Home
            </a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-[#14243A] font-medium">My Account</span>
        </div>


        {{-- Welcome Banner --}}
        <div class="relative overflow-hidden bg-[#14243A] rounded-2xl p-6 md:p-9 mb-8">

            {{-- Decorative circles --}}
            <div class="absolute -right-12 -top-20 w-72 h-72 rounded-full border-[35px] border-white/5"></div>
            <div class="absolute right-40 -bottom-32 w-64 h-64 rounded-full bg-[#F36B38]/10"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">

                <div class="flex items-center gap-4 md:gap-5">

                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-[#F36B38] flex items-center justify-center text-white text-2xl md:text-3xl font-bold shrink-0">
                        {{ $initials ?: 'C' }}
                    </div>

                    <div>
                        <p class="text-orange-300 text-sm font-medium mb-1">
                            Welcome back!
                        </p>

                        <h1 class="text-white text-2xl md:text-3xl font-bold mb-2">
                            Hello, {{ $customerName }}
                        </h1>

                        <p class="text-gray-300 text-sm">
                            Manage your account, orders and personal information.
                        </p>
                    </div>

                </div>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold px-6 py-3 rounded-lg transition w-full md:w-auto">
                    <i class="fa-solid fa-bag-shopping"></i>
                    Continue Shopping
                </a>

            </div>
        </div>


        {{-- Account Overview --}}
        <div class="mb-9">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-[#14243A]">
                        Account Overview
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Everything you need, all in one place.
                    </p>
                </div>
            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- My Orders --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center text-xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>

                        <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
                            Coming Soon
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2">
                        My Orders
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        View your purchases, check order details and track deliveries.
                    </p>

                </div>


                {{-- My Profile --}}
                <a href="{{ route('profile.edit') }}"
                   class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group block">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-gray-300 group-hover:text-[#F36B38] transition"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2 group-hover:text-[#F36B38] transition">
                        Personal Information
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Update your name, email address and account information.
                    </p>

                </a>


                {{-- Addresses --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
                            Coming Soon
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2">
                        My Addresses
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Manage your shipping and billing addresses for future purchases.
                    </p>

                </div>


                {{-- Login Security --}}
                <a href="{{ route('password.request') }}"
                   class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group block">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-gray-300 group-hover:text-[#F36B38] transition"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2 group-hover:text-[#F36B38] transition">
                        Login & Security
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Keep your account secure and manage your password.
                    </p>

                </a>


                {{-- Wishlist --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-heart"></i>
                        </div>

                        <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
                            Coming Soon
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2">
                        My Wishlist
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Save your favourite products and find them whenever you need.
                    </p>

                </div>


                {{-- Customer Support --}}
                <a href="{{ route('contact') }}"
                   class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-[#F36B38]/40 transition duration-300 group block">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-headset"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-gray-300 group-hover:text-[#F36B38] transition"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#14243A] mb-2 group-hover:text-[#F36B38] transition">
                        Customer Support
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Have a question? Get in touch with our customer support team.
                    </p>

                </a>

            </div>
        </div>


        {{-- Account Details & Shopping --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-9">

            {{-- Profile Summary --}}
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl p-6 md:p-7">

                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#14243A]">
                            Personal Details
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Your registered account information.
                        </p>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                       class="text-sm font-semibold text-[#F36B38] hover:text-[#DF5728]">
                        Edit Profile
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>


                <div class="space-y-5">

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Full Name</p>
                            <p class="text-sm font-semibold text-[#14243A]">
                                {{ $user->name ?? 'Not available' }}
                            </p>
                        </div>
                    </div>


                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Email Address</p>
                            <p class="text-sm font-semibold text-[#14243A]">
                                {{ $user->email ?? 'Not available' }}
                            </p>
                        </div>
                    </div>


                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                            <i class="fa-solid fa-at"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Username</p>
                            <p class="text-sm font-semibold text-[#14243A]">
                                {{ $user->username ?? 'Not available' }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>


            {{-- Shopping Card --}}
            <div class="bg-[#14243A] rounded-xl p-6 md:p-7 text-white relative overflow-hidden">

                <div class="absolute -right-10 -bottom-10 w-40 h-40 border-[20px] border-white/5 rounded-full"></div>

                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-xl bg-[#F36B38] flex items-center justify-center text-xl mb-5">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>

                    <h2 class="text-xl font-bold mb-3">
                        Ready to Explore?
                    </h2>

                    <p class="text-sm text-gray-300 leading-relaxed mb-7">
                        Discover our latest products and find something you'll love.
                    </p>

                    <a href="{{ route('product') }}"
                       class="inline-flex items-center gap-2 bg-[#F36B38] hover:bg-[#DF5728] text-white text-sm font-semibold px-5 py-3 rounded-lg transition">
                        Explore Products
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>

        </div>


        {{-- Account Security Notice --}}
        <div class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div>
                    <h3 class="font-bold text-[#14243A] mb-1">
                        Your Account, Your Control
                    </h3>

                    <p class="text-sm text-gray-500">
                        Keep your personal information updated and protect your account.
                    </p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="text-sm font-semibold text-[#F36B38] hover:text-[#DF5728] whitespace-nowrap">
                Manage Account
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>

        </div>

    </div>
</div>

@endsection


@section('javascript')
@endsection
