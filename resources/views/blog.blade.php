
@extends('layouts.master')

@section('title', 'Blog & Insights | ZIL Connexion')

@section('css')
<style>
    .blog-category-btn.active {
        background: #14243A;
        color: #fff;
        border-color: #14243A;
    }

    .blog-card {
        height: fit-content;
        align-self: start;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(20, 36, 58, .10);
    }

    .blog-card-image img {
        transition: transform .5s ease;
    }

    .blog-card:hover .blog-card-image img {
        transform: scale(1.06);
    }

    .blog-search:focus {
        border-color: #F36B38;
        box-shadow: 0 0 0 3px rgba(243, 107, 56, .10);
    }

    .blog-page-btn.active {
        background: #F36B38;
        color: #fff;
        border-color: #F36B38;
    }

    .blog-page-btn:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    #blog-articles-grid {
        align-items: start;
        grid-auto-rows: max-content;
    }

    .blog-article-card[hidden] {
        display: none !important;
    }

    @media (min-width: 768px) {
        .blog-main-layout {
            grid-template-columns: minmax(0, 1fr) 270px;
            align-items: start;
        }
    }

    @media (min-width: 1280px) {
        .blog-main-layout {
            grid-template-columns: minmax(0, 1fr) 300px;
        }
    }
</style>
@endsection


@section('content')

@php
    $blogCategories = [
        'All',
        'Fashion',
        'Style Guide',
        'Lifestyle',
        'Shopping Tips',
        'Trends'
    ];

    $articles = [
        [
            'title' => 'The Essential Wardrobe: Pieces Every Modern Man Needs',
            'category' => 'Style Guide',
            'image' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=900',
            'excerpt' => 'Build a versatile wardrobe with timeless essentials that make everyday dressing effortless.',
            'author' => 'ZIL Editorial Team',
            'date' => 'December 12, 2026',
            'read_time' => '5 min read',
            'featured' => true,
        ],
        [
            'title' => 'How to Style Casual Outfits for Everyday Comfort',
            'category' => 'Fashion',
            'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=900',
            'excerpt' => 'Discover simple outfit combinations that balance comfort, confidence and personal style.',
            'author' => 'ZIL Style Team',
            'date' => 'December 10, 2026',
            'read_time' => '4 min read',
            'featured' => false,
        ],
        [
            'title' => 'A Simple Guide to Choosing the Right T-Shirt',
            'category' => 'Shopping Tips',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=900',
            'excerpt' => 'From fabric and fit to neckline, learn what to consider before buying your next T-shirt.',
            'author' => 'ZIL Editorial Team',
            'date' => 'December 08, 2026',
            'read_time' => '3 min read',
            'featured' => false,
        ],
        [
            'title' => 'Winter Fashion Trends Worth Trying This Season',
            'category' => 'Trends',
            'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=900',
            'excerpt' => 'Explore easy layering ideas and seasonal styles to refresh your winter wardrobe.',
            'author' => 'ZIL Style Team',
            'date' => 'December 05, 2026',
            'read_time' => '6 min read',
            'featured' => false,
        ],
        [
            'title' => 'Everyday Fashion: Finding Your Personal Style',
            'category' => 'Lifestyle',
            'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900',
            'excerpt' => 'Create a look that feels like you with practical tips for discovering your personal style.',
            'author' => 'ZIL Editorial Team',
            'date' => 'December 02, 2026',
            'read_time' => '5 min read',
            'featured' => false,
        ],
        [
            'title' => 'Smart Shopping: Make More of Your Fashion Budget',
            'category' => 'Shopping Tips',
            'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=900',
            'excerpt' => 'Shop thoughtfully, choose versatile pieces and get more value from every purchase.',
            'author' => 'ZIL Style Team',
            'date' => 'November 28, 2026',
            'read_time' => '4 min read',
            'featured' => false,
        ],
        [
            'title' => 'The Art of Mixing Colours in Your Outfits',
            'category' => 'Style Guide',
            'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900',
            'excerpt' => 'Learn how to combine colours confidently and create outfits that feel balanced.',
            'author' => 'ZIL Editorial Team',
            'date' => 'November 24, 2026',
            'read_time' => '4 min read',
            'featured' => false,
        ],
        [
            'title' => 'Building a Minimalist Wardrobe That Works',
            'category' => 'Lifestyle',
            'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=900',
            'excerpt' => 'Make everyday dressing easier with a carefully selected collection of versatile pieces.',
            'author' => 'ZIL Style Team',
            'date' => 'November 20, 2026',
            'read_time' => '5 min read',
            'featured' => false,
        ],
        [
            'title' => 'What to Look for in Quality Everyday Clothing',
            'category' => 'Shopping Tips',
            'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900',
            'excerpt' => 'Understand fabric, construction and fit before choosing clothes for your wardrobe.',
            'author' => 'ZIL Editorial Team',
            'date' => 'November 16, 2026',
            'read_time' => '4 min read',
            'featured' => false,
        ],
    ];

    $featuredArticle = $articles[0];
    $listingArticles = array_slice($articles, 1);

    $popularPosts = [
        [
            'title' => 'How to Build a Timeless Wardrobe',
            'image' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=200',
            'date' => 'December 12, 2026',
        ],
        [
            'title' => 'Everyday Casual Styling Ideas',
            'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=200',
            'date' => 'December 10, 2026',
        ],
        [
            'title' => 'Choosing the Perfect T-Shirt Fit',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200',
            'date' => 'December 08, 2026',
        ],
    ];
