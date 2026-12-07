@extends('layouts.master')
@section('title', 'Product Details | Your Store')
@section('css')

@section('content')

@php
    // Demo product data - replace with database data later.
    $product = [
        'name' => 'Premium Front Brake Disc Rotor',
        'brand' => 'AutoDrive',
        'sku' => 'ADR-BR-2045',
        'category' => 'Brake System',
        'price' => 2499,
        'old_price' => 3299,
        'rating' => 4.8,
        'reviews' => 124,
        'stock' => 'In Stock',
        'description' => 'Premium-quality front brake disc rotor designed for reliable braking performance, durability and smooth operation. Manufactured using high-grade materials for excellent heat resistance and long-lasting performance.',
    ];

    $images = [
        'assets/images/products/brake-disc-main.webp',
        'assets/images/products/brake-disc-2.webp',
        'assets/images/products/brake-disc-3.webp',
        'assets/images/products/brake-disc-4.webp',
    ];

    $relatedProducts = [
        [
            'name' => 'Premium Brake Pad Set',
            'image' => 'assets/images/products/brake-pad.webp',
            'price' => 1299,
            'old_price' => 1699,
        ],
        [
            'name' => 'Automotive Oil Filter',
            'image' => 'assets/images/products/oil-filter.webp',
            'price' => 499,
            'old_price' => 699,
        ],
        [
            'name' => 'Heavy Duty Clutch Plate',
            'image' => 'assets/images/products/clutch-plate.webp',
            'price' => 1899,
            'old_price' => 2299,
        ],
        [
            'name' => 'Premium Air Filter',
            'image' => 'assets/images/products/air-filter.webp',
            'price' => 699,
            'old_price' => 899,
        ],
    ];
@endphp

