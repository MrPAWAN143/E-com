
@extends('layouts.master')

@section('title', 'Checkout | ZIL Connexion')

@section('content')

<section class="bg-[#F8F9FB] py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Page Heading --}}
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-[#14243A]">
                Checkout
            </h1>
            <p class="text-gray-500 text-sm mt-2">
                Complete your details below to place your order.
            </p>
        </div>

        {{-- Checkout Steps --}}
        <div class="flex items-center gap-3 mb-8 text-sm">
            <a href="{{ route('cart.index') }}" class="text-[#F36B38] font-semibold">
                Cart
            </a>
            <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-[#14243A] font-semibold">Checkout</span>
            <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-gray-400">Order Confirmation</span>
        </div>

        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">

                {{-- LEFT: CUSTOMER DETAILS --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Contact Information --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-9 h-9 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-regular fa-user"></i>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Contact Information
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Enter your contact details.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name *
                                </label>
                                <input type="text" name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter your full name"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email Address *
                                </label>
                                <input type="email" name="email"
                                    value="{{ old('email') }}"
                                    placeholder="example@email.com"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Phone Number *
                                </label>
                                <input type="tel" name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter phone number"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Delivery Address --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">

                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-9 h-9 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Delivery Address
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Where should we deliver your order?
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Street Address *
                                </label>
                                <textarea name="address" rows="3"
                                    placeholder="House number, street name, area..."
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        City *
                                    </label>
                                    <input type="text" name="city"
                                        value="{{ old('city') }}"
                                        placeholder="Enter city"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">
                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Postal Code *
                                    </label>
                                    <input type="text" name="postal_code"
                                        value="{{ old('postal_code') }}"
                                        placeholder="Enter postal code"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">
                                    @error('postal_code')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Shipping Method --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">

                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-9 h-9 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-solid fa-truck"></i>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Shipping Method
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Choose your preferred delivery method.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3">
                        
                            <label class="flex items-center gap-3 border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-[#F36B38]">
                                <input type="radio" name="shipping_method"
                                    value="standard"
                                    {{ old('shipping_method', 'standard') === 'standard' ? 'checked' : '' }}
                                    class="accent-[#F36B38]">

                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-[#14243A]">
                                        Standard Shipping
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Regular delivery service.
                                    </span>
                                </span>
                            </label>

                            <label class="flex items-center gap-3 border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-[#F36B38]">
                                <input type="radio" name="shipping_method"
                                    value="express"
                                    {{ old('shipping_method') === 'express' ? 'checked' : '' }}
                                    class="accent-[#F36B38]">

                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-[#14243A]">
                                        Express Shipping
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Priority delivery service.
                                    </span>
                                </span>
                            </label>

                        </div>

                        @error('shipping_method')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Billing Address --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">
                    
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-9 h-9 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-solid fa-file-invoice"></i>
                            </span>

                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Billing Address
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Enter your billing information.
                                </p>
                            </div>
                        </div>

                        <input type="hidden" name="billing_same_as_shipping" value="0">

                        <label class="flex items-center gap-3 mb-5 cursor-pointer">
                            <input
                                type="checkbox"
                                name="billing_same_as_shipping"
                                id="billing-same-as-shipping"
                                value="1"
                                {{ old('billing_same_as_shipping', '1') == '1' ? 'checked' : '' }}
                                class="w-4 h-4 accent-[#F36B38]">

                            <span class="text-sm font-semibold text-[#14243A]">
                                Billing address same as shipping address
                            </span>
                        </label>

                        <div id="different-billing-address"
                            class="space-y-5"
                            style="{{ old('billing_same_as_shipping', '1') == '1' ? 'display:none;' : '' }}">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Billing Street Address *
                                </label>

                                <textarea name="billing_street" rows="3"
                                    placeholder="Enter billing street address"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">{{ old('billing_street') }}</textarea>

                                @error('billing_street')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Billing City *
                                    </label>

                                    <input type="text" name="billing_city"
                                        value="{{ old('billing_city') }}"
                                        placeholder="Enter city"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">

                                    @error('billing_city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Billing Postal Code *
                                    </label>

                                    <input type="text" name="billing_postal_code"
                                        value="{{ old('billing_postal_code') }}"
                                        placeholder="Enter postal code"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">

                                    @error('billing_postal_code')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Payment Method --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">

                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-9 h-9 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center">
                                <i class="fa-regular fa-credit-card"></i>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-[#14243A]">
                                    Payment Method
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Choose how you would like to pay.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3">

                            <label class="flex items-start gap-3 border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-[#F36B38] transition">
                                <input type="radio" name="payment_method"
                                    value="cod"
                                    {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                    class="mt-1 accent-[#F36B38]">
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-[#14243A]">
                                        Cash on Delivery
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Pay when your order is delivered.
                                    </span>
                                </span>
                                <i class="fa-solid fa-money-bill-wave text-gray-400 mt-1"></i>
                            </label>

                            <label class="flex items-start gap-3 border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-[#F36B38] transition">
                                <input type="radio" name="payment_method"
                                    value="bank_transfer"
                                    {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}
                                    class="mt-1 accent-[#F36B38]">
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-[#14243A]">
                                        Bank Transfer
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Transfer payment using the bank details provided after order placement.
                                    </span>
                                </span>
                                <i class="fa-solid fa-building-columns text-gray-400 mt-1"></i>
                            </label>

                        </div>

                        @error('payment_method')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Order Notes --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-7">
                        <h2 class="text-lg font-bold text-[#14243A] mb-4">
                            Additional Notes
                            <span class="text-gray-400 font-normal text-sm">(Optional)</span>
                        </h2>

                        <textarea name="order_notes" rows="3"
                            placeholder="Any special instructions for your order?"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm outline-none focus:border-[#F36B38]">{{ old('order_notes') }}</textarea>
                        @error('order_notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- RIGHT: ORDER SUMMARY --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-gray-200 p-5 md:p-6 lg:sticky lg:top-28">

                        <h2 class="text-lg font-bold text-[#14243A] mb-5">
                            Your Order
                        </h2>

                        <div class="space-y-4 max-h-80 overflow-y-auto pr-1">

                            @foreach($cart as $id => $item)
                                <div class="flex gap-3">
                                    <div class="w-16 h-16 bg-gray-50 rounded-lg overflow-hidden shrink-0">
                                        <img
                                            src="{{ \Illuminate\Support\Str::startsWith($item['image'], ['http://', 'https://']) ? $item['image'] : asset($item['image']) }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-full h-full object-contain">
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-semibold text-[#14243A] line-clamp-2">
                                            {{ $item['name'] }}
                                        </h3>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Qty: {{ $item['quantity'] }}
                                        </p>
                                    </div>

                                    <p class="text-sm font-semibold text-[#14243A] whitespace-nowrap">
                                        ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </p>
                                </div>
                            @endforeach

                        </div>

                        <div class="border-t border-gray-200 my-5"></div>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>₹{{ number_format($subtotal, 2) }}</span>
                            </div>

                            @if($discount > 0)
                                <div class="flex justify-between text-green-600">
                                    <span>Discount ({{ $couponCode }})</span>
                                    <span>- ₹{{ number_format($discount, 2) }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span class="text-green-600">Calculated at checkout</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 my-5"></div>

                        <div class="flex justify-between items-center mb-6">
                            <span class="font-bold text-[#14243A]">Total</span>
                            <span class="text-xl font-bold text-[#F36B38]">
                                ₹{{ number_format($total, 2) }}
                            </span>
                        </div>

                        <button type="submit"
                            class="w-full bg-[#F36B38] hover:bg-[#df5728] text-white font-semibold py-3.5 rounded-lg transition flex items-center justify-center gap-2">
                            Place Order
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                        <a href="{{ route('cart.index') }}"
                            class="block text-center text-sm text-gray-500 hover:text-[#F36B38] mt-4">
                            <i class="fa-solid fa-arrow-left mr-1"></i>
                            Return to Cart
                        </a>

                        <div class="flex items-center justify-center gap-2 text-xs text-gray-400 mt-6">
                            <i class="fa-solid fa-lock"></i>
                            Secure checkout
                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>
</section>

@endsection

@section('javascript')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const billingCheckbox = document.getElementById('billing-same-as-shipping');
    const billingFields = document.getElementById('different-billing-address');

    if (!billingCheckbox || !billingFields) return;

    const billingInputs = billingFields.querySelectorAll('input, textarea');

    function toggleBillingAddress() {
        const sameAsShipping = billingCheckbox.checked;

        billingFields.style.display = sameAsShipping ? 'none' : 'block';

        billingInputs.forEach(input => {
            input.disabled = sameAsShipping;
            input.required = !sameAsShipping;
        });
    }

    billingCheckbox.addEventListener('change', toggleBillingAddress);

    toggleBillingAddress();
});
</script>

@endsection