@endphp


<div class="bg-[#F8F9FB] min-h-screen">

    {{-- ==========================================
        1. BREADCRUMB
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 py-4 text-xs sm:text-sm">
            <a href="{{ url('/') }}"
                class="text-gray-500 hover:text-[#F36B38] transition">
                Home
            </a>

            <i class="fa-solid fa-chevron-right text-[9px] text-gray-400"></i>

            <span class="font-semibold text-[#14243A]">
                Blog
            </span>
        </div>
    </section>


    {{-- ==========================================
        2. BLOG HERO
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="relative overflow-hidden rounded-2xl bg-[#14243A] px-6 py-12 sm:px-10 sm:py-16 lg:px-16">

            <div class="absolute -right-16 -top-24 w-72 h-72 rounded-full border-[35px] border-white/5"></div>
            <div class="absolute right-20 -bottom-32 w-80 h-80 rounded-full border-[45px] border-[#F36B38]/10"></div>

            <div class="relative z-10 max-w-2xl">

                <span class="inline-flex items-center gap-2 text-[#F36B38] text-[10px] sm:text-xs font-bold uppercase tracking-[3px]">
                    <span class="w-7 h-[2px] bg-[#F36B38]"></span>
                    The ZIL Journal
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mt-4">
                    Style Inspiration.
                    <span class="text-[#F36B38]">Every Day.</span>
                </h1>

                <p class="text-sm sm:text-base text-gray-300 mt-4 max-w-xl leading-relaxed">
                    Explore the latest fashion trends, styling guides, shopping tips and ideas to help you express your personal style.
                </p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3 max-w-xl">

                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>

                        <input type="text"
                            id="blog-search"
                            placeholder="Search articles..."
                            class="blog-search w-full bg-white rounded-lg pl-11 pr-4 py-3.5 pl-10 text-sm text-[#14243A] outline-none border border-transparent">
                    </div>

                    <button type="button"
                        id="blog-search-btn"
                        class="bg-[#F36B38] hover:bg-[#DF5728] text-white px-6 py-3.5 rounded-lg text-sm font-bold transition whitespace-nowrap">
                        Search Articles
                    </button>

                </div>

            </div>
        </div>

    </section>


    {{-- ==========================================
        3. FEATURED ARTICLE
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14">

        <div class="flex items-center justify-between mb-5">

            <div>
                <span class="text-[#F36B38] text-[10px] font-bold uppercase tracking-widest">
                    Editor's Choice
                </span>

                <h2 class="text-xl sm:text-2xl font-extrabold text-[#14243A] mt-1">
                    Featured Story
                </h2>
            </div>

            <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-gray-500">
                <i class="fa-solid fa-star text-[#F36B38]"></i>
                Handpicked for you
            </span>

        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-sm">

            <div class="relative min-h-[280px] sm:min-h-[380px] lg:min-h-[420px] bg-[#F1F3F5] overflow-hidden">

                <img src="{{ asset('assets/images/blog/featured-blog.webp') }}"
                    onerror="this.onerror=null;this.src='{{ $featuredArticle['image'] }}';"
                    alt="{{ $featuredArticle['title'] }}"
                    class="absolute inset-0 w-full h-full object-contain p-6 sm:p-10 transition duration-700">

                <span class="absolute top-5 left-5 bg-[#F36B38] text-white text-[10px] font-bold uppercase tracking-wider px-3 py-2 rounded-md">
                    Featured Article
                </span>

            </div>

            <div class="p-6 sm:p-9 lg:p-12 flex flex-col justify-center">

                <span class="text-[#F36B38] text-xs font-bold uppercase tracking-wider">
                    {{ $featuredArticle['category'] }}
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14243A] leading-snug mt-3">
                    {{ $featuredArticle['title'] }}
                </h2>

                <p class="text-sm text-gray-500 leading-relaxed mt-4">
                    {{ $featuredArticle['excerpt'] }}
                </p>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-5 text-xs text-gray-400">

                    <span>
                        <i class="fa-regular fa-user mr-1.5"></i>
                        {{ $featuredArticle['author'] }}
                    </span>

                    <span>
                        <i class="fa-regular fa-calendar mr-1.5"></i>
                        {{ $featuredArticle['date'] }}
                    </span>

                    <span>
                        <i class="fa-regular fa-clock mr-1.5"></i>
                        {{ $featuredArticle['read_time'] }}
                    </span>

                </div>

                <a href="#"
                    class="inline-flex items-center gap-2 mt-7 text-[#F36B38] hover:text-[#14243A] font-bold text-sm transition">
                    Read Full Article
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>


    {{-- ==========================================
        4. BLOG CATEGORIES
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12">

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#14243A]">
                    Explore by Category
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Find inspiration for every style and occasion.
                </p>
            </div>

            <div class="flex flex-wrap gap-2" id="blog-category-filters">

                @foreach($blogCategories as $category)

                    <button type="button"
                        data-category="{{ $category }}"
                        class="blog-category-btn {{ $loop->first ? 'active' : '' }} border border-gray-200 bg-white text-gray-600 hover:border-[#F36B38] hover:text-[#F36B38] px-4 py-2.5 rounded-full text-xs font-semibold transition">

                        {{ $category }}

                    </button>

                @endforeach

            </div>

        </div>

    </section>


    {{-- ==========================================
        5. LATEST ARTICLES + SIDEBAR
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        <div class="blog-main-layout grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_270px] gap-6 lg:gap-8 items-start">

            {{-- LEFT: ARTICLES --}}
            <div class="min-w-0">

                <div class="flex items-center justify-between mb-5">

                    <div>
                        <span class="text-[#F36B38] text-[10px] font-bold uppercase tracking-widest">
                            From the Journal
                        </span>

                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#14243A] mt-1">
                            Latest Articles
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            Fresh ideas and inspiration from our team.
                        </p>
                    </div>

                    <span id="blog-results-count"
                        class="text-xs font-semibold text-gray-400">
                        {{ count($listingArticles) }} Articles
                    </span>

                </div>


                {{-- ARTICLE GRID --}}
                <div id="blog-articles-grid"
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 items-start">

                    @foreach($listingArticles as $article)

                        <article class="blog-card blog-article-card bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col h-fit self-start"
                            data-category="{{ $article['category'] }}"
                            data-search="{{ strtolower($article['title'].' '.$article['excerpt'].' '.$article['category']) }}">

                            <a href="#"
                                class="blog-card-image block relative aspect-[4/3] overflow-hidden bg-gray-100">

                                <img src="{{ $article['image'] }}"
                                    alt="{{ $article['title'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover">

                                <span class="absolute top-3 left-3 bg-white/95 text-[#F36B38] text-[10px] font-bold px-3 py-1.5 rounded-md">
                                    {{ $article['category'] }}
                                </span>

                            </a>

                            <div class="p-4 sm:p-5 flex flex-col flex-1">

                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] text-gray-400 mb-3">

                                    <span>
                                        <i class="fa-regular fa-calendar mr-1"></i>
                                        {{ $article['date'] }}
                                    </span>

                                    <span>•</span>

                                    <span>{{ $article['read_time'] }}</span>

                                </div>

                                <h3 class="text-base font-extrabold text-[#14243A] leading-snug hover:text-[#F36B38] transition">

                                    <a href="#">
                                        {{ $article['title'] }}
                                    </a>

                                </h3>

                                <p class="text-xs text-gray-500 leading-relaxed mt-3">
                                    {{ $article['excerpt'] }}
                                </p>

                                <div class="flex items-center justify-between border-t border-gray-100 mt-4 pt-4">

                                    <span class="text-[10px] text-gray-400">
                                        By {{ $article['author'] }}
                                    </span>

                                    <a href="#"
                                        class="text-xs font-bold text-[#F36B38] hover:text-[#14243A] transition whitespace-nowrap">
                                        Read More
                                        <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- NO RESULTS --}}
                <div id="blog-no-results"
                    class="hidden bg-white border border-gray-200 rounded-xl p-10 text-center mt-5">

                    <i class="fa-solid fa-newspaper text-4xl text-gray-300"></i>

                    <h3 class="text-lg font-bold text-[#14243A] mt-4">
                        No articles found
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Try another search term or select a different category.
                    </p>

                    <button type="button"
                        id="blog-reset-filters"
                        class="mt-5 bg-[#F36B38] hover:bg-[#DF5728] text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">
                        View All Articles
                    </button>

                </div>

            </div>


            {{-- RIGHT: SIDEBAR --}}
            <aside class="min-w-0 w-full space-y-5">

                {{-- SIDEBAR SEARCH --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-[#FFF1EB] flex items-center justify-center text-[#F36B38]">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>

                        <h3 class="font-extrabold text-[#14243A] text-sm">
                            Search Articles
                        </h3>
                    </div>

                    <div class="relative">

                        <input type="text"
                            id="sidebar-blog-search"
                            placeholder="What are you looking for?"
                            class="blog-search w-full border border-gray-200 rounded-lg px-3 py-3 pr-10 text-xs outline-none">

                        <i class="fa-solid fa-magnifying-glass absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>

                    </div>

                </div>


                {{-- SIDEBAR CATEGORIES --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <h3 class="font-extrabold text-[#14243A] text-sm mb-4">
                        Blog Categories
                    </h3>

                    <div class="space-y-3">

                        @foreach($blogCategories as $category)

                            @if($category !== 'All')

                                <button type="button"
                                    data-category="{{ $category }}"
                                    class="sidebar-category w-full flex items-center justify-between text-left text-xs text-gray-500 hover:text-[#F36B38] transition">

                                    <span>
                                        <i class="fa-solid fa-angle-right text-[9px] text-[#F36B38] mr-2"></i>
                                        {{ $category }}
                                    </span>

                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-40"></i>

                                </button>

                            @endif

                        @endforeach

                    </div>

                </div>


                {{-- POPULAR POSTS --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <h3 class="font-extrabold text-[#14243A] text-sm mb-4">
                        Popular Articles
                    </h3>

                    <div class="space-y-4">

                        @foreach($popularPosts as $post)

                            <a href="#" class="flex items-center gap-3 group">

                                <div class="w-[72px] h-[65px] rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">

                                    <img src="{{ $post['image'] }}"
                                        alt="{{ $post['title'] }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-300">

                                </div>

                                <div class="min-w-0">

                                    <h4 class="text-xs font-bold text-[#14243A] leading-snug group-hover:text-[#F36B38] transition">
                                        {{ $post['title'] }}
                                    </h4>

                                    <p class="text-[10px] text-gray-400 mt-2">
                                        <i class="fa-regular fa-calendar mr-1"></i>
                                        {{ $post['date'] }}
                                    </p>

                                </div>

                            </a>

                        @endforeach

                    </div>

                </div>


                {{-- SIDEBAR PROMO --}}
                <div class="relative overflow-hidden rounded-xl bg-[#14243A] p-6">

                    <div class="absolute -right-12 -top-12 w-36 h-36 border-[20px] border-white/5 rounded-full"></div>

                    <div class="relative z-10">

                        <span class="text-[#F36B38] text-[10px] uppercase font-bold tracking-widest">
                            Discover More
                        </span>

                        <h3 class="text-xl font-extrabold text-white mt-3 leading-snug">
                            Find Your Next Favourite Style
                        </h3>

                        <p class="text-xs text-gray-300 mt-3 leading-relaxed">
                            Explore our latest collections and discover styles made for you.
                        </p>

                        <a href="{{ route('product') }}"
                            class="inline-flex items-center gap-2 mt-5 bg-[#F36B38] hover:bg-[#DF5728] text-white text-xs font-bold px-4 py-2.5 rounded-lg transition">
                            Shop Now
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </aside>

        </div>

    </section>


    {{-- ==========================================
        6. NEWSLETTER
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 sm:pb-14">

        <div class="relative overflow-hidden rounded-2xl bg-[#14243A] px-6 py-12 sm:px-10 sm:py-14 text-center">

            <div class="absolute -right-16 -top-28 w-64 h-64 border-[35px] border-[#F36B38]/10 rounded-full"></div>
            <div class="absolute -left-20 -bottom-32 w-64 h-64 border-[35px] border-white/5 rounded-full"></div>

            <div class="relative z-10 max-w-2xl mx-auto">

                <span class="text-[#F36B38] text-[10px] font-bold uppercase tracking-[3px]">
                    Stay in Style
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-3">
                    Get the Latest from ZIL
                </h2>

                <p class="text-xs sm:text-sm text-gray-300 mt-3 leading-relaxed">
                    Stay updated with fashion inspiration, new trends and styling tips delivered straight to your inbox.
                </p>

                <form id="blog-newsletter-form"
                    class="flex flex-col sm:flex-row gap-3 mt-7 max-w-xl mx-auto">

                    <input type="email"
                        id="blog-newsletter-email"
                        placeholder="Enter your email address"
                        required
                        class="flex-1 min-w-0 bg-white rounded-lg px-4 py-3.5 text-sm text-[#14243A] outline-none focus:ring-2 focus:ring-[#F36B38]">

                    <button type="submit"
                        class="bg-[#F36B38] hover:bg-[#DF5728] text-white font-bold text-sm px-7 py-3.5 rounded-lg transition whitespace-nowrap">
                        Subscribe
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </button>

                </form>

                <p id="blog-newsletter-message"
                    class="hidden text-xs text-white mt-4">
                </p>

                <p class="text-[10px] text-gray-400 mt-4">
                    No spam. Just style inspiration.
                </p>

            </div>

        </div>

    </section>


    {{-- ==========================================
        7. PAGINATION
        AFTER NEWSLETTER
    =========================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">

        <div id="blog-pagination"
            class="hidden flex-wrap items-center justify-center gap-2">

            <button type="button"
                data-page="prev"
                aria-label="Previous page"
                class="blog-page-btn w-10 h-10 rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#F36B38] hover:text-[#F36B38] transition">

                <i class="fa-solid fa-chevron-left text-xs"></i>

            </button>

            <div id="blog-page-numbers"
                class="flex items-center gap-2">
            </div>

            <button type="button"
                data-page="next"
                aria-label="Next page"
                class="blog-page-btn w-10 h-10 rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#F36B38] hover:text-[#F36B38] transition">

                <i class="fa-solid fa-chevron-right text-xs"></i>

            </button>

        </div>

    </section>

</div>

@endsection


@section('javascript')
<script>
$(document).ready(function () {

    // =====================================
    // ELEMENTS AND SETTINGS
    // =====================================

    const $articles = $('.blog-article-card');
    const $heroSearch = $('#blog-search');
    const $sidebarSearch = $('#sidebar-blog-search');

    let activeCategory = 'All';
    let currentSearch = '';
    let currentPage = 1;

    const articlesPerPage = 4;


    // =====================================
    // FILTER AND DISPLAY ARTICLES
    // =====================================

    function filterArticles() {

        let matchingArticles = [];

        $articles.each(function () {

            const $article = $(this);

            const category = $article.attr('data-category');
            const searchText = $article.attr('data-search');

            const categoryMatch =
                activeCategory === 'All' || category === activeCategory;

            const searchMatch =
                !currentSearch || searchText.includes(currentSearch);

            if (categoryMatch && searchMatch) {
                matchingArticles.push(this);
            }

        });

        const totalArticles = matchingArticles.length;

        const totalPages = Math.ceil(totalArticles / articlesPerPage);

        currentPage = Math.max(1, Math.min(currentPage, totalPages || 1));

        // Hide all articles first
        $articles.attr('hidden', true);

        // Calculate current page items
        const start = (currentPage - 1) * articlesPerPage;
        const end = start + articlesPerPage;

        matchingArticles.slice(start, end).forEach(function (article) {
            $(article).removeAttr('hidden');
        });

        // Results count
        $('#blog-results-count').text(
            totalArticles + (totalArticles === 1 ? ' Article' : ' Articles')
        );

        // No results
        $('#blog-no-results').toggleClass('hidden', totalArticles !== 0);

        // Pagination
        renderPagination(totalPages);

    }


    // =====================================
    // DYNAMIC PAGINATION
    // =====================================

    function renderPagination(totalPages) {

        const $pagination = $('#blog-pagination');
        const $numbers = $('#blog-page-numbers');

        $numbers.empty();

        if (totalPages <= 1) {
            $pagination.addClass('hidden').removeClass('flex');
            return;
        }

        $pagination.removeClass('hidden').addClass('flex');

        // Previous button
        $('[data-page="prev"]').prop('disabled', currentPage === 1);

        // Number buttons
        for (let page = 1; page <= totalPages; page++) {

            const $button = $('<button>', {
                type: 'button',
                class: 'blog-page-btn w-10 h-10 rounded-lg border text-xs font-bold transition',
                text: page,
                'data-page': page
            });

            if (page === currentPage) {
                $button.addClass('active border-[#F36B38] bg-[#F36B38] text-white');
            } else {
                $button.addClass('border-gray-200 bg-white text-[#14243A] hover:border-[#F36B38] hover:text-[#F36B38]');
            }

            $numbers.append($button);

        }

        // Next button
        $('[data-page="next"]').prop('disabled', currentPage === totalPages);

    }


    // =====================================
    // HERO SEARCH
    // =====================================

    $heroSearch.on('input', function () {

        currentSearch = $(this).val().trim().toLowerCase();

        $sidebarSearch.val($(this).val());

        currentPage = 1;

        filterArticles();

    });


    // =====================================
    // SIDEBAR SEARCH
    // =====================================

    $sidebarSearch.on('input', function () {

        currentSearch = $(this).val().trim().toLowerCase();

        $heroSearch.val($(this).val());

        currentPage = 1;

        filterArticles();

    });


    // Search button
    $('#blog-search-btn').on('click', function () {

        currentSearch = $heroSearch.val().trim().toLowerCase();

        currentPage = 1;

        filterArticles();

        $('html, body').animate({
            scrollTop: $('#blog-articles-grid').offset().top - 120
        }, 400);

    });


    // =====================================
    // CATEGORY FILTERING
    // =====================================

    $('.blog-category-btn, .sidebar-category').on('click', function () {

        activeCategory = $(this).attr('data-category');

        // Update active category button
        $('.blog-category-btn').removeClass('active');

        $('.blog-category-btn[data-category="' + activeCategory + '"]')
            .addClass('active');

        currentPage = 1;

        filterArticles();

        $('html, body').animate({
            scrollTop: $('#blog-articles-grid').offset().top - 120
        }, 400);

    });


    // =====================================
    // PAGINATION CLICK
    // =====================================

    $('#blog-pagination').on('click', '.blog-page-btn', function () {

        const page = $(this).attr('data-page');

        if (page === 'next') {
            currentPage++;
        } else if (page === 'prev') {
            currentPage--;
        } else {
            currentPage = Number(page);
        }

        filterArticles();

        $('html, body').animate({
            scrollTop: $('#blog-articles-grid').offset().top - 120
        }, 300);

    });


    // =====================================
    // RESET FILTERS
    // =====================================

    $('#blog-reset-filters').on('click', function () {

        activeCategory = 'All';
        currentSearch = '';
        currentPage = 1;

        $heroSearch.val('');
        $sidebarSearch.val('');

        $('.blog-category-btn').removeClass('active');

        $('.blog-category-btn[data-category="All"]')
            .addClass('active');

        filterArticles();

    });


    // =====================================
    // NEWSLETTER FRONTEND DEMO
    // =====================================

    $('#blog-newsletter-form').on('submit', function (event) {

        event.preventDefault();

        const email = $('#blog-newsletter-email').val().trim();

        if (!email) {
            return;
        }

        $('#blog-newsletter-message')
            .removeClass('hidden')
            .text('Thank you for your interest! Newsletter integration will be available soon.');

        this.reset();

    });


    // =====================================
    // INITIAL LOAD
    // =====================================

    filterArticles();

});
</script>
@endsection