<div class="bg-[#F8F9FB] min-h-screen">

    {{-- Breadcrumb --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-gray-500">
            <a href="{{ url('/') }}" class="hover:text-[#F36B38]">Home</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <a href="#" class="hover:text-[#F36B38]">Automotive</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <a href="#" class="hover:text-[#F36B38]">Brake System</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-[#14243A] font-semibold">{{ $product['name'] }}</span>
        </nav>
    </div>

    {{-- Product Overview --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

            {{-- Product Gallery --}}
            <div>
    <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-6 relative">

        <span class="absolute top-5 left-5 z-20 bg-[#F36B38] text-white text-xs font-bold px-3 py-1.5 rounded-full">
            24% OFF
        </span>

        <button type="button"
            class="absolute top-5 right-5 z-20 w-10 h-10 rounded-full bg-white shadow-md text-gray-500 hover:text-red-500 transition">
            <i class="fa-regular fa-heart"></i>
        </button>

        {{-- Main Product Slider --}}
        <div class="product-main-slider">
            @foreach($images as $index => $image)
                <div class="product-main-slide">
                    <div class="product-zoom-container">
                        <img src="{{ asset($image) }}"
                            alt="{{ $product['name'] }} - Image {{ $index + 1 }}"
                            class="product-zoom-image">
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Thumbnail Slider --}}
    <div class="product-thumbnail-slider mt-4">
        @foreach($images as $index => $image)
            <div class="px-1.5">
                <button type="button"
                    class="product-thumbnail bg-white border-2 border-gray-100 rounded-xl p-2 h-24 w-full hover:border-[#F36B38] transition">

                    <img src="{{ asset($image) }}"
                        alt="Product thumbnail {{ $index + 1 }}"
                        class="w-full h-full object-contain">
                </button>
            </div>
        @endforeach
    </div>
</div>

            {{-- Product Information --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 sm:p-7 lg:p-8">

                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F36B38]">
                        {{ $product['brand'] }}
                    </span>

                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1.5 rounded-full">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        {{ $product['stock'] }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#14243A] leading-tight">
                    {{ $product['name'] }}
                </h1>

                {{-- Rating --}}
                <div class="flex flex-wrap items-center gap-3 mt-4">
                    <div class="flex items-center gap-1 text-[#F5A623] text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($product['rating']) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                        @endfor
                    </div>

                    <span class="text-sm font-semibold text-[#14243A]">
                        {{ $product['rating'] }}
                    </span>

                    <span class="text-sm text-gray-400">
                        ({{ $product['reviews'] }} Reviews)
                    </span>
                </div>

                <div class="border-t border-gray-100 my-6"></div>

                {{-- Price --}}
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#14243A]">
                        ₹{{ number_format($product['price']) }}
                    </span>

                    <span class="text-lg text-gray-400 line-through">
                        ₹{{ number_format($product['old_price']) }}
                    </span>

                    <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1.5 rounded-full">
                        Save ₹{{ number_format($product['old_price'] - $product['price']) }}
                    </span>
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Inclusive of applicable taxes
                </p>

                {{-- Description --}}
                <p class="text-sm text-gray-600 leading-7 mt-6">
                    {{ $product['description'] }}
                </p>

                {{-- Product Details --}}
                <div class="bg-[#F8F9FB] rounded-xl p-4 mt-6 space-y-3">
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-500">Brand</span>
                        <span class="font-semibold text-[#14243A]">{{ $product['brand'] }}</span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-500">SKU</span>
                        <span class="font-semibold text-[#14243A]">{{ $product['sku'] }}</span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-500">Category</span>
                        <span class="font-semibold text-[#14243A]">{{ $product['category'] }}</span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-500">Availability</span>
                        <span class="font-semibold text-green-600">{{ $product['stock'] }}</span>
                    </div>
                </div>

                {{-- Quantity and Cart --}}
                <div class="mt-7">
                    <label class="block text-sm font-bold text-[#14243A] mb-3">
                        Quantity
                    </label>

                    <div class="flex flex-wrap gap-3">
                        <div class="flex items-center border border-gray-200 rounded-lg h-12">
                            <button type="button" id="quantity-minus"
                                class="w-10 h-full text-gray-600 hover:text-[#F36B38]">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>

                            <input type="number" id="product-quantity"
                                value="1" min="1"
                                class="w-12 text-center border-0 focus:ring-0 text-sm font-bold text-[#14243A]">

                            <button type="button" id="quantity-plus"
                                class="w-10 h-full text-gray-600 hover:text-[#F36B38]">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>

                        <button type="button"
                            class="flex-1 min-w-[150px] h-12 rounded-lg bg-[#F36B38] hover:bg-[#df5728] text-white font-bold text-sm transition shadow-md shadow-orange-100">
                            <i class="fa-solid fa-cart-shopping mr-2"></i>
                            Add to Cart
                        </button>
                    </div>

                    <button type="button"
                        class="w-full h-12 mt-3 rounded-lg bg-[#14243A] hover:bg-[#203954] text-white font-bold text-sm transition">
                        Buy Now
                        <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>
                </div>

                {{-- Delivery Information --}}
                <div class="border-t border-gray-100 mt-7 pt-6 space-y-4">

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-truck-fast text-[#F36B38] text-lg mt-1"></i>
                        <div>
                            <h4 class="text-sm font-bold text-[#14243A]">Fast & Secure Delivery</h4>
                            <p class="text-xs text-gray-500 mt-1">Delivery availability and charges are calculated at checkout.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-shield-halved text-[#F36B38] text-lg mt-1"></i>
                        <div>
                            <h4 class="text-sm font-bold text-[#14243A]">Quality Assured</h4>
                            <p class="text-xs text-gray-500 mt-1">Product quality checked before dispatch.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-headset text-[#F36B38] text-lg mt-1"></i>
                        <div>
                            <h4 class="text-sm font-bold text-[#14243A]">Customer Support</h4>
                            <p class="text-xs text-gray-500 mt-1">Get assistance with product and order enquiries.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- Product Information Tabs --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

            <div class="flex flex-wrap border-b border-gray-100">
                <button type="button" class="product-tab px-5 sm:px-8 py-4 text-sm font-bold border-b-2 border-[#F36B38] text-[#F36B38]"
                    data-tab="description">
                    Description
                </button>

                <button type="button" class="product-tab px-5 sm:px-8 py-4 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-[#F36B38]"
                    data-tab="specifications">
                    Specifications
                </button>

                <button type="button" class="product-tab px-5 sm:px-8 py-4 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-[#F36B38]"
                    data-tab="reviews">
                    Reviews ({{ $product['reviews'] }})
                </button>
            </div>

            <div class="p-5 sm:p-8">

                {{-- Description Tab --}}
                <div class="product-tab-content" id="description">
                    <h3 class="text-lg font-bold text-[#14243A] mb-3">
                        Product Description
                    </h3>

                    <p class="text-sm text-gray-600 leading-8">
                        {{ $product['description'] }}
                        This component is designed for dependable everyday use. Please check vehicle compatibility and product specifications before placing your order.
                    </p>
                </div>

                {{-- Specifications Tab --}}
                <div class="product-tab-content hidden" id="specifications">
                    <h3 class="text-lg font-bold text-[#14243A] mb-4">
                        Technical Specifications
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <tbody>
                                @foreach([
                                    'Brand' => $product['brand'],
                                    'Product Name' => $product['name'],
                                    'SKU / Part Number' => $product['sku'],
                                    'Category' => $product['category'],
                                    'Material' => 'High-grade metal alloy',
                                    'Product Condition' => 'New',
                                    'Warranty' => 'As per manufacturer policy',
                                ] as $label => $value)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-3 text-gray-500 w-1/2">{{ $label }}</td>
                                        <td class="py-3 px-3 font-semibold text-[#14243A]">{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Reviews Tab --}}
                <div class="product-tab-content hidden" id="reviews">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5 mb-7">
                        <div>
                            <div class="text-4xl font-extrabold text-[#14243A]">
                                {{ $product['rating'] }}/5
                            </div>

                            <div class="flex gap-1 text-[#F5A623] my-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>

                            <p class="text-xs text-gray-500">
                                Based on {{ $product['reviews'] }} reviews
                            </p>
                        </div>

                        <div class="sm:ml-auto">
                            <button type="button"
                                class="px-5 py-3 rounded-lg bg-[#14243A] text-white text-sm font-bold hover:bg-[#203954] transition">
                                Write a Review
                            </button>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <p class="text-sm text-gray-500">
                            Customer reviews will appear here once they are connected to your review system.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Related Products --}}
   <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">

    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#F36B38]">
                You May Also Like
            </span>

            <h2 class="text-2xl font-bold text-[#14243A] mt-2">
                Related Products
            </h2>
        </div>

        <div class="flex gap-2">
            <button type="button" id="related-prev"
                class="w-9 h-9 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button type="button" id="related-next"
                class="w-9 h-9 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <div id="related-products-slider" class="related-products-slider">

        @foreach($relatedProducts as $related)
            <div class="px-2 h-full">

                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 group h-full">

                    <div class="relative bg-[#F8F9FB] h-40 sm:h-52 p-4 overflow-hidden">

                        <img src="{{ asset($related['image']) }}"
                            alt="{{ $related['name'] }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition duration-500">

                        <button type="button"
                            class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full shadow-sm text-gray-400 hover:text-red-500">
                            <i class="fa-regular fa-heart"></i>
                        </button>

                    </div>

                    <div class="p-4">

                        <h3 class="text-sm font-bold text-[#14243A] leading-5 min-h-10">
                            {{ $related['name'] }}
                        </h3>

                        <div class="flex flex-wrap items-center gap-2 mt-3">
                            <span class="text-base font-extrabold text-[#14243A]">
                                ₹{{ number_format($related['price']) }}
                            </span>

                            <span class="text-xs text-gray-400 line-through">
                                ₹{{ number_format($related['old_price']) }}
                            </span>
                        </div>

                        <button type="button"
                            class="w-full mt-4 py-2.5 rounded-lg border border-[#14243A] text-[#14243A] text-xs font-bold hover:bg-[#14243A] hover:text-white transition">
                            <i class="fa-solid fa-cart-plus mr-1"></i>
                            Add to Cart
                        </button>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
</section>

</div>

@endsection

@section('javascript')
<script>
    $(document).ready(function () {

        // 1. Main Product Gallery Slider
        $('.product-main-slider').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            dots: false,
            infinite: false,
            fade: true,
            speed: 400,
            asNavFor: '.product-thumbnail-slider'
        });

        // 2. Thumbnail Navigation Slider
        $('.product-thumbnail-slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            asNavFor: '.product-main-slider',
            focusOnSelect: true,
            arrows: false,
            dots: false,
            infinite: true,
            responsive: [
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 4
                    }
                }
            ]
        });

        // 3. Related Products Slider
        const relatedSlider = $('#related-products-slider');

        if (relatedSlider.length && !relatedSlider.hasClass('slick-initialized')) {
            relatedSlider.slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                infinite: true,
                speed: 500,
                arrows: true,
                dots: false,
                autoplay: false,
                prevArrow: $('#related-prev'),
                nextArrow: $('#related-next'),
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 2
                        }
                    }
                ]
            });
        }

        // 4. Product Image Hover Zoom
        function enableProductZoom() {

            $('.product-zoom-container').off('.productZoom');

            $('.product-zoom-container').on('mouseenter.productZoom', function () {
                $(this).find('.product-zoom-image').addClass('zoom-active');
            });

            $('.product-zoom-container').on('mousemove.productZoom', function (event) {
                const container = $(this);
                const image = container.find('.product-zoom-image')[0];

                const offset = container.offset();
                const x = ((event.pageX - offset.left) / container.outerWidth()) * 100;
                const y = ((event.pageY - offset.top) / container.outerHeight()) * 100;

                image.style.transformOrigin = `${x}% ${y}%`;
            });

            $('.product-zoom-container').on('mouseleave.productZoom', function () {
                const image = $(this).find('.product-zoom-image');

                image.removeClass('zoom-active');
                image.css('transform-origin', 'center center');
            });
        }

        enableProductZoom();

        $('.product-main-slider').on('afterChange', function () {
            enableProductZoom();
        });

        // 5. Quantity Selector
        $('#quantity-plus').on('click', function () {
            let quantity = parseInt($('#product-quantity').val()) || 1;
            $('#product-quantity').val(quantity + 1);
        });

        $('#quantity-minus').on('click', function () {
            let quantity = parseInt($('#product-quantity').val()) || 1;

            if (quantity > 1) {
                $('#product-quantity').val(quantity - 1);
            }
        });

        $('#product-quantity').on('change', function () {
            let quantity = parseInt($(this).val()) || 1;
            $(this).val(Math.max(1, quantity));
        });

        // 6. Product Information Tabs
        $('.product-tab').on('click', function () {
            const tab = $(this).data('tab');

            $('.product-tab')
                .removeClass('border-[#F36B38] text-[#F36B38]')
                .addClass('border-transparent text-gray-500');

            $(this)
                .removeClass('border-transparent text-gray-500')
                .addClass('border-[#F36B38] text-[#F36B38]');

            $('.product-tab-content').addClass('hidden');
            $('#' + tab).removeClass('hidden');
        });

    });
</script>
@endsection
