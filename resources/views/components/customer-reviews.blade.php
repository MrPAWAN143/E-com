
@php
    $reviews = [
        [
            'name' => 'Rahul Sharma',
            'location' => 'Delhi, India',
            'initials' => 'RS',
            'rating' => 5,
            'date' => '12 Nov 2026',
            'review' => 'Excellent shopping experience! The product quality was very good and delivery was quick. I would definitely recommend this platform.',
        ],
        [
            'name' => 'Amit Verma',
            'location' => 'Noida, India',
            'initials' => 'AV',
            'rating' => 5,
            'date' => '08 Nov 2026',
            'review' => 'Great collection and competitive prices. The ordering process was simple, and the product arrived exactly as expected.',
        ],
        [
            'name' => 'Priya Singh',
            'location' => 'Gurugram, India',
            'initials' => 'PS',
            'rating' => 4,
            'date' => '02 Nov 2026',
            'review' => 'Good customer support and a smooth buying experience. I found the products I needed without any difficulty.',
        ],
        [
            'name' => 'Mohit Gupta',
            'location' => 'Ghaziabad, India',
            'initials' => 'MG',
            'rating' => 5,
            'date' => '28 Oct 2026',
            'review' => 'Reliable service, good pricing and a user-friendly website. Overall, a very satisfying experience.',
        ],
    ];
@endphp

<section class="customer-reviews-section py-14 md:py-16 bg-[#F8F9FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-9">
            <div>
                <span class="text-[#F36B38] text-sm font-bold uppercase tracking-wider">
                    Customer Feedback
                </span>

                <h2 class="text-2xl md:text-3xl font-bold text-[#14243A] mt-2">
                    What Our Customers Say
                </h2>

                <p class="text-gray-500 mt-2 text-sm md:text-base">
                    Real experiences that reflect our commitment to quality and service.
                </p>
            </div>

            {{-- Slider Navigation --}}
            <div class="flex items-center gap-2">
                <button type="button" id="reviews-prev"
                    aria-label="Previous reviews"
                    class="w-10 h-10 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <button type="button" id="reviews-next"
                    aria-label="Next reviews"
                    class="w-10 h-10 rounded-full border border-gray-300 bg-white text-[#14243A] hover:bg-[#F36B38] hover:text-white hover:border-[#F36B38] transition">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- Reviews Slider --}}
        <div id="customer-reviews-slider" class="customer-reviews-slider">

            @foreach($reviews as $review)
                <div class="px-2 h-full">
                    <div class="h-full bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300">

                        {{-- Quote Icon --}}
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center text-[#F36B38]">
                                <i class="fa-solid fa-quote-left text-lg"></i>
                            </div>

                            <span class="text-xs text-gray-400">
                                {{ $review['date'] }}
                            </span>
                        </div>

                        {{-- Star Rating --}}
                        <div class="flex gap-1 text-[#F5A623] mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $review['rating'] ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                            @endfor
                        </div>

                        {{-- Review Text --}}
                        <p class="text-gray-600 text-sm leading-7 min-h-[140px]">
                            "{{ $review['review'] }}"
                        </p>

                        {{-- Customer Details --}}
                        <div class="border-t border-gray-100 pt-5 mt-5 flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-[#14243A] text-white flex items-center justify-center font-bold text-sm">
                                {{ $review['initials'] }}
                            </div>

                            <div>
                                <h3 class="text-[#14243A] font-bold text-sm">
                                    {{ $review['name'] }}
                                </h3>

                                <p class="text-gray-400 text-xs mt-1">
                                    {{ $review['location'] }}
                                </p>
                            </div>

                            <div class="ml-auto text-green-600 text-xs font-semibold">
                                <i class="fa-solid fa-circle-check mr-1"></i>
                                Customer
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
