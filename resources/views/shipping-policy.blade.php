
@extends('layouts.master')

@section('title', 'Shipping & Delivery Policy | ZIL Connexion')

@section('css')
<style>
    .shipping-hero {
        background:
            linear-gradient(110deg, rgba(20,36,58,.97), rgba(20,36,58,.88)),
            url('/assets/images/home-banner2.webp') center/cover;
    }

    .shipping-nav a {
        transition: all .2s ease;
    }

    .shipping-nav a:hover {
        color: #F36B38;
        padding-left: 5px;
    }

    .shipping-section {
        scroll-margin-top: 110px;
    }

    .shipping-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .shipping-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(20,36,58,.08);
    }
</style>
@endsection

@section('content')

<!-- Breadcrumb -->
<section class="bg-[#F8F9FB] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-[#F36B38]">Home</a>
            <i class="fas fa-chevron-right text-[9px]"></i>
            <span class="font-semibold text-[#14243A]">Shipping & Delivery</span>
        </nav>
    </div>
</section>

<!-- Hero -->
<section class="shipping-hero py-16 md:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">

        <span class="inline-flex items-center gap-2 text-[#F36B38] text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fas fa-truck-fast"></i>
            Delivery Information
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
            Shipping & Delivery Policy
        </h1>

        <p class="text-gray-300 mt-5 max-w-2xl mx-auto text-sm sm:text-base leading-7">
            Everything you need to know about order processing,
            shipping arrangements and delivery information.
        </p>

        <p class="text-gray-400 text-xs mt-5">
            Last updated: December 2026
        </p>

    </div>
</section>

<!-- Introduction -->
<section class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-4xl mx-auto">
            <div class="bg-[#F8F9FB] border-l-4 border-[#F36B38] rounded-r-xl p-6 sm:p-8">
                <h2 class="text-xl font-bold text-[#14243A] mb-3">
                    Our Shipping Commitment
                </h2>

                <p class="text-sm text-gray-600 leading-7">
                    At ZIL Connexion, we aim to make the delivery process
                    straightforward and convenient. This policy explains
                    how orders are processed, dispatched and delivered.
                    Delivery availability, charges and timelines may vary
                    depending on the product and destination.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- Main Content -->
