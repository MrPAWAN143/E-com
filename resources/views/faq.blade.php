
@extends('layouts.master')

@section('title', 'Frequently Asked Questions | ZIL Connexion')

@section('css')
<style>
    .faq-hero {
        background:
            linear-gradient(110deg, rgba(20,36,58,.97), rgba(20,36,58,.88)),
            url('/assets/images/home-banner2.webp') center/cover;
    }

    .faq-category {
        transition: all .25s ease;
        white-space: nowrap;
    }

    .faq-category.active {
        background: #14243A;
        color: #fff;
        border-color: #14243A;
    }

    .faq-category:not(.active):hover {
        border-color: #F36B38;
        color: #F36B38;
    }

    .faq-item {
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .faq-item.open {
        border-color: #F36B38;
        box-shadow: 0 8px 25px rgba(20,36,58,.05);
    }

    .faq-question {
        cursor: pointer;
        width: 100%;
        text-align: left;
    }

    .faq-icon {
        transition: transform .25s ease, background .25s ease;
    }

    .faq-item.open .faq-icon {
        transform: rotate(45deg);
        background: #F36B38;
        color: white;
    }

    .faq-answer {
        display: none;
    }

    .faq-item.open .faq-answer {
        display: block;
    }

    .faq-search:focus {
        border-color: #F36B38;
        box-shadow: 0 0 0 3px rgba(243,107,56,.12);
        outline: none;
    }
</style>
@endsection

@section('content')

<!-- Breadcrumb -->
<section class="bg-[#F8F9FB] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-[#F36B38]">Home</a>
            <i class="fas fa-chevron-right text-[9px]"></i>
            <span class="font-semibold text-[#14243A]">FAQs</span>
        </nav>
    </div>
</section>

<!-- FAQ Hero -->
<section class="faq-hero py-16 md:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">

        <span class="inline-flex items-center gap-2 text-[#F36B38] text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fas fa-circle-question"></i>
            Help Center
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
            How Can We Help You?
        </h1>

        <p class="text-gray-300 mt-4 max-w-2xl mx-auto text-sm sm:text-base leading-7">
            Find answers to common questions about orders, payments,
            shipping, returns and our services.
        </p>

        <div class="relative max-w-2xl mx-auto mt-9">
            <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>

            <input
                type="search"
                id="faq-search"
                placeholder="Search for a question..."
                class="faq-search w-full bg-white rounded-xl py-4 pl-12 pr-5 text-sm text-[#14243A] border border-transparent shadow-xl"
            >
        </div>

        <p class="text-gray-400 text-xs mt-4">
            Browse our frequently asked questions or search for a specific topic.
        </p>
    </div>
</section>

<!-- FAQ Main Section -->
<section class="bg-[#F8F9FB] py-14 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10">
            <span class="text-[#F36B38] text-xs font-bold uppercase tracking-[2px]">
                Knowledge Base
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#14243A] mt-3">
                Frequently Asked Questions
            </h2>
            <p class="text-gray-500 text-sm mt-3">
                Select a category to find the information you need.
            </p>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-3 mb-10" id="faq-categories">

            <button type="button" class="faq-category active border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold" data-category="all">
                All Questions
            </button>

            <button type="button" class="faq-category bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-600" data-category="orders">
                <i class="fas fa-box mr-2"></i>Orders
            </button>

            <button type="button" class="faq-category bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-600" data-category="payments">
                <i class="fas fa-credit-card mr-2"></i>Payments
            </button>

            <button type="button" class="faq-category bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-600" data-category="shipping">
                <i class="fas fa-truck mr-2"></i>Shipping
            </button>

            <button type="button" class="faq-category bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-600" data-category="returns">
                <i class="fas fa-rotate-left mr-2"></i>Returns
            </button>

            <button type="button" class="faq-category bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-600" data-category="account">
                <i class="fas fa-user mr-2"></i>Account
            </button>

        </div>

        <!-- FAQ Content -->
        <div class="max-w-4xl mx-auto">

            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-[#14243A]">Questions & Answers</h3>
                <span id="faq-count" class="text-xs text-gray-400">15 questions</span>
            </div>

            <div id="faq-list" class="space-y-4">

                <!-- Orders -->
                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="orders">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            How can I place an order on ZIL Connexion?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Browse our product catalogue, select the products you need,
                            add them to your cart and proceed to checkout. Enter your
                            delivery details and choose an available payment method to
                            complete your order.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="orders">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            How can I check my order status?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Visit our <a href="{{ route('order.tracking') }}" class="text-[#F36B38] font-semibold hover:underline">Order Tracking</a>
                            page and enter your order number to view the available
                            shipment information.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="orders">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            Can I modify or cancel my order?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Order changes and cancellations depend on the current
                            processing status. Please contact our support team as
                            soon as possible if you need assistance with an order.
                        </p>
                    </div>
                </div>

                <!-- Payments -->
                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="payments">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            Which payment methods are available?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Available payment options are displayed during checkout.
                            These may include cash on delivery or bank transfer,
                            depending on the options enabled for your order.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="payments">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            Is it safe to make payments on the website?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Always use the payment methods and instructions shown
                            during checkout. Never share your banking passwords,
                            OTPs or sensitive payment credentials with anyone.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="payments">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            What should I do if my payment fails?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Check your payment details and bank transaction status.
                            If money has been deducted but your order is not confirmed,
                            contact our support team with the transaction details.
                        </p>
                    </div>
                </div>

                <!-- Shipping -->
                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="shipping">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            How long does delivery take?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Delivery timelines depend on the product, destination
                            and selected shipping method. Please refer to the
                            delivery estimate provided during the ordering process.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="shipping">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            Do you offer international shipping?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Shipping availability depends on the destination,
                            product and applicable delivery arrangements.
                            Please contact our team to confirm international
                            shipping availability for your requirements.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="shipping">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            What if my delivery is delayed?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Check your order tracking information for the latest
                            available updates. If the shipment has not progressed
                            as expected, contact our support team for assistance.
                        </p>
                    </div>
                </div>

                <!-- Returns -->
                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="returns">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            What is your return policy?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Return eligibility depends on the product category
                            and the applicable return conditions. Please contact
                            our support team before sending any item back.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="returns">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            What if I receive a damaged or incorrect product?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Contact our support team with your order number,
                            a description of the issue and clear photographs
                            of the product and packaging, where possible.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="returns">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            How long do refunds take?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Refund processing depends on the approved return
                            and the payment method. Our support team can provide
                            further information once your request has been reviewed.
                        </p>
                    </div>
                </div>

                <!-- Account -->
                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="account">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            Do I need an account to place an order?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Account requirements depend on the checkout options
                            enabled on the website. Creating an account can help
                            you manage your profile and access your order information.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="account">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            I forgot my password. How can I reset it?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Go to the login page and use the password recovery
                            option, if available. Follow the instructions to
                            reset your account password.
                        </p>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-100 rounded-xl overflow-hidden" data-category="account">
                    <button type="button" class="faq-question flex items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-[#14243A] text-sm sm:text-base">
                            How can I contact customer support?
                        </span>
                        <span class="faq-icon w-8 h-8 shrink-0 rounded-full bg-gray-100 text-[#14243A] flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-answer px-5 sm:px-6 pb-6">
                        <p class="text-sm text-gray-500 leading-7">
                            Visit our Contact Us page and submit your enquiry.
                            Include your order number where relevant so our team
                            can better understand your request.
                        </p>
                    </div>
                </div>

            </div>

            <!-- No Results -->
            <div id="faq-no-results" class="hidden bg-white border border-gray-100 rounded-2xl p-10 text-center mt-5">
                <div class="w-14 h-14 rounded-full bg-orange-50 text-[#F36B38] flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-[#14243A]">No Questions Found</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Try a different search term or select another category.
                </p>
                <button type="button" id="faq-reset" class="mt-5 text-sm font-semibold text-[#F36B38] hover:underline">
                    Clear Search
                </button>
            </div>

        </div>
    </div>
</section>

<!-- Contact Support CTA -->
<section class="bg-white py-16 md:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        <div class="bg-[#14243A] rounded-3xl p-8 sm:p-12 text-center relative overflow-hidden">

            <div class="absolute -top-20 -right-16 w-64 h-64 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-28 -left-10 w-72 h-72 bg-[#F36B38]/10 rounded-full"></div>

            <div class="relative z-10">
                <div class="w-16 h-16 bg-[#F36B38] rounded-2xl flex items-center justify-center mx-auto mb-6 text-white">
                    <i class="fas fa-headset text-2xl"></i>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-white">
                    Still Have Questions?
                </h2>

                <p class="text-gray-300 text-sm sm:text-base max-w-xl mx-auto mt-4 leading-7">
                    Can't find the answer you're looking for?
                    Get in touch with our team and we'll be happy to assist you.
                </p>

                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold px-8 py-3.5 rounded-xl mt-8 transition">
                    Contact Our Team
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>

@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('faq-search');
    const categoryButtons = document.querySelectorAll('.faq-category');
    const faqItems = document.querySelectorAll('.faq-item');
    const faqCount = document.getElementById('faq-count');
    const noResults = document.getElementById('faq-no-results');
    const resetButton = document.getElementById('faq-reset');

    let activeCategory = 'all';

    // Accordion functionality
    faqItems.forEach(function (item) {

        const question = item.querySelector('.faq-question');

        question.addEventListener('click', function () {

            const wasOpen = item.classList.contains('open');

            // Close all other questions
            faqItems.forEach(function (faq) {
                faq.classList.remove('open');
            });

            // Toggle selected question
            if (!wasOpen) {
                item.classList.add('open');
            }
        });
    });

    // Filter questions
    function filterFAQs() {

        const searchTerm = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        faqItems.forEach(function (item) {

            const category = item.dataset.category;
            const content = item.textContent.toLowerCase();

            const matchesCategory =
                activeCategory === 'all' || category === activeCategory;

            const matchesSearch =
                content.includes(searchTerm);

            const shouldShow = matchesCategory && matchesSearch;

            item.classList.toggle('hidden', !shouldShow);

            if (!shouldShow) {
                item.classList.remove('open');
            }

            if (shouldShow) {
                visibleCount++;
            }
        });

        faqCount.textContent = visibleCount + ' questions';

        noResults.classList.toggle('hidden', visibleCount !== 0);
    }

    // Category button events
    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            categoryButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            activeCategory = button.dataset.category;

            filterFAQs();
        });
    });

    // Live search
    searchInput.addEventListener('input', filterFAQs);

    // Reset search and category
    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        activeCategory = 'all';

        categoryButtons.forEach(function (button) {
            button.classList.toggle(
                'active',
                button.dataset.category === 'all'
            );
        });

        filterFAQs();
    });

});
</script>
@endsection
