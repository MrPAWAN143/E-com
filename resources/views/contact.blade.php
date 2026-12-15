
@extends('layouts.master')

@section('content')

{{-- Contact Hero --}}
<section class="relative bg-[#14243A] overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 md:py-20 text-center">
        <p class="text-[#F36B38] font-semibold uppercase tracking-[3px] text-sm mb-3">
            We're Here To Help
        </p>

        <h1 class="text-white text-3xl sm:text-4xl md:text-5xl font-bold mb-4">
            Contact Us
        </h1>

        <p class="text-gray-300 max-w-2xl mx-auto text-sm sm:text-base leading-7">
            Have a question about our products or your order?
            Get in touch with our team. We're always happy to help.
        </p>

        <div class="flex items-center justify-center gap-2 text-sm mt-6">
            <a href="{{ url('/') }}" class="text-gray-300 hover:text-[#F36B38]">
                Home
            </a>
            <i class="fa-solid fa-angle-right text-xs text-gray-500"></i>
            <span class="text-[#F36B38]">Contact Us</span>
        </div>
    </div>
</section>


{{-- Contact Information Cards --}}
<section class="py-12 md:py-16 bg-[#F8F9FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="text-center mb-9">
            <span class="text-[#F36B38] font-semibold text-sm uppercase tracking-wider">
                Get In Touch
            </span>

            <h2 class="text-2xl md:text-3xl font-bold text-[#14243A] mt-2">
                We'd Love To Hear From You
            </h2>

            <p class="text-gray-500 mt-3 text-sm md:text-base">
                Choose the most convenient way to reach our team.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            {{-- Phone --}}
            <div class="bg-white rounded-xl p-7 text-center shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-phone text-xl"></i>
                </div>

                <h3 class="text-lg font-bold text-[#14243A] mb-2">
                    Call Us
                </h3>

                <p class="text-sm text-gray-500 mb-3">
                    Speak directly with our support team.
                </p>

                <span class="text-sm font-semibold text-[#F36B38]">
                    Contact number coming soon
                </span>
            </div>

            {{-- Email --}}
            <div class="bg-white rounded-xl p-7 text-center shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-envelope text-xl"></i>
                </div>

                <h3 class="text-lg font-bold text-[#14243A] mb-2">
                    Email Us
                </h3>

                <p class="text-sm text-gray-500 mb-3">
                    Send us your questions and enquiries.
                </p>

                <span class="text-sm font-semibold text-[#F36B38]">
                    Email address coming soon
                </span>
            </div>

            {{-- Support --}}
            <div class="bg-white rounded-xl p-7 text-center shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-headset text-xl"></i>
                </div>

                <h3 class="text-lg font-bold text-[#14243A] mb-2">
                    Customer Support
                </h3>

                <p class="text-sm text-gray-500 mb-3">
                    Need assistance with an order or product?
                </p>

                <span class="text-sm font-semibold text-[#F36B38]">
                    We're here to help
                </span>
            </div>

        </div>
    </div>
</section>


{{-- Contact Form Section --}}
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-start">

            {{-- Left Information --}}
            <div class="pt-2">

                <span class="text-[#F36B38] font-semibold text-sm uppercase tracking-wider">
                    Contact Our Team
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-[#14243A] mt-3 leading-tight">
                    Let's Start a
                    <span class="text-[#F36B38]">Conversation.</span>
                </h2>

                <p class="text-gray-500 leading-7 mt-5">
                    Whether you have a question about a product, need help
                    with your order, or want to know more about our services,
                    send us a message. Our team will get back to you.
                </p>

                <div class="mt-9 space-y-6">

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-box-open"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-[#14243A]">
                                Order Assistance
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Questions about order status, delivery or returns.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-[#14243A]">
                                Product Enquiries
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Need product details or help choosing the right item?
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-comments"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-[#14243A]">
                                General Enquiries
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Share your feedback, suggestions or other questions.
                            </p>
                        </div>
                    </div>

                </div>
            </div>


            {{-- Contact Form --}}
            <div class="bg-[#F8F9FB] rounded-2xl p-5 sm:p-8 border border-gray-100">

                <h3 class="text-xl font-bold text-[#14243A] mb-2">
                    Send Us a Message
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Fill in the form below and we'll get back to you.
                </p>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-5 text-sm">
                        <i class="fa-solid fa-circle-check mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
                        <p class="font-semibold mb-2">Please correct the following:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-semibold text-[#14243A] mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter your name"
                                required
                                class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38] focus:ring-2 focus:ring-orange-100">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#14243A] mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>

                            <input type="email" name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required
                                class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38] focus:ring-2 focus:ring-orange-100">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#14243A] mb-2">
                                Phone Number
                            </label>

                            <input type="tel" name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Enter your phone number"
                                class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38] focus:ring-2 focus:ring-orange-100">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#14243A] mb-2">
                                Subject <span class="text-red-500">*</span>
                            </label>

                            <select name="subject" required
                                class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38] focus:ring-2 focus:ring-orange-100">
                                <option value="">Select a subject</option>
                                <option value="Order Enquiry" {{ old('subject') == 'Order Enquiry' ? 'selected' : '' }}>Order Enquiry</option>
                                <option value="Product Enquiry" {{ old('subject') == 'Product Enquiry' ? 'selected' : '' }}>Product Enquiry</option>
                                <option value="Shipping & Delivery" {{ old('subject') == 'Shipping & Delivery' ? 'selected' : '' }}>Shipping & Delivery</option>
                                <option value="Returns & Refunds" {{ old('subject') == 'Returns & Refunds' ? 'selected' : '' }}>Returns & Refunds</option>
                                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-semibold text-[#14243A] mb-2">
                            Your Message <span class="text-red-500">*</span>
                        </label>

                        <textarea name="message" rows="5" required
                            placeholder="Write your message here..."
                            class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none resize-y focus:border-[#F36B38] focus:ring-2 focus:ring-orange-100">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit"
                        class="mt-5 w-full bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold rounded-lg px-6 py-3.5 transition flex items-center justify-center gap-2">
                        Send Message
                        <i class="fa-solid fa-paper-plane text-sm"></i>
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-4">
                        Your information will only be used to respond to your enquiry.
                    </p>

                </form>
            </div>

        </div>
    </div>
</section>


{{-- Help Section --}}
<section class="py-12 md:py-16 bg-[#14243A]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">

        <div class="w-14 h-14 rounded-full bg-white/10 text-[#F36B38] flex items-center justify-center mx-auto mb-5">
            <i class="fa-solid fa-circle-question text-2xl"></i>
        </div>

        <h2 class="text-2xl md:text-3xl font-bold text-white">
            Need Help With Your Order?
        </h2>

        <p class="text-gray-300 text-sm md:text-base mt-3 max-w-2xl mx-auto leading-7">
            You can also visit your account to review your orders and
            check their current status.
        </p>

        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 mt-7 bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold px-7 py-3 rounded-lg transition">
            Continue Shopping
            <i class="fa-solid fa-arrow-right text-sm"></i>
        </a>

    </div>
</section>

@endsection
