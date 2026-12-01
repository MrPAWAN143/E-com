@php
    $categories = [
        [
            'name' => 'Fashion',
            'image' => 'fashion.webp',
            'url' => '/category/fashion'
        ],
        [
            'name' => 'Beauty',
            'image' => 'beauty.webp',
            'url' => '/category/beauty'
        ],
        [
            'name' => 'Electronics',
            'image' => 'electronics.webp',
            'url' => '/category/electronics'
        ],
        [
            'name' => 'Home & Kitchen',
            'image' => 'home-kitchen.webp',
            'url' => '/category/home-kitchen'
        ],
        [
            'name' => 'Automotive',
            'image' => 'automotive.webp',
            'url' => '/category/automotive'
        ],
        [
            'name' => 'Machinery',
            'image' => 'machinery.webp',
            'url' => '/category/machinery'
        ],
        [
            'name' => 'Agriculture',
            'image' => 'agriculture.webp',
            'url' => '/category/agriculture'
        ],
        [
            'name' => 'Wholesale (B2B)',
            'image' => 'wholesale.webp',
            'url' => '/category/wholesale'
        ],
    ];
@endphp


<section id="shop-category-shortcuts" class="bg-white py-5 sm:py-7">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Category Grid -->
        <div class="flex gap-3 overflow-x-auto pb-2
                    scrollbar-hide
                    sm:grid sm:grid-cols-4
                    lg:grid-cols-8 sm:gap-4 sm:overflow-visible">

            @foreach($categories as $category)

                <a href="{{ $category['url'] }}"
                   class="group flex flex-col items-center text-center
                          shrink-0 w-[100px]
                          sm:w-auto">

                    <!-- Category Image -->
                    <div class="w-[88px] h-[88px]
                                sm:w-full sm:max-w-[115px] sm:h-[110px]
                                bg-[#F4F6F8]
                                border border-gray-100
                                rounded-xl
                                overflow-hidden
                                flex items-center justify-center
                                transition duration-300
                                group-hover:border-[#F36B38]
                                group-hover:shadow-md
                                group-hover:bg-orange-50">

                        <img src="{{ asset('assets/images/shop-categories/' . $category['image']) }}"
                             alt="{{ $category['name'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover
                                    transition duration-300
                                    group-hover:scale-105">

                    </div>

                    <!-- Category Name -->
                    <span class="mt-2.5
                                 text-xs sm:text-sm
                                 font-semibold
                                 text-[#14243A]
                                 leading-5
                                 group-hover:text-[#F36B38]
                                 transition duration-300">

                        {{ $category['name'] }}

                    </span>

                </a>

            @endforeach

        </div>

    </div>

</section>