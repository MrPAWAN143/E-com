
@props(['product'])


<div class="product-listing-card bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-lg transition duration-300 group h-full"
    data-category="{{ $product['category'] }}"
    data-gender="{{ $product['gender'] }}"
    data-sizes="{{ implode(',', $product['sizes']) }}"
    data-brand="{{ $product['brand'] }}"
    data-price="{{ $product['price'] }}"
    data-discount="{{ $product['discount'] }}"
    data-stock="{{ $product['stock'] }}"
    data-popularity="{{ $product['popularity'] }}"
    data-latest="{{ $product['latest'] }}">


    {{-- Product Image --}}
    <div class="relative bg-[#F8F9FB] h-40 sm:h-48 lg:h-52 p-3 overflow-hidden">

        @if(!empty($product['badge']))
            <span class="absolute top-2 left-2 z-10 bg-[#F36B38] text-white text-[9px] font-bold px-2 py-1 rounded">
                {{ $product['badge'] }}
            </span>
        @endif

        <a href="{{ route('product-detail', ['id' => $product['id']]) }}"
            class="block w-full h-full">

            <img src="{{ asset($product['image']) }}"
                alt="{{ $product['name'] }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

        </a>

        {{-- Wishlist --}}
        <button type="button"
            aria-label="Add to wishlist"
            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-[#14243A] hover:text-red-500 transition">
            <i class="fa-regular fa-heart"></i>
        </button>

    </div>

    {{-- Product Information --}}
    <div class="p-3">

        <a href="{{ route('product-detail', ['id' => $product['id']]) }}"
            class="block">

            <h3 class="text-xs sm:text-sm font-bold text-[#14243A] leading-5 line-clamp-1">
                {{ $product['name'] }}
            </h3>

            <p class="text-[10px] sm:text-xs text-gray-500 mt-0.5 line-clamp-1">
                {{ $product['description'] }}
            </p>

        </a>

        {{-- Rating --}}
        <div class="flex items-center gap-1 mt-2 text-[10px] sm:text-xs">
            <i class="fa-solid fa-star text-[#F5A623]"></i>

            <span class="font-bold text-[#14243A]">
                {{ $product['rating'] }}
            </span>

            <span class="text-gray-400">
                ({{ number_format($product['reviews']) }})
            </span>
        </div>

        {{-- Price --}}
        <div class="flex flex-wrap items-center gap-1.5 mt-2">

            <span class="text-sm sm:text-base font-extrabold text-[#14243A]">
                MUR {{ number_format($product['price']) }}
            </span>

            <span class="text-[9px] sm:text-[10px] text-gray-400 line-through">
                MUR {{ number_format($product['old_price']) }}
            </span>

            <span class="text-[9px] font-bold text-white bg-green-600 px-1.5 py-0.5 rounded">
                {{ $product['discount'] }}% OFF
            </span>

        </div>

        {{-- Add to Cart --}}
        <button type="button"
            class="w-full mt-3 bg-[#F36B38] hover:bg-[#df5728] text-white text-[10px] sm:text-xs font-bold py-2 rounded-lg transition">

            <i class="fa-solid fa-cart-shopping mr-1"></i>
            Add to Cart

        </button>

    </div>

</div>
