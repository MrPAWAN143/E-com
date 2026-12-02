
<section class="featured-banners-section bg-white py-5 md:py-8">
    <div class="max-w-7xl mx-auto px-3 sm:px-5">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">

            {{-- Women's Fashion Banner --}}
            <div class="featured-banner relative min-h-[190px] sm:min-h-[230px] md:min-h-[260px] rounded-xl overflow-hidden group">

                <img
                    src="{{ asset('assets/images/banners/womens-fashion-banner.webp') }}"
                    alt="Women's Fashion Collection"
                    loading="lazy"
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>

                <div class="relative z-10 h-full min-h-[190px] sm:min-h-[230px] md:min-h-[260px] flex items-center p-5 sm:p-7 md:p-8">

                    <div class="max-w-[75%]">
                        <span class="text-[#F36B38] text-[10px] sm:text-xs font-bold uppercase tracking-[2px]">
                            Featured Collection
                        </span>

                        <h2 class="text-white text-xl sm:text-2xl md:text-3xl font-extrabold leading-tight mt-2">
                            Women's Fashion
                        </h2>

                        <p class="text-white/80 text-xs sm:text-sm mt-2 leading-relaxed">
                            Discover the latest styles and refresh your wardrobe.
                        </p>

                        <a href="{{ url('/fashion') }}"
                            class="inline-flex items-center gap-2 mt-5 bg-[#F36B38] hover:bg-white hover:text-[#14243A] text-white text-xs font-bold px-5 py-2.5 rounded-md transition duration-300">
                            Shop Now
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                </div>
            </div>

            {{-- Construction Machinery Banner --}}
            <div class="featured-banner relative min-h-[190px] sm:min-h-[230px] md:min-h-[260px] rounded-xl overflow-hidden group">

                <img
                    src="{{ asset('assets/images/banners/construction-machinery-banner.webp') }}"
                    alt="Construction Machinery and Equipment"
                    loading="lazy"
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>

                <div class="relative z-10 h-full min-h-[190px] sm:min-h-[230px] md:min-h-[260px] flex items-center p-5 sm:p-7 md:p-8">

                    <div class="max-w-[75%]">
                        <span class="text-[#F36B38] text-[10px] sm:text-xs font-bold uppercase tracking-[2px]">
                            Industrial Collection
                        </span>

                        <h2 class="text-white text-xl sm:text-2xl md:text-3xl font-extrabold leading-tight mt-2">
                            Construction Machinery
                        </h2>

                        <p class="text-white/80 text-xs sm:text-sm mt-2 leading-relaxed">
                            Find reliable equipment for your business and projects.
                        </p>

                        <a href="{{ url('/machinery') }}"
                            class="inline-flex items-center gap-2 mt-5 bg-[#F36B38] hover:bg-white hover:text-[#14243A] text-white text-xs font-bold px-5 py-2.5 rounded-md transition duration-300">
                            Explore Now
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
