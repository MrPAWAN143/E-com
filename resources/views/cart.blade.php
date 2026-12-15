@extends('layouts.master')
@section('title', 'add to cart')

@extends('layouts.master')

@section('title', 'Shopping Cart')

@section('content')

<section class="bg-[#F8F9FB] py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Page Heading --}}
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-[#14243A]">
                Shopping Cart
            </h1>
            <p class="text-gray-500 mt-2">
                Review your selected products before checkout.
            </p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-lg p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Cart Products --}}
                <div class="lg:col-span-2 space-y-5">

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Cart Items
                               </h2>

                                <span class="text-sm text-gray-500">
                                    {{ count($cart) }} Products
                                </span>
                            </div>

                            <form action="{{ route('cart.clear') }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to clear your cart?');">
                                @csrf

                                <button type="submit"
                                    class="text-sm text-red-500 hover:text-red-700 font-semibold">
                                    <i class="fa-regular fa-trash-can mr-1"></i>
                                    Clear Cart
                                </button>
                            </form>

                        </div>
                    </div>

                    @foreach($cart as $id => $item)

                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-5">

                            <div class="flex flex-col sm:flex-row gap-5">

                                {{-- Product Image --}}
                                <div class="w-full sm:w-32 h-32 bg-gray-50 rounded-lg flex-shrink-0 overflow-hidden">
                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($item['image'], ['http://', 'https://']) ? $item['image'] : asset($item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        class="w-full h-full object-contain p-2">
                                </div>

                                {{-- Product Details --}}
                                <div class="flex-1">

                                    <div class="flex flex-wrap justify-between gap-3">

                                        <div>
                                            <h3 class="text-base md:text-lg font-semibold text-[#14243A]">
                                                {{ $item['name'] }}
                                            </h3>

                                            <p class="text-sm text-gray-500 mt-1">
                                                Product ID: {{ $item['id'] }}
                                            </p>
                                        </div>

                                        <p class="text-lg font-bold text-[#F36B38]">
                                            ₹{{ number_format($item['price'], 2) }}
                                        </p>

                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-4 mt-6">

                                        {{-- Quantity Controls --}}
                                        <div>
                                            <p class="text-sm text-gray-500 mb-2">Quantity</p>

                                            <form action="{{ route('cart.update', $id) }}"
                                                  method="POST"
                                                  class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-fit">
                                                @csrf

                                                <button type="submit"
                                                        name="action"
                                                        value="decrease"
                                                        class="w-9 h-9 hover:bg-gray-100 text-lg font-semibold">
                                                   −
                                                </button>

                                                <span class="w-10 text-center font-semibold text-[#14243A]">
                                                    {{ $item['quantity'] }}
                                                </span>

                                                <button type="submit"
                                                        name="action"
                                                        value="increase"
                                                        class="w-9 h-9 hover:bg-gray-100 text-lg font-semibold">
                                                    +
                                               </button>
                                            </form>
                                        </div>

                                        {{-- Item Total --}}
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">
                                                Item Total
                                            </p>

                                            <p class="text-lg font-bold text-[#14243A]">
                                                ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                            </p>
                                        </div>
                                        {{-- Remove Product --}}
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf

                                            <button type="submit"
                                                class="text-sm text-red-500 hover:text-red-700 font-medium mt-3">
                                                <i class="fa-regular fa-trash-can mr-1"></i>
                                                Remove
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                        </div>

                    @endforeach

                    {{-- Continue Shopping --}}
                    <div>
                        <a href="{{ route('product') }}"
                           class="inline-flex items-center gap-2 text-[#F36B38] font-semibold hover:underline">
                            <i class="fa-solid fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                    </div>

                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:p-6 sticky top-24">

                        <h2 class="text-xl font-bold text-[#14243A] mb-6">
                            Order Summary
                        </h2>

                        <div class="space-y-4">

    {{-- Subtotal --}}
    <div class="flex justify-between text-gray-600">
        <span>Subtotal</span>
        <span class="font-semibold text-[#14243A]">
            ₹{{ number_format($subtotal, 2) }}
        </span>
    </div>

    {{-- Coupon Discount --}}
    @if($discount > 0)
        <div class="flex justify-between text-green-600">
            <span>Coupon Discount</span>
            <span class="font-semibold">
                -₹{{ number_format($discount, 2) }}
            </span>
        </div>
    @endif

    {{-- Shipping --}}
    <div class="flex justify-between text-gray-600">
        <span>Shipping</span>
        <span class="text-green-600 font-medium">
            Calculated at checkout
        </span>
    </div>

    {{-- Coupon Form --}}
    <div class="border-t border-gray-200 pt-5">
        <h3 class="font-semibold text-[#14243A] mb-3">
            Have a Coupon Code?
        </h3>

        @if(session('coupon_error'))
            <p class="text-sm text-red-500 mb-3">
                {{ session('coupon_error') }}
            </p>
        @endif

        <form action="{{ route('cart.coupon') }}"
              method="POST"
              class="flex gap-2">
            @csrf

            <input type="text"
                   name="coupon_code"
                   placeholder="Enter coupon code"
                   class="min-w-0 flex-1 border border-gray-300 rounded-lg px-3 py-3 text-sm uppercase focus:outline-none focus:border-[#F36B38]"
                   value="{{ $couponCode ?? '' }}">

            <button type="submit"
                    class="bg-[#14243A] text-white px-4 py-3 rounded-lg text-sm font-semibold hover:bg-[#203955] transition">
                Apply
            </button>
        </form>

        @if($couponCode)
            <div class="flex justify-between items-center mt-3 text-sm">
                <span class="text-green-600 font-medium">
                    {{ $couponCode }} applied
                </span>

                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="text-red-500 hover:underline">
                        Remove
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Final Total --}}
    <div class="border-t border-gray-200 pt-4 flex justify-between">
        <span class="font-bold text-[#14243A] text-lg">
            Total
        </span>

        <span class="font-bold text-[#F36B38] text-xl">
            ₹{{ number_format($total, 2) }}
        </span>
    </div>

</div>

                        <div class="mt-7">
                            <p class="text-xs text-gray-500 text-center">
                                Shipping charges and final payment will be calculated at checkout.
                            </p>
                            <a href="{{ route('checkout.index') }}"
   class="block w-full text-center bg-[#F36B38] hover:bg-[#df5728] text-white font-semibold py-3 rounded-lg transition">
    Proceed to Checkout
    <i class="fa-solid fa-arrow-right ml-2"></i>
</a>
                        </div>

                    </div>

                </div>

            </div>

        @else

            {{-- Empty Cart --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 py-16 px-5 text-center">

                <div class="w-20 h-20 rounded-full bg-orange-50 flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-cart-shopping text-3xl text-[#F36B38]"></i>
                </div>

                <h2 class="text-2xl font-bold text-[#14243A]">
                    Your Cart is Empty
                </h2>

                <p class="text-gray-500 mt-3 max-w-md mx-auto">
                    You haven't added any products to your cart yet.
                    Explore our collection and find something you love.
                </p>

                <a href="{{ route('product') }}"
                   class="inline-flex items-center gap-2 mt-7 bg-[#F36B38] hover:bg-[#e55b2b] text-white font-semibold px-7 py-3 rounded-lg transition">
                    Start Shopping
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        @endif

    </div>
</section>

@endsection


@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
@endsection