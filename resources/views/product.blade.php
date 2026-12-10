@extends('layouts.master')
@section('css')
 
@endsection

@section('title', 'Fashion & Clothing | ZIL Connexion')

@section('content')

@php
    $categoryName = 'Fashion & Clothing';

    $categories = [
        [
            'name' => 'Women',
            'subtitle' => 'Fashion',
            'image' => 'assets/images/categories/women.webp',
            'url' => '#',
        ],
        [
            'name' => 'Men',
            'subtitle' => 'Fashion',
            'image' => 'assets/images/categories/men.webp',
            'url' => '#',
        ],
        [
            'name' => 'Kids',
            'subtitle' => 'Fashion',
            'image' => 'assets/images/categories/kids.webp',
            'url' => '#',
        ],
        [
            'name' => 'Winter',
            'subtitle' => 'Wear',
            'image' => 'assets/images/categories/winter.webp',
            'url' => '#',
        ],
        [
            'name' => 'Ethnic',
            'subtitle' => 'Wear',
            'image' => 'assets/images/categories/ethnic.webp',
            'url' => '#',
        ],
    ];

    $products = [
        [
            'id' => 1,
            'name' => "Men's Polo T-Shirt",
            'description' => 'Cotton Pique, Regular Fit',
            'image' => 'assets/images/products/polo-tshirt.webp',
            'price' => 650,
            'old_price' => 850,
            'discount' => 23,
            'rating' => 4.6,
            'reviews' => 1246,
            'badge' => 'Bestseller',
        ],
        [
            'id' => 2,
            'name' => 'Graphic T-Shirt',
            'description' => 'Pure Cotton, Print',
            'image' => 'assets/images/products/graphic-tshirt.webp',
            'price' => 550,
            'old_price' => 699,
            'discount' => 21,
            'rating' => 4.5,
            'reviews' => 862,
            'badge' => '',
        ],
        [
            'id' => 3,
            'name' => 'Round Neck T-Shirt',
            'description' => 'Premium Cotton',
            'image' => 'assets/images/products/round-neck-tshirt.webp',
            'price' => 480,
            'old_price' => 599,
            'discount' => 20,
            'rating' => 4.4,
            'reviews' => 640,
            'badge' => '',
        ],
        [
            'id' => 4,
            'name' => 'Striped T-Shirt',
            'description' => 'Casual Wear',
            'image' => 'assets/images/products/striped-tshirt.webp',
            'price' => 620,
            'old_price' => 799,
            'discount' => 22,
            'rating' => 4.5,
            'reviews' => 396,
            'badge' => 'Popular',
        ],
        [

            'id' => 5,
            'name' => 'Sports T-Shirt',
            'description' => 'Dry Fit, Breathable',
            'image' => 'assets/images/products/sports-tshirt.webp',
            'price' => 690,
            'old_price' => 899,
            'discount' => 23,
            'rating' => 4.6,
            'reviews' => 1102,
            'badge' => '',
        ],
        [
            'id' => 6,
            'name' => 'Full Sleeve T-Shirt',
            'description' => 'Cotton Blend',
            'image' => 'assets/images/products/full-sleeve-tshirt.webp',
            'price' => 720,
            'old_price' => 1099,
            'discount' => 34,
            'rating' => 4.5,
            'reviews' => 458,
            'badge' => '',
        ],
        [

            'id' => 7,
            'name' => 'Classic Casual Shirt',
            'description' => 'Regular Fit, Soft Cotton',
            'image' => 'assets/images/products/casual-shirt.webp',
            'price' => 899,
            'old_price' => 1199,
            'discount' => 25,
            'rating' => 4.3,
            'reviews' => 318,
            'badge' => '',
        ],
        [
            'id' => 8,
            'name' => 'Printed Casual Shirt',
            'description' => 'Comfort Fit',
            'image' => 'assets/images/products/printed-shirt.webp',
            'price' => 799,
            'old_price' => 999,
            'discount' => 20,
            'rating' => 4.4,
            'reviews' => 276,
            'badge' => '',
        ],
    ];

    $productAttributes = [
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'brand' => 'Puma',
            'stock' => 'in-stock',
            'popularity' => 95,
            'latest' => 8,
        ],
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['M', 'L', 'XL'],
            'brand' => 'Levi\'s',
            'stock' => 'in-stock',
            'popularity' => 88,
            'latest' => 7,
        ],
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['S', 'M', 'L'],
            'brand' => 'U.S. Polo',
            'stock' => 'in-stock',
            'popularity' => 76,
            'latest' => 6,
        ],
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['M', 'L', 'XL', 'XXL'],
            'brand' => 'Allen Solly',
            'stock' => 'out-of-stock',
            'popularity' => 82,
            'latest' => 5,
        ],
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['S', 'M', 'L', 'XL'],
            'brand' => 'Puma',
            'stock' => 'in-stock',
            'popularity' => 91,
            'latest' => 4,
        ],
        [
            'category' => 'T-Shirts',
            'gender' => 'Men',
            'sizes' => ['M', 'L', 'XL', 'XXL'],
            'brand' => 'Levi\'s',
            'stock' => 'in-stock',
            'popularity' => 72,
            'latest' => 3,
        ],
        [
            'category' => 'Shirts',
            'gender' => 'Men',
            'sizes' => ['M', 'L', 'XL'],
            'brand' => 'U.S. Polo',
            'stock' => 'in-stock',
            'popularity' => 68,
            'latest' => 2,
        ],
        [
            'category' => 'Shirts',
            'gender' => 'Men',
            'sizes' => ['S', 'M', 'L', 'XL'],
            'brand' => 'Allen Solly',
            'stock' => 'out-of-stock',
            'popularity' => 61,
            'latest' => 1,
        ],
    ];

    foreach ($products as $index => &$product) {
        $product = array_merge(
            $product,
            $productAttributes[$index] ?? []
        );
    }
    unset($product);

