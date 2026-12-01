
<section class="deals-section bg-white py-5 md:py-7">
    <div class="max-w-7xl mx-auto px-3 sm:px-5">

        {{-- Section Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">

            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-[#F36B38] text-xl md:text-2xl"></i>
                    <h2 class="text-lg md:text-2xl font-extrabold text-[#14243A]">
                        Deals of the Day
                    </h2>
                </div>

                {{-- Countdown Timer --}}
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] sm:text-xs font-semibold text-gray-500">
                        Ends in
                    </span>

                    <div id="deals-countdown"
                        data-seconds="37476"
                        class="bg-[#EF4444] text-white text-xs sm:text-sm font-bold px-2.5 py-1 rounded-md tracking-wider">
                        10 : 24 : 36
                    </div>
                </div>
            </div>

            <a href="{{ url('/deals') }}"
                class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#14243A] hover:text-[#F36B38] transition">
                View All Deals
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>

        </div>

        {{-- Deals Slider --}}
        @php
            $deals = [
                [
                    'name' => 'Smart Watch Pro',
                    'image' => 'assets/images/deals/smart-watch.webp',
                    'price' => '2,490',
                    'old_price' => '3,290',
                    'discount' => '24%',
                ],
                [
                    'name' => 'Luxury Face Serum',
                    'image' => 'assets/images/deals/face-serum.webp',
                    'price' => '650',
                    'old_price' => '890',
                    'discount' => '27%',
                ],
                [
                    'name' => "Men's Running Shoes",
                    'image' => 'assets/images/deals/running-shoes.webp',
                    'price' => '1,990',
                    'old_price' => '2,790',
                    'discount' => '29%',
                ],
                [
                    'name' => 'Mixer Grinder 750W',
                    'image' => 'assets/images/deals/mixer-grinder.webp',
                    'price' => '3,690',
                    'old_price' => '4,990',
                    'discount' => '26%',
                ],
                [
                    'name' => "Men's Regular Jeans",
                    'image' => 'assets/images/deals/regular-jeans.webp',
                    'price' => '1,290',
                    'old_price' => '1,690',
                    'discount' => '24%',
                ],
                [
                    'name' => 'Bike Helmet ISI',
                    'image' => 'assets/images/deals/bike-helmet.webp',
                    'price' => '1,490',
                    'old_price' => '1,990',
                    'discount' => '30%',
                ],
            ];
        @endphp
        {{-- Slider Navigation Arrows --}}
        <!-- <div class="flex justify-end gap-2 mb-3">
            <button type="button" id="deals-prev"
              class="w-8 h-8 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
             <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button type="button" id="deals-next"
                class="w-8 h-8 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div> -->

        <div id="deals-slick-slider" class="deals-slider">

            @foreach($deals as $deal)
                <div class="px-1.5 pb-2">
                    <div class="deal-card group relative h-full bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md hover:border-orange-200 transition-all duration-300">

                        {{-- Wishlist --}}
                        <button type="button"
                            aria-label="Add to wishlist"
                            class="absolute top-2 right-2 z-10 w-7 h-7 flex items-center justify-center rounded-full bg-white text-[#14243A] hover:text-[#F36B38] shadow-sm transition">
                            <i class="fa-regular fa-heart text-sm"></i>
                        </button>

                        {{-- Product Image --}}
                        <a href="#" class="block bg-white p-2">
                            <div class="h-28 sm:h-32 md:h-36 flex items-center justify-center overflow-hidden">
                                <img
                                    src="{{ asset($deal['image']) }}"
                                    alt="{{ $deal['name'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                            </div>
                        </a>

                        {{-- Product Details --}}
                        <div class="px-2.5 pb-2.5">

                            <a href="#" class="block">
                                <h3 class="text-[11px] sm:text-xs font-bold text-[#14243A] leading-4 min-h-8 line-clamp-2 hover:text-[#F36B38]">
                                    {{ $deal['name'] }}
                                </h3>
                            </a>

                            {{-- Price --}}
                            <div class="flex flex-wrap items-center gap-1 mt-1">
                                <span class="text-xs sm:text-sm font-extrabold text-[#14243A]">
                                    MUR {{ $deal['price'] }}
                                </span>

                                <span class="text-[9px] text-gray-400 line-through">
                                    MUR {{ $deal['old_price'] }}
                                </span>
                            </div>

                            {{-- Discount --}}
                            <div class="mt-2">
                                <span class="inline-block bg-[#F04438] text-white text-[9px] sm:text-[10px] font-bold px-2 py-1 rounded">
                                    {{ $deal['discount'] }} OFF
                                </span>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>
