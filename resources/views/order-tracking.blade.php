
@extends('layouts.master')

@section('title', 'Track Your Order | ZIL Connexion')

@section('css')
<style>
    .tracking-hero {
        background:
            linear-gradient(110deg, rgba(20, 36, 58, .97), rgba(20, 36, 58, .88)),
            url('/assets/images/home-banner2.webp') center/cover;
    }

    .tracking-input:focus {
        border-color: #F36B38;
        box-shadow: 0 0 0 3px rgba(243, 107, 56, .12);
        outline: none;
    }

    .tracking-step {
        position: relative;
        flex: 1;
        text-align: center;
    }

    .tracking-step:not(:last-child)::after {
        content: "";
        position: absolute;
        height: 4px;
        background: #E5E7EB;
        top: 20px;
        left: calc(50% + 22px);
        right: calc(-50% + 22px);
        z-index: 0;
    }

    .tracking-step.completed:not(:last-child)::after {
        background: #F36B38;
    }

    .tracking-step-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #E5E7EB;
        color: #64748B;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        position: relative;
        z-index: 1;
        font-size: 15px;
    }

    .tracking-step.completed .tracking-step-icon {
        background: #F36B38;
        color: #fff;
    }

    .tracking-step.current .tracking-step-icon {
        background: #14243A;
        color: #fff;
        box-shadow: 0 0 0 5px rgba(243, 107, 56, .16);
    }

    .tracking-step-label {
        color: #94A3B8;
        font-size: 12px;
        font-weight: 600;
    }

    .tracking-step.completed .tracking-step-label,
    .tracking-step.current .tracking-step-label {
        color: #14243A;
    }

    .tracking-timeline {
        position: relative;
        padding-left: 34px;
    }

    .tracking-timeline::before {
        content: "";
        position: absolute;
        left: 9px;
        top: 10px;
        bottom: 20px;
        width: 2px;
        background: #E5E7EB;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 28px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -34px;
        top: 3px;
        width: 20px;
        height: 20px;
        border: 4px solid #E5E7EB;
        background: #fff;
        border-radius: 50%;
        z-index: 1;
    }

    .timeline-item.completed .timeline-dot {
        background: #F36B38;
        border-color: #FDE4DA;
    }

    .timeline-item.current .timeline-dot {
        background: #14243A;
        border-color: #FDE4DA;
    }

    @media (max-width: 640px) {
        .tracking-step-label {
            font-size: 10px;
        }

        .tracking-step-icon {
            width: 34px;
            height: 34px;
            font-size: 12px;
        }

        .tracking-step:not(:last-child)::after {
            top: 16px;
            left: calc(50% + 18px);
            right: calc(-50% + 18px);
        }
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
            <span class="text-[#14243A] font-semibold">Track Order</span>
        </nav>
    </div>
</section>

<!-- Tracking Hero -->
<section class="tracking-hero py-16 md:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">

        <span class="inline-flex items-center gap-2 text-[#F36B38] text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fas fa-location-dot"></i>
            Order Tracking
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
            Track Your Order
        </h1>

        <p class="text-gray-300 mt-4 max-w-2xl mx-auto text-sm sm:text-base leading-7">
            Stay updated on your shipment. Enter your order number below
            to check the latest delivery progress.
        </p>

        <div class="bg-white rounded-2xl shadow-2xl p-5 sm:p-7 mt-9 max-w-2xl mx-auto">

            <form id="tracking-form">
                <label for="order-number" class="block text-left text-sm font-semibold text-[#14243A] mb-3">
                    Enter Your Order Number
                </label>

                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <i class="fas fa-box absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input
                            type="text"
                            id="order-number"
                            placeholder="e.g. ZIL-8K4P2M9Q"
                            class="tracking-input w-full border border-gray-200 rounded-xl pl-11 pr-4 py-4 text-sm text-[#14243A] transition"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold px-8 py-4 rounded-xl transition flex items-center justify-center gap-2"
                    >
                        Track Order
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <p class="text-xs text-gray-400 text-left mt-3">
                    For this frontend demo, try:
                    <button type="button" id="sample-order" class="text-[#F36B38] font-semibold hover:underline">
                        ZIL-8K4P2M9Q
                    </button>
                </p>
            </form>

            <p id="tracking-error" class="hidden text-sm text-red-600 text-left mt-4">
                <i class="fas fa-circle-exclamation mr-1"></i>
                We couldn't find an order with that number. Please check and try again.
            </p>

        </div>
    </div>
</section>

<!-- Tracking Results -->
<section id="tracking-results" class="hidden bg-[#F8F9FB] py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Result Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm text-gray-500 mb-1">Tracking information</p>
                <h2 class="text-2xl font-bold text-[#14243A]">
                    Order <span id="result-order-number"></span>
                </h2>
            </div>

            <span class="inline-flex items-center gap-2 bg-orange-50 text-[#DF5728] px-4 py-2 rounded-full text-sm font-semibold w-fit">
                <span class="w-2 h-2 bg-[#F36B38] rounded-full"></span>
                <span id="result-status">Shipped</span>
            </span>
        </div>

        <!-- Delivery Summary -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-8 mb-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-10">
                <div>
                    <p class="text-sm text-gray-500 mb-2">Estimated Delivery</p>
                    <h3 class="text-2xl sm:text-3xl font-bold text-[#14243A]" id="delivery-date">
                        22 December 2026
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">Your order is on its way!</p>
                </div>

                <div class="flex items-center gap-3 bg-[#F8F9FB] rounded-xl p-4">
                    <div class="w-11 h-11 rounded-full bg-orange-100 text-[#F36B38] flex items-center justify-center">
                        <i class="fas fa-truck-fast text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Shipping Method</p>
                        <p class="text-sm font-bold text-[#14243A]">Standard Delivery</p>
                    </div>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="flex items-start">
                <div class="tracking-step completed">
                    <div class="tracking-step-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <p class="tracking-step-label">Confirmed</p>
                </div>

                <div class="tracking-step completed">
                    <div class="tracking-step-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <p class="tracking-step-label">Processing</p>
                </div>

                <div class="tracking-step current">
                    <div class="tracking-step-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <p class="tracking-step-label">Shipped</p>
                </div>

                <div class="tracking-step">
                    <div class="tracking-step-icon">
                        <i class="fas fa-truck-fast"></i>
                    </div>
                    <p class="tracking-step-label">Out for Delivery</p>
                </div>

                <div class="tracking-step">
                    <div class="tracking-step-icon">
                        <i class="fas fa-house-circle-check"></i>
                    </div>
                    <p class="tracking-step-label">Delivered</p>
                </div>
            </div>

        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Shipment Timeline -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-8">
                <div class="flex items-center justify-between gap-3 mb-7">
                    <h3 class="text-lg font-bold text-[#14243A]">Shipment Updates</h3>
                    <span class="text-xs text-gray-400">Latest updates</span>
                </div>

                <div class="tracking-timeline">

                    <div class="timeline-item completed">
                        <span class="timeline-dot"></span>
                        <p class="text-sm font-bold text-[#14243A]">Order Confirmed</p>
                        <p class="text-sm text-gray-500 mt-1">Your order has been successfully placed.</p>
                        <p class="text-xs text-gray-400 mt-2">18 December 2026 · 10:30 AM</p>
                    </div>

                    <div class="timeline-item completed">
                        <span class="timeline-dot"></span>
                        <p class="text-sm font-bold text-[#14243A]">Order Processing</p>
                        <p class="text-sm text-gray-500 mt-1">Your items have been packed and prepared for dispatch.</p>
                        <p class="text-xs text-gray-400 mt-2">19 December 2026 · 02:15 PM</p>
                    </div>

                    <div class="timeline-item current">
                        <span class="timeline-dot"></span>
                        <p class="text-sm font-bold text-[#14243A]">Order Shipped</p>
                        <p class="text-sm text-gray-500 mt-1">Your package has left our warehouse and is on its way.</p>
                        <p class="text-xs text-gray-400 mt-2">20 December 2026 · 09:45 AM</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <p class="text-sm font-semibold text-gray-400">Out for Delivery</p>
                        <p class="text-sm text-gray-400 mt-1">Your package will be handed over for final delivery.</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <p class="text-sm font-semibold text-gray-400">Delivered</p>
                        <p class="text-sm text-gray-400 mt-1">Your package will be marked delivered once received.</p>
                    </div>

                </div>
            </div>

            <!-- Order Information -->
            <div class="space-y-6">

                <!-- Order Info -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="text-lg font-bold text-[#14243A] mb-5">Order Information</h3>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Order Number</span>
                            <span class="font-semibold text-[#14243A]" id="info-order-number">ZIL-8K4P2M9Q</span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Order Date</span>
                            <span class="font-semibold text-[#14243A]">18 Dec 2026</span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Payment Status</span>
                            <span class="font-semibold text-green-600">Paid</span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Payment Method</span>
                            <span class="font-semibold text-[#14243A]">Bank Transfer</span>
                        </div>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="text-lg font-bold text-[#14243A] mb-5">Delivery Address</h3>

                    <div class="flex gap-3">
                        <div class="w-10 h-10 shrink-0 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fas fa-location-dot"></i>
                        </div>

                        <div>
                            <p class="font-bold text-[#14243A]">User Name</p>
                            <p class="text-sm text-gray-500 leading-6 mt-1">
                                24, Example Street,<br>
                                New Delhi, Delhi - 110001<br>
                                India
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Demo Notice -->
        <p class="text-xs text-gray-400 text-center mt-8">
            This is sample tracking information for frontend demonstration purposes.
            Actual shipment updates will be connected later.
        </p>

    </div>
</section>

<!-- Support Section -->
<section class="bg-white py-14 md:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">

        <div class="w-14 h-14 bg-orange-50 text-[#F36B38] rounded-2xl flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-headset text-2xl"></i>
        </div>

        <h2 class="text-2xl sm:text-3xl font-bold text-[#14243A]">
            Need Help With Your Order?
        </h2>

        <p class="text-gray-500 text-sm sm:text-base mt-3 max-w-xl mx-auto leading-7">
            If you have questions about your shipment or need assistance,
            our support team is here to help.
        </p>

        <a
            href="{{ route('contact') }}"
            class="inline-flex items-center gap-2 mt-7 bg-[#14243A] hover:bg-[#F36B38] text-white font-semibold px-7 py-3.5 rounded-xl transition"
        >
            Contact Support
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>
</section>

@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('tracking-form');
    const input = document.getElementById('order-number');
    const error = document.getElementById('tracking-error');
    const results = document.getElementById('tracking-results');
    const sampleButton = document.getElementById('sample-order');

    // Sample frontend tracking number
    const sampleOrderNumber = 'ZIL-8K4P2M9Q';

    function trackOrder(orderNumber) {

        const enteredNumber = orderNumber.trim().toUpperCase();

        error.classList.add('hidden');
        results.classList.add('hidden');

        if (enteredNumber !== sampleOrderNumber) {
            error.classList.remove('hidden');
            return;
        }

        document.getElementById('result-order-number').textContent = enteredNumber;
        document.getElementById('info-order-number').textContent = enteredNumber;

        results.classList.remove('hidden');

        setTimeout(function () {
            results.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, 100);
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        trackOrder(input.value);
    });

    sampleButton.addEventListener('click', function () {
        input.value = sampleOrderNumber;
        trackOrder(sampleOrderNumber);
    });

});
</script>
@endsection