<section class="bg-[#F8F9FB] py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)] gap-8 lg:gap-12">

            <!-- Sidebar Navigation -->
            <aside>
                <div class="bg-white border border-gray-100 rounded-2xl p-6 lg:sticky lg:top-28">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#14243A] mb-5">
                        On This Page
                    </h3>

                    <nav class="shipping-nav space-y-4 text-sm text-gray-500">
                        <a href="#order-processing" class="block">01. Order Processing</a>
                        <a href="#delivery-timelines" class="block">02. Delivery Timelines</a>
                        <a href="#shipping-charges" class="block">03. Shipping Charges</a>
                        <a href="#shipping-methods" class="block">04. Shipping Methods</a>
                        <a href="#international-shipping" class="block">05. International Shipping</a>
                        <a href="#delivery-issues" class="block">06. Delivery Issues</a>
                        <a href="#tracking" class="block">07. Order Tracking</a>
                        <a href="#contact" class="block">08. Contact & Support</a>
                    </nav>

                    <div class="border-t border-gray-100 mt-6 pt-6">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#14243A]">Need Assistance?</p>
                                <p class="text-xs text-gray-400">We're here to help.</p>
                            </div>
                        </div>

                        <a href="{{ route('contact') }}"
                           class="block text-center bg-[#14243A] hover:bg-[#F36B38] text-white text-sm font-semibold py-3 rounded-lg transition">
                            Contact Support
                        </a>
                    </div>
                </div>
            </aside>

            <!-- Policy Content -->
            <main class="bg-white border border-gray-100 rounded-2xl p-6 sm:p-9 lg:p-11">

                <!-- 01 -->
                <section id="order-processing" class="shipping-section pb-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-box-open text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                01. Order Processing
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Once an order is placed, the details are reviewed
                                and prepared for processing. Processing time may
                                vary depending on product availability, order
                                quantity and any additional verification required.
                            </p>

                            <ul class="space-y-3 mt-5 text-sm text-gray-600">
                                <li class="flex gap-3">
                                    <i class="fas fa-check-circle text-[#F36B38] mt-1"></i>
                                    Orders are reviewed before dispatch.
                                </li>
                                <li class="flex gap-3">
                                    <i class="fas fa-check-circle text-[#F36B38] mt-1"></i>
                                    Product availability may affect processing time.
                                </li>
                                <li class="flex gap-3">
                                    <i class="fas fa-check-circle text-[#F36B38] mt-1"></i>
                                    Customers may be contacted if additional
                                    order information is required.
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- 02 -->
                <section id="delivery-timelines" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-calendar-days text-lg"></i>
                        </div>

                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-[#14243A]">
                                02. Delivery Timelines
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Estimated delivery timelines depend on the
                                destination, product availability, shipping
                                method and dispatch arrangements.
                            </p>

                            <div class="bg-[#F8F9FB] rounded-xl p-5 mt-5">
                                <p class="text-sm font-semibold text-[#14243A] mb-2">
                                    Important Information
                                </p>
                                <p class="text-sm text-gray-500 leading-7">
                                    Any delivery estimate displayed during
                                    checkout or communicated by our team
                                    should be treated as an estimate rather
                                    than a guaranteed delivery date.
                                </p>
                            </div>

                            <p class="text-sm text-gray-500 leading-7 mt-5">
                                Delays may occur due to weather conditions,
                                transportation disruptions, customs procedures,
                                public holidays or circumstances outside
                                our reasonable control.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 03 -->
                <section id="shipping-charges" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-indian-rupee-sign text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                03. Shipping Charges
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Shipping charges, where applicable, may depend
                                on the delivery destination, shipment size,
                                product category and selected shipping method.
                            </p>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Any applicable shipping charges should be
                                communicated during the checkout process
                                or through a separate quotation before
                                order confirmation.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 04 -->
                <section id="shipping-methods" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-truck text-lg"></i>
                        </div>

                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-[#14243A]">
                                04. Shipping Methods
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Available shipping arrangements may vary
                                according to the nature of the order and
                                destination.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                                <div class="shipping-card border border-gray-100 rounded-xl p-5">
                                    <div class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center mb-4">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <h3 class="font-bold text-[#14243A] text-sm">Standard Delivery</h3>
                                    <p class="text-xs text-gray-500 leading-6 mt-2">
                                        Regular shipping arrangements based
                                        on the destination and order requirements.
                                    </p>
                                </div>

                                <div class="shipping-card border border-gray-100 rounded-xl p-5">
                                    <div class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center mb-4">
                                        <i class="fas fa-shipping-fast"></i>
                                    </div>
                                    <h3 class="font-bold text-[#14243A] text-sm">Express Delivery</h3>
                                    <p class="text-xs text-gray-500 leading-6 mt-2">
                                        Faster shipping arrangements where
                                        available and confirmed for the order.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 05 -->
                <section id="international-shipping" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-globe text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                05. International Shipping
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                International shipping availability depends
                                on the destination country, product type,
                                applicable regulations and logistics arrangements.
                            </p>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Customs duties, import taxes, clearance fees
                                and other destination-specific charges may
                                apply. Customers should confirm applicable
                                requirements before placing an international order.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 06 -->
                <section id="delivery-issues" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-triangle-exclamation text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                06. Delivery Issues
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                If your order is delayed, arrives damaged or
                                appears to have been delivered incorrectly,
                                please contact our support team.
                            </p>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                To help us investigate, provide your order
                                number, delivery details and any relevant
                                photographs or supporting information.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 07 -->
                <section id="tracking" class="shipping-section py-9 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-location-dot text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                07. Order Tracking
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                Customers can use the order tracking facility
                                to check available shipment information.
                                Tracking updates may become available after
                                an order has been processed and dispatched.
                            </p>

                            <a href="{{ route('order.tracking') }}"
                               class="inline-flex items-center gap-2 mt-5 text-sm font-semibold text-[#F36B38] hover:text-[#DF5728]">
                                Track Your Order
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- 08 -->
                <section id="contact" class="shipping-section pt-9">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-headset text-lg"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-[#14243A]">
                                08. Contact & Support
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-4">
                                For questions about shipping, delivery
                                arrangements or an existing order, please
                                get in touch with our customer support team.
                            </p>

                            <a href="{{ route('contact') }}"
                               class="inline-flex items-center gap-2 mt-5 bg-[#14243A] hover:bg-[#F36B38] text-white text-sm font-semibold px-6 py-3 rounded-xl transition">
                                Contact Us
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="bg-white py-14">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="bg-[#14243A] rounded-2xl p-8 sm:p-10 text-center">
            <h2 class="text-2xl font-bold text-white">
                Have Questions About Your Delivery?
            </h2>

            <p class="text-gray-300 text-sm mt-3">
                Our team can help you with shipping and order-related enquiries.
            </p>

            <a href="{{ route('contact') }}"
               class="inline-flex items-center gap-2 mt-6 bg-[#F36B38] hover:bg-[#DF5728] text-white text-sm font-semibold px-7 py-3 rounded-xl transition">
                Get In Touch
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@endsection