@endphp

<div class="bg-[#F8F9FB] min-h-screen">

    {{-- ==========================================
        SECTION 1: BREADCRUMB
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center flex-wrap gap-2 py-4 text-xs sm:text-sm">

            <a href="{{ url('/') }}"
                class="text-gray-500 hover:text-[#F36B38] transition">
                Home
            </a>

            <i class="fa-solid fa-chevron-right text-[9px] text-gray-400"></i>

            <span class="font-semibold text-[#14243A]">
                {{ $categoryName }}
            </span>

        </div>
    </section>


    {{-- ==========================================
        SECTION 2: CATEGORY PROMOTIONAL BANNER
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="category-listing-banner relative overflow-hidden rounded-2xl min-h-[175px] sm:min-h-[210px] lg:min-h-[250px] flex items-center">

            {{-- Banner Background --}}
            <div class="absolute inset-0">
                <img src="{{ asset('assets/images/banners/fashion-category-banner.webp') }}"
                    alt="Fashion and Clothing Collection"
                    class="w-full h-full object-cover object-center">

                <div class="absolute inset-0 bg-gradient-to-r from-pink-100 via-pink-100/90 to-transparent"></div>
            </div>

            {{-- Banner Content --}}
            <div class="relative z-10 p-5 sm:p-8 lg:p-12 max-w-xl">

                <span class="text-[#F36B38] text-[10px] sm:text-xs font-bold uppercase tracking-widest">
                    Explore Our Collection
                </span>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#14243A] mt-2">
                    Fashion & Clothing
                </h1>

                <p class="text-xs sm:text-sm lg:text-base text-gray-700 mt-3 max-w-sm leading-relaxed">
                    Trendy styles for Men, Women & Kids from top Indian brands.
                </p>

                <a href="#product-listing"
                    class="inline-flex items-center gap-2 mt-5 bg-[#F36B38] hover:bg-[#df5728] text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-lg transition">
                    Explore Collection
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>
        </div>

    </section>


    
{{-- ==========================================
    SECTION 3: CATEGORY SHORTCUT SLIDER
=========================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-7">

    <div class="relative">

        {{-- Slider Navigation --}}
        <div class="flex justify-end gap-2 mb-3">

            <button type="button" id="category-prev"
                class="w-9 h-9 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button type="button" id="category-next"
                class="w-9 h-9 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

        </div>

        {{-- Category Slider --}}
        <div id="category-shortcuts-slider" class="category-shortcuts-slider">

            @foreach($categories as $category)

                <div class="px-1.5">

                    <a href="{{ $category['url'] }}"
                        class="category-shortcut-card block bg-white border border-gray-200 rounded-xl p-3 text-center shadow-sm hover:shadow-md hover:border-[#F36B38] transition group">

                        <div class="h-[65px] sm:h-[80px] flex items-center justify-center mb-2">

                            <img src="{{ asset($category['image']) }}"
                                alt="{{ $category['name'] }}"
                                class="h-full w-full object-cover group-hover:scale-105 transition duration-300">

                        </div>

                        <h3 class="text-xs sm:text-sm font-bold text-[#14243A]">
                            {{ $category['name'] }}
                        </h3>

                        <p class="text-[10px] sm:text-xs text-gray-500 mt-0.5">
                            {{ $category['subtitle'] }}
                        </p>

                    </a>

                </div>

            @endforeach

        </div>

    </div>

</section>


    
{{-- ==========================================
    SECTION 4: FILTERS AND PRODUCT LISTING
=========================================== --}}
<section id="product-listing"
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">

    <div class="grid grid-cols-1 lg:grid-cols-[230px_minmax(0,1fr)] xl:grid-cols-[250px_minmax(0,1fr)] gap-5">

        {{-- ==================================
            LEFT FILTER SIDEBAR
        =================================== --}}
        <aside id="product-filter-sidebar"
            class="product-filter-sidebar bg-white border border-gray-200 rounded-xl p-4 h-fit">

            {{-- Filter Heading --}}
            <div class="flex items-center justify-between mb-5">

                <h2 class="text-base font-extrabold text-[#14243A]">
                    <i class="fa-solid fa-sliders mr-2 text-[#F36B38]"></i>
                    Filters
                </h2>

                <button type="button" id="clear-filters"
                    class="text-xs font-semibold text-[#F36B38] hover:underline">
                    Clear All
                </button>

                <button type="button" id="close-mobile-filters"
                    class="lg:hidden text-gray-500 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <form id="product-filter-form">

                {{-- Category Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Category</h3>

                    @foreach([
                        ['T-Shirts', 1240],
                        ['Shirts', 986],
                        ['Jeans', 832],
                        ['Kurtas', 640],
                        ['Dresses', 520],
                    ] as $item)

                        <label class="filter-option">
                            <input type="checkbox" name="category[]" value="{{ $item[0] }}">
                            <span>{{ $item[0] }}</span>
                            <small>({{ number_format($item[1]) }})</small>
                        </label>

                    @endforeach

                    <button type="button" class="filter-more">+ More</button>

                </div>

                {{-- Gender Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Gender</h3>

                    @foreach([
                        ['Men', 2340],
                        ['Women', 2890],
                        ['Kids', 1230],
                    ] as $item)

                        <label class="filter-option">
                            <input type="checkbox" name="gender[]" value="{{ $item[0] }}">
                            <span>{{ $item[0] }}</span>
                            <small>({{ number_format($item[1]) }})</small>
                        </label>

                    @endforeach

                </div>

                {{-- Size Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Size</h3>

                    <div class="flex flex-wrap gap-1.5">

                        @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)

                            <label class="size-option">
                                <input type="checkbox" name="size[]" value="{{ $size }}">
                                <span>{{ $size }}</span>
                            </label>

                        @endforeach

                    </div>

                </div>

                {{-- Brand Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Brand</h3>

                    <div class="relative mb-2">
                        <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-3 text-gray-400 text-xs"></i>

                        <input type="text" id="brand-search"
                            placeholder="Search brand..."
                            class="w-full border border-gray-200 rounded-lg pl-8 pr-2 py-2 text-xs outline-none focus:border-[#F36B38]">
                    </div>

                    <div id="brand-options">

                        @foreach([
                            ['Puma', 340],
                            ["Levi's", 210],
                            ['U.S. Polo', 198],
                            ['Allen Solly', 175],
                        ] as $item)

                            <label class="filter-option brand-option">
                                <input type="checkbox" name="brand[]" value="{{ $item[0] }}">
                                <span>{{ $item[0] }}</span>
                                <small>({{ $item[1] }})</small>
                            </label>

                        @endforeach

                    </div>

                    <button type="button" class="filter-more">+ More</button>

                </div>

                {{-- Price Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Price (MUR)</h3>

                    <input type="range" min="200" max="10000" value="10000"
                        id="price-range" name="price"
                        class="w-full accent-[#F36B38] cursor-pointer">

                    <div class="flex justify-between gap-2 mt-2">

                        <span class="price-range-label">
                            MUR 200
                        </span>

                        <span class="price-range-label" id="price-range-value">
                            MUR 10,000
                        </span>

                    </div>

                </div>

                {{-- Discount Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Discount</h3>

                    @foreach(['10% and above', '20% and above', '30% and above', '50% and above'] as $discount)

                        <label class="filter-option">
                            <input type="checkbox" name="discount[]" value="{{ $discount }}">
                            <span>{{ $discount }}</span>
                        </label>

                    @endforeach

                </div>

                {{-- Availability Filter --}}
                <div class="filter-group">

                    <h3 class="filter-heading">Availability</h3>

                    <label class="filter-option">
                        <input type="checkbox" name="availability[]" value="in-stock">
                        <span>In Stock</span>
                    </label>

                    <label class="filter-option">
                        <input type="checkbox" name="availability[]" value="out-of-stock">
                        <span>Out of Stock</span>
                    </label>

                </div>

                {{-- Apply Filters --}}
                <button type="button" id="apply-filters"
                    class="w-full bg-[#14243A] hover:bg-[#203954] text-white text-sm font-bold py-3 rounded-lg transition mt-2">

                    <i class="fa-solid fa-filter mr-2"></i>
                    Apply Filters

                </button>

            </form>

        </aside>


        {{-- ==================================
            RIGHT PRODUCT LISTING AREA
        =================================== --}}
        <div class="min-w-0">

            {{-- Product Heading and Sorting --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">

                <div>

                    <h2 class="text-base sm:text-lg font-extrabold text-[#14243A]">
                        Men's T-Shirts
                        <span class="text-gray-500 font-medium text-xs sm:text-sm">
                            (1,240 Products)
                        </span>
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Discover our latest collection
                    </p>

                </div>

                <div class="flex items-center gap-2">

                    {{-- Mobile Filter Button --}}
                    <button type="button" id="open-mobile-filters"
                        class="lg:hidden border border-gray-200 bg-white rounded-lg px-3 py-2 text-xs font-semibold text-[#14243A]">

                        <i class="fa-solid fa-sliders mr-1"></i>
                        Filters

                    </button>

                    {{-- Sorting --}}
                    <div class="flex items-center gap-1.5">

                        <label for="product-sort"
                            class="hidden sm:block text-xs text-gray-500">
                            Sort by:
                        </label>

                        <select id="product-sort"
                            class="border border-gray-200 bg-white rounded-lg px-2 py-2 text-xs font-semibold text-[#14243A] outline-none focus:border-[#F36B38]">

                            <option value="popular">Popularity</option>
                            <option value="latest">Latest</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="discount">Discount</option>

                        </select>

                    </div>

                </div>

            </div>


            {{-- Active Filters --}}
            <div id="active-filters"
                class="hidden flex-wrap gap-2 mb-4">
            </div>


            {{-- Product Grid --}}
            <div id="product-grid"
                class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">

                @foreach($products as $product)

                    <x-product-card :product="$product" />

                @endforeach

            </div>

            {{-- Product Count --}}
           <div class="flex justify-between items-center mt-5 text-xs text-gray-500">
              <span class="product-results-count">
                Showing {{ count($products) }} products
              </span>
               <span>Demo product listing</span>
            </div>
        </div>

    </div>

</section>


</div>

@endsection


@section('javascript')
<script>
    $(document).ready(function () {

        const categorySlider = $('#category-shortcuts-slider');

        if (categorySlider.length && !categorySlider.hasClass('slick-initialized')) {

            categorySlider.slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                infinite: true,
                speed: 500,
                arrows: true,
                dots: false,
                autoplay: false,
                prevArrow: $('#category-prev'),
                nextArrow: $('#category-next'),

                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 2
                        }
                    }
                ]
            });

        }

    });
</script>
<script>
   $(document).ready(function () {

    const $form = $('#product-filter-form');
    const $grid = $('#product-grid');
    const $cards = $grid.children('.product-listing-card');
    const $activeFilters = $('#active-filters');

    // Mobile filter drawer
    function openFilters() {
        $('#product-filter-sidebar').addClass('mobile-filter-open');
        $('body').addClass('filter-drawer-open');
    }

    function closeFilters() {
        $('#product-filter-sidebar').removeClass('mobile-filter-open');
        $('body').removeClass('filter-drawer-open');
    }

    $('#open-mobile-filters').on('click', openFilters);
    $('#close-mobile-filters').on('click', closeFilters);

    $(document).on('click', function (event) {
        if (
            $('body').hasClass('filter-drawer-open') &&
            !$(event.target).closest(
                '#product-filter-sidebar, #open-mobile-filters'
            ).length
        ) {
            closeFilters();
        }
    });

    // Brand search
    $('#brand-search').on('input', function () {
        const search = $(this).val().toLowerCase();

        $('.brand-option').each(function () {
            const brand = $(this).find('span').text().toLowerCase();
            $(this).toggle(brand.includes(search));
        });
    });

    // Price range display
    $('#price-range').on('input', function () {
        const price = Number($(this).val()).toLocaleString('en-IN');
        $('#price-range-value').text('MUR ' + price);
    });

    // Read selected values from a filter group
    function selectedValues(name) {
        return $form.find('input[name="' + name + '"]:checked')
            .map(function () {
                return this.value;
            }).get();
    }

    // Apply filters
    function applyFilters() {

        const categories = selectedValues('category[]');
        const genders = selectedValues('gender[]');
        const sizes = selectedValues('size[]');
        const brands = selectedValues('brand[]');
        const discounts = selectedValues('discount[]');
        const availability = selectedValues('availability[]');

        const maxPrice = Number($('#price-range').val()) || 10000;

        const minDiscount = discounts.length
            ? Math.max(...discounts.map(value => parseInt(value)))
            : 0;

        let visibleCount = 0;

        $cards.each(function () {

            const card = $(this);

            const category = card.attr('data-category');
            const gender = card.attr('data-gender');
            const cardSizes = (card.attr('data-sizes') || '').split(',');
            const brand = card.attr('data-brand');
            const price = Number(card.attr('data-price'));
            const discount = Number(card.attr('data-discount'));
            const stock = card.attr('data-stock');

            const categoryMatch =
                !categories.length || categories.includes(category);

            const genderMatch =
                !genders.length || genders.includes(gender);

            const sizeMatch =
                !sizes.length || sizes.some(size => cardSizes.includes(size));

            const brandMatch =
                !brands.length || brands.includes(brand);

            const priceMatch = price <= maxPrice;

            const discountMatch = discount >= minDiscount;

            const availabilityMatch =
                !availability.length || availability.includes(stock);

            const showProduct =
                categoryMatch &&
                genderMatch &&
                sizeMatch &&
                brandMatch &&
                priceMatch &&
                discountMatch &&
                availabilityMatch;

            card.toggle(showProduct);

            if (showProduct) {
                visibleCount++;
            }
        });

        // Sorting
        const sortBy = $('#product-sort').val();

        const sortedCards = $cards.get().sort(function (a, b) {

            const first = Number($(a).attr('data-price'));
            const second = Number($(b).attr('data-price'));

            if (sortBy === 'price-low') return first - second;
            if (sortBy === 'price-high') return second - first;

            if (sortBy === 'discount') {
                return Number($(b).attr('data-discount')) -
                    Number($(a).attr('data-discount'));
            }

            if (sortBy === 'latest') {
                return Number($(b).attr('data-latest')) -
                    Number($(a).attr('data-latest'));
            }

            return Number($(b).attr('data-popularity')) -
                Number($(a).attr('data-popularity'));
        });

        $.each(sortedCards, function (index, card) {
            $grid.append(card);
        });

        // Update product count
        $('.product-results-count').text(
            'Showing ' + visibleCount + ' products'
        );

        // Update active filter tags
        renderActiveFilters(
            categories,
            genders,
            sizes,
            brands,
            discounts,
            availability,
            maxPrice
        );

        // No results message
        $('#no-products-message').remove();

        if (visibleCount === 0) {
            $grid.after(`
                <div id="no-products-message"
                    class="bg-white rounded-xl border border-gray-100 p-10 text-center mt-4">
                    <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                    <h3 class="text-lg font-bold text-[#14243A] mt-4">
                        No products found
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Try changing or clearing your filters.
                    </p>
                    <button type="button" id="no-results-clear"
                        class="mt-4 px-5 py-2 bg-[#F36B38] text-white rounded-lg text-sm font-bold">
                        Clear Filters
                    </button>
                </div>
            `);
        }
    }

    // Active filter tags
    function renderActiveFilters(
        categories, genders, sizes, brands,
        discounts, availability, maxPrice
    ) {

        let tags = [];

        const groups = [
            ['category[]', categories],
            ['gender[]', genders],
            ['size[]', sizes],
            ['brand[]', brands],
            ['discount[]', discounts],
            ['availability[]', availability]
        ];

        groups.forEach(function (group) {
            group[1].forEach(function (value) {
                tags.push({
                    name: group[0],
                    value: value,
                    label: value
                });
            });
        });

        if (maxPrice < 10000) {
            tags.push({
                name: 'price',
                value: maxPrice,
                label: 'Up to MUR ' + maxPrice.toLocaleString('en-IN')
            });
        }

        $activeFilters.empty();

        tags.forEach(function (tag) {
            const chip = $('<button>', {
                type: 'button',
                class: 'active-filter-chip',
                'data-name': tag.name,
                'data-value': tag.value
            });

            chip.text(tag.label + ' ×');
            $activeFilters.append(chip);
        });

        $activeFilters.toggleClass('hidden', tags.length === 0);
    }

    // Apply filters button
    $('#apply-filters').on('click', function () {
        applyFilters();
        closeFilters();
    });

    // Sorting changes immediately
    $('#product-sort').on('change', applyFilters);

    // Remove individual filter tag
    $activeFilters.on('click', '.active-filter-chip', function () {

        const name = $(this).attr('data-name');
        const value = $(this).attr('data-value');

        if (name === 'price') {
            $('#price-range').val(10000).trigger('input');
        } else {
            $form.find('input[name="' + name + '"]')
                .filter(function () {
                    return this.value === value;
                })
                .prop('checked', false);
        }

        applyFilters();
    });

    // Clear all filters
    function clearAllFilters() {

        $form[0].reset();

        $('#price-range').val(10000).trigger('input');

        $('#brand-search').val('');
        $('.brand-option').show();

        $('#product-sort').val('popular');

        applyFilters();
    }

    $('#clear-filters').on('click', clearAllFilters);

    $(document).on('click', '#no-results-clear', clearAllFilters);

    // Initial sorting
    applyFilters();

});
</script>
@endsection
