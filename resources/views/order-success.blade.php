
@extends('layouts.master')

@section('title', 'Order Confirmation')

@section('content')

@php
    $customer = $order['customer'];

    $shippingAddress = [
        'address' => $customer['address'] ?? '',
        'city' => $customer['city'] ?? '',
        'postal_code' => $customer['postal_code'] ?? '',
    ];

    $billingAddress = $customer['billing_address'] ?? $shippingAddress;

    $paymentMethod = ($customer['payment_method'] ?? '') === 'cod'
        ? 'Cash on Delivery'
        : 'Bank Transfer';

    $shippingMethod = ($order['shipping_method'] ?? 'standard') === 'express'
        ? 'Express Shipping'
        : 'Standard Shipping';

    $orderDate = \Carbon\Carbon::parse($order['created_at'])
        ->format('d M Y, h:i A');

    $canManageOrder = ($order['status'] ?? '') === 'Pending';
@endphp

<section class="bg-[#F8F9FB] py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- SUCCESS HEADER --}}
        <div class="bg-white rounded-xl border border-gray-200 p-7 md:p-10 text-center mb-8">

            <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-5">
                <i class="fa-solid fa-check text-4xl"></i>
            </div>

           @if(($order['status'] ?? '') === 'Cancelled')

             <h1 class="text-2xl md:text-3xl font-bold text-red-600 mb-2">
                 Order Cancelled!
             </h1>

             <p class="text-gray-600">
                 Your order has been cancelled successfully.
                 We hope to serve you again soon.
             </p>

            @else
            
                <h1 class="text-2xl md:text-3xl font-bold text-green-700 mb-2">
                    Thank You! Your Order Has Been Placed.
                </h1>
            
                <p class="text-gray-600">
                    We have received your order and will process it shortly.
                </p>
            
            @endif

            <div class="mt-6">
                <p class="text-sm text-gray-500">Order Number</p>
                <p class="text-xl font-bold text-[#F36B38] mt-1">
                    {{ $order['order_number'] }}
                </p>
            </div>

            <span class="inline-flex mt-4 items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold
                {{ $order['status'] === 'Cancelled' ? 'bg-red-50 text-red-600' : 'bg-yellow-50 text-yellow-700' }}">
                <i class="fa-regular fa-clock"></i>
                {{ $order['status'] }}
            </span>

        </div>

        {{-- ORDER DETAILS --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7 mb-8">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                <div>
                    <h2 class="text-xl font-bold text-[#14243A]">
                        Order Details
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Your contact, delivery and payment information.
                    </p>
                </div>

                <p class="text-sm text-gray-500">
                    Order Date: <span class="font-semibold text-[#14243A]">{{ $orderDate }}</span>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- 1. CONTACT INFORMATION --}}
                <div class="border border-gray-200 rounded-xl p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <h3 class="font-bold text-[#14243A]">
                            Contact Information
                        </h3>
                    </div>

                    <div class="space-y-2 text-sm">
                        <p class="font-semibold text-[#14243A]">
                            {{ $customer['name'] }}
                        </p>
                        <p class="text-gray-600 break-all">
                            <i class="fa-regular fa-envelope w-5 text-gray-400"></i>
                            {{ $customer['email'] }}
                        </p>
                        <p class="text-gray-600">
                            <i class="fa-solid fa-phone w-5 text-gray-400"></i>
                            {{ $customer['phone'] }}
                        </p>
                    </div>
                </div>

                {{-- 2. SHIPPING ADDRESS --}}
                <div class="border border-gray-200 rounded-xl p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <h3 class="font-bold text-[#14243A]">
                            Shipping Address
                        </h3>
                    </div>

                    <div class="text-sm text-gray-600 leading-6">
                        {{ $shippingAddress['address'] }}<br>
                        {{ $shippingAddress['city'] }}<br>
                        Postal Code: {{ $shippingAddress['postal_code'] }}
                    </div>
                </div>

                {{-- 3. SHIPPING METHOD --}}
                <div class="border border-gray-200 rounded-xl p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-truck"></i>
                        </span>
                        <h3 class="font-bold text-[#14243A]">
                            Shipping Method
                        </h3>
                    </div>

                    <p class="text-sm font-semibold text-[#14243A]">
                        {{ $shippingMethod }}
                    </p>
                </div>

                {{-- 4. PAYMENT METHOD --}}
                <div class="border border-gray-200 rounded-xl p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-regular fa-credit-card"></i>
                        </span>
                        <h3 class="font-bold text-[#14243A]">
                            Payment Method
                        </h3>
                    </div>

                    <p class="text-sm font-semibold text-[#14243A]">
                        {{ $paymentMethod }}
                    </p>
                </div>

                {{-- 5. BILLING ADDRESS --}}
                <div class="border border-gray-200 rounded-xl p-5 md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-lg bg-orange-50 text-[#F36B38] flex items-center justify-center">
                            <i class="fa-solid fa-file-invoice"></i>
                        </span>
                        <h3 class="font-bold text-[#14243A]">
                            Billing Address
                        </h3>
                    </div>

                    @if(!empty($customer['billing_same_as_shipping']))
                        <p class="text-xs text-green-600 font-semibold mb-2">
                            <i class="fa-solid fa-check-circle mr-1"></i>
                            Same as shipping address
                        </p>
                    @endif

                    <div class="text-sm text-gray-600 leading-6">
                        {{ $billingAddress['address'] ?? '' }}<br>
                        {{ $billingAddress['city'] ?? '' }}<br>
                        Postal Code: {{ $billingAddress['postal_code'] ?? '' }}
                    </div>
                </div>

            </div>

            {{-- CHANGE SHIPPING ADDRESS --}}
            @if($canManageOrder)

                <div class="border-t border-gray-200 mt-7 pt-6">

                    <button type="button"
                        id="toggle-shipping-edit"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-[#F36B38] hover:text-[#df5728]">
                        <i class="fa-regular fa-pen-to-square"></i>
                        Change Shipping Address
                    </button>

                    <div id="shipping-edit-form" class="hidden mt-5 bg-gray-50 rounded-xl p-5">

                        <h3 class="font-bold text-[#14243A] mb-4">
                            Update Delivery Address
                        </h3>

                        <form action="{{ route('checkout.shipping.update') }}" method="POST">
                            @csrf

                            <div class="space-y-4">

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Street Address
                                    </label>
                                    <textarea name="address" rows="3" required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:border-[#F36B38] outline-none">{{ old('address', $shippingAddress['address']) }}</textarea>
                                    @error('address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            City
                                        </label>
                                        <input type="text" name="city" required
                                            value="{{ old('city', $shippingAddress['city']) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:border-[#F36B38] outline-none">
                                        @error('city')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Postal Code
                                        </label>
                                        <input type="text" name="postal_code" required
                                            value="{{ old('postal_code', $shippingAddress['postal_code']) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:border-[#F36B38] outline-none">
                                        @error('postal_code')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <button type="submit"
                                        class="bg-[#F36B38] hover:bg-[#df5728] text-white px-6 py-3 rounded-lg text-sm font-semibold">
                                        Save Address
                                    </button>

                                    <button type="button" id="cancel-shipping-edit"
                                        class="border border-gray-300 text-gray-600 px-6 py-3 rounded-lg text-sm font-semibold">
                                        Cancel
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            @endif

        </div>

        {{-- PRODUCTS AND SUMMARY --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-5 md:p-7">

                <h2 class="text-xl font-bold text-[#14243A] mb-6">
                    Ordered Products
                </h2>

                <div class="space-y-5">

                    @foreach($order['items'] as $item)

                        @php
                            $image = $item['image'] ?? '';

                            $imageUrl = \Illuminate\Support\Str::startsWith(
                                $image,
                                ['http://', 'https://']
                            ) ? $image : asset($image);
                        @endphp

                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 border-b border-gray-100 pb-5 last:border-0 last:pb-0">

                            <img src="{{ $imageUrl }}"
                                alt="{{ $item['name'] }}"
                                class="w-24 h-24 object-contain rounded-lg bg-gray-50 p-2">

                            <div class="flex-1">
                                <h3 class="font-semibold text-[#14243A]">
                                    {{ $item['name'] }}
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Quantity: {{ $item['quantity'] }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    Unit Price: ₹{{ number_format($item['price'], 2) }}
                                </p>
                            </div>

                            <p class="font-bold text-[#14243A]">
                                ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                            </p>

                        </div>

                    @endforeach

                </div>
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-6 h-fit">

                <h2 class="text-xl font-bold text-[#14243A] mb-6">
                    Order Summary
                </h2>

                <div class="flex justify-between text-sm text-gray-600 mb-4">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($order['subtotal'], 2) }}</span>
                </div>

                <div class="flex justify-between text-sm text-gray-600 mb-4">
                    <span>Discount</span>
                    <span class="text-green-600">
                        - ₹{{ number_format($order['discount'], 2) }}
                    </span>
                </div>

                @if(!empty($order['coupon']))
                    <div class="flex justify-between text-sm text-gray-600 mb-4">
                        <span>Coupon</span>
                        <span class="font-semibold text-green-600">
                            {{ $order['coupon'] }}
                        </span>
                    </div>
                @endif

                <div class="border-t border-gray-200 pt-5">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-[#14243A]">Grand Total</span>
                        <span class="text-xl font-bold text-[#F36B38]">
                            ₹{{ number_format($order['total'], 2) }}
                        </span>
                    </div>
                </div>

                {{-- CANCEL ORDER --}}
                @if($canManageOrder)
                    <form action="{{ route('checkout.cancel') }}" method="POST"
                        class="mt-6"
                        onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        @csrf

                        <button type="submit"
                            class="w-full border border-red-300 text-red-600 hover:bg-red-50 font-semibold py-3 rounded-lg transition">
                            <i class="fa-regular fa-circle-xmark mr-2"></i>
                            Cancel Order
                        </button>
                    </form>
                @endif

                {{-- CONTINUE SHOPPING --}}
                <a href="{{ url('/') }}"
                    class="flex items-center justify-center gap-2 w-full bg-[#F36B38] hover:bg-[#df5728] text-white font-semibold py-3 rounded-lg mt-3 transition">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>

                {{-- CONTACT US --}}
                <div class="text-center mt-6 pt-5 border-t border-gray-200">
                    <p class="text-sm font-semibold text-[#14243A]">
                        Need Help?
                    </p>
                    <a href="{{ url('/contact') }}"
                        class="text-sm font-semibold text-[#F36B38] hover:underline mt-1 inline-block">
                        Contact Us
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggleButton = document.getElementById('toggle-shipping-edit');
    const cancelButton = document.getElementById('cancel-shipping-edit');
    const editForm = document.getElementById('shipping-edit-form');

    if (toggleButton && editForm) {
        toggleButton.addEventListener('click', function () {
            editForm.classList.toggle('hidden');
        });
    }

    if (cancelButton && editForm) {
        cancelButton.addEventListener('click', function () {
            editForm.classList.add('hidden');
        });
    }

});
</script>

@endsection
