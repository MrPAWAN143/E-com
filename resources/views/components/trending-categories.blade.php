
@php
    $collections = [
        [
            'title' => 'Trending in Fashion',
            'url' => '/fashion',
            'products' => [
                [
                    'name' => "Women's Kurti",
                    'image' => 'assets/images/trending/womens-kurti.webp',
                    'price' => '890',
                ],
                [
                    'name' => "Men's Shirt",
                    'image' => 'assets/images/trending/mens-shirt.webp',
                    'price' => '1,290',
                ],
                [
                    'name' => 'Kids Wear',
                    'image' => 'assets/images/trending/kids-wear.webp',
                    'price' => '790',
                ],
                [
                    'name' => 'Saree',
                    'image' => 'assets/images/trending/saree.webp',
                    'price' => '1,690',
                ],
            ],
        ],
        [
            'title' => 'Beauty & Personal Care',
            'url' => '/beauty',
            'products' => [
                [
                    'name' => 'Face Cream',
                    'image' => 'assets/images/trending/face-cream.webp',
                    'price' => '620',
                ],
                [
                    'name' => 'Hair Oil',
                    'image' => 'assets/images/trending/hair-oil.webp',
                    'price' => '390',
                ],
                [
                    'name' => 'Makeup Kit',
                    'image' => 'assets/images/trending/makeup-kit.webp',
                    'price' => '1,250',
                ],
                [
                    'name' => 'Sunscreen',
                    'image' => 'assets/images/trending/sunscreen.webp',
                    'price' => '790',
                ],
            ],
        ],

		[
    		'title' => 'Electronics & Gadgets',
    		'url' => '/electronics',
    		'products' => [
        		[
            	'name' => 'Smartphone',
            	'image' => 'assets/images/trending/smartphone.webp',
            	'price' => '8,990',
        		],
        		[
            	'name' => 'Laptop',
            	'image' => 'assets/images/trending/laptop.webp',
            	'price' => '29,990',
        		],
        		[
            	'name' => 'Headphones',
            	'image' => 'assets/images/trending/headphones.webp',
            	'price' => '1,490',
        		],
        		[
            	'name' => 'Smart TV',
            	'image' => 'assets/images/trending/smart-tv.webp',
            	'price' => '17,990',
        		],
    		],
		],
		[
    		'title' => 'Machinery & Equipment',
    		'url' => '/machinery',
    		'products' => [
        		[
            	'name' => 'JCB Backhoe',
            	'image' => 'assets/images/trending/jcb-backhoe.webp',
            	'price' => '4,50,000',
        		],
        		[
            	'name' => 'Generator 5KVA',
            	'image' => 'assets/images/trending/generator.webp',
            	'price' => '89,000',
        		],
        		[
            	'name' => 'Water Pump',
            	'image' => 'assets/images/trending/water-pump.webp',
            	'price' => '18,990',
        		],
        		[
            	'name' => 'Air Compressor',
            	'image' => 'assets/images/trending/air-compressor.webp',
            	'price' => '54,990',
        		],
    		],
		],

    ];
@endphp

<section class="trending-categories-section bg-white py-5 md:py-7">
    <div class="max-w-7xl mx-auto px-3 sm:px-5">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            @foreach($collections as $collection)
                <div class="trending-collection min-w-0">

                    {{-- Collection Heading --}}
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h2 class="text-base md:text-lg font-extrabold text-[#14243A]">
                            {{ $collection['title'] }}
                        </h2>

                        <a href="{{ url($collection['url']) }}"
                            class="text-[10px] sm:text-xs font-bold text-[#14243A] hover:text-[#F36B38] whitespace-nowrap transition">
                            View All
                            <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                    {{-- Product Grid --}}
                    <div class="grid grid-cols-4 gap-2 border-2 border-gray-100 rounded-md">

                        @foreach($collection['products'] as $product)
                            <a href="#"
                                class="group min-w-0 bg-white border border-gray-100 rounded-lg p-1.5 sm:p-2 hover:border-orange-200 hover:shadow-md transition duration-300">

                                {{-- Product Image --}}
                                <div class="h-20 sm:h-24 md:h-28 bg-[#F7F8FA] rounded-md flex items-center justify-center overflow-hidden">
                                    <img
                                        src="{{ asset($product['image']) }}"
                                        alt="{{ $product['name'] }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover p-1 group-hover:scale-105 transition-transform duration-300">
                                </div>

                                {{-- Product Name --}}
                                <h3 class="mt-2 text-[9px] sm:text-[10px] font-semibold text-[#14243A] leading-4 text-center truncate">
                                    {{ $product['name'] }}
                                </h3>

                                {{-- Product Price --}}
                                <p class="text-[10px] sm:text-xs font-extrabold text-[#14243A] text-center mt-0.5">
                                    MUR {{ $product['price'] }}
                                </p>

                            </a>
                        @endforeach

                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>
