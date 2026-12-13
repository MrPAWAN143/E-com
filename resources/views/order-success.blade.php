@extends('layouts.master')

@section('title', 'Order Confirmed | ZIL Connexion')

@section('content')

<section class="bg-[#F8F9FB] min-h-[65vh] flex items-center justify-center py-12 px-4">
    <div class="bg-white max-w-2xl w-full rounded-2xl border border-gray-200 shadow-sm p-6 md:p-10 text-center">

        <div class="w-20 h-20 rounded-full bg-green-50 text-green-600 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-check text-3xl"></i>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold text-[#14243A]">
            Thank You for Your Order!
        </h1>

        <p class="text-gray-500 text-sm mt-3">
            Your order has been placed successfully.
        </p>

        <div class="bg-gray-50 rounded-xl p-5 mt-7 text-left space-y-3">
            <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Order Number</span>
                <span class="font-bold text-[#14243A]">{{ $order['order_number'] }}</span>
            </div>

            <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Order Status</span>
                <span class="font-semibold text-orange-500">{{ $order['status'] }}</span>
            </div>

            <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Payment Method</span>
                <span class="font-semibold text-[#14243A]">
                    {{ $order['customer']['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Bank Transfer' }}
                </span>
            </div>

            <div class="border-t border-gray-200 pt-3 flex justify-between gap-3">
                <span class="font-semibold text-[#14243A]">Order Total</span>
                <span class="font-bold text-[#F36B38]">
                    ₹{{ number_format($order['total'], 2) }}
                </span>
            </div>
        </div>

        <p class="text-sm text-gray-500 mt-6">
            We've received your order details. Keep your order number for future reference.
        </p>

        <a href="{{ url('/') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#F36B38] hover:bg-[#df5728] text-white font-semibold px-7 py-3 rounded-lg mt-7 transition">
            Continue Shopping
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>
</section>

@endsection