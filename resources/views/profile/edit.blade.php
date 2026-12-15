
@extends('layouts.master')

@section('title', 'My Profile')

@section('userDashboard')

<div class="min-h-screen bg-[#F8F9FB] py-8 md:py-12">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#F36B38]">Home</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('user.dashboard') }}" class="hover:text-[#F36B38]">My Account</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-[#14243A] font-medium">My Profile</span>
        </div>

        {{-- Heading --}}
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-[#14243A]">
                Account Settings
            </h1>
            <p class="text-gray-500 text-sm mt-2">
                Manage your personal information, password and account security.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-7">

            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 p-5 sticky top-24">

                    <div class="flex items-center gap-3 pb-5 border-b border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-[#14243A] text-white flex items-center justify-center text-lg font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-bold text-[#14243A] truncate">
                                {{ auth()->user()->name }}
                            </h3>
                            <p class="text-xs text-gray-500 truncate">
                                {{ auth()->user()->email }}
                            </p>
                        </div>
                    </div>

                    <nav class="pt-4 space-y-2">

                        <a href="{{ route('user.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-[#F36B38] transition">
                            <i class="fa-solid fa-gauge-high w-5"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-3 py-3 rounded-lg bg-orange-50 text-[#F36B38] font-semibold text-sm">
                            <i class="fa-solid fa-user-pen w-5"></i>
                            Personal Information
                        </a>

                        <a href="{{ route('product') }}"
                           class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-[#F36B38] transition">
                            <i class="fa-solid fa-bag-shopping w-5"></i>
                            Continue Shopping
                        </a>

                        <a href="{{ route('contact') }}"
                           class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-[#F36B38] transition">
                            <i class="fa-solid fa-headset w-5"></i>
                            Customer Support
                        </a>

                    </nav>
                </div>
            </aside>


            {{-- Main Content --}}
            <main class="lg:col-span-3 space-y-6">

                {{-- Profile Information --}}
                <section class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Personal Information
                                </h2>
                                <p class="text-xs text-gray-500 mt-1">
                                    Update your name and email address.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                </section>


                {{-- Password --}}
                <section class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="fa-solid fa-lock"></i>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Password & Security
                                </h2>
                                <p class="text-xs text-gray-500 mt-1">
                                    Keep your account secure with a strong password.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @include('profile.partials.update-password-form')
                    </div>

                </section>


                {{-- Delete Account --}}
                <section class="bg-white border border-red-100 rounded-xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-red-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                                <i class="fa-solid fa-trash-can"></i>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-red-600">
                                    Delete Account
                                </h2>
                                <p class="text-xs text-gray-500 mt-1">
                                    Permanently remove your account and associated information.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @include('profile.partials.delete-user-form')
                    </div>

                </section>

            </main>

        </div>

    </div>

</div>

@endsection

@section('scripts')
@endsection
