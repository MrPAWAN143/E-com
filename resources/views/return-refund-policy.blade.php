
@extends('layouts.master')

@section('title', 'Return & Refund Policy | ZIL Connexion')

@section('css')
<style>
    .policy-hero {
        background:
            linear-gradient(90deg, rgba(20, 36, 58, .94), rgba(20, 36, 58, .76)),
            url('{{ asset('assets/images/home-banner2.webp') }}') center/cover no-repeat;
    }

    .policy-sidebar {
        position: sticky;
        top: 110px;
    }

    .policy-nav a {
        display: block;
        padding: 11px 15px;
        border-left: 3px solid transparent;
        color: #64748b;
        font-size: 14px;
        transition: all .25s ease;
    }

    .policy-nav a:hover,
    .policy-nav a.active {
        color: #14243A;
        background: #f1f5f9;
        border-left-color: #F36B38;
        font-weight: 600;
    }

    .policy-section {
        scroll-margin-top: 110px;
    }

    .policy-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .policy-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(20, 36, 58, .07);
    }

    .policy-content h2 {
        color: #14243A;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .policy-content p,
    .policy-content li {
        color: #64748b;
        font-size: 14px;
        line-height: 1.9;
    }

    .policy-content ul {
        list-style: disc;
        padding-left: 22px;
        margin-top: 12px;
    }

    .policy-content li {
        padding-left: 4px;
        margin-bottom: 7px;
    }

    .policy-content strong {
        color: #334155;
        font-weight: 600;
    }

    @media (max-width: 767px) {
        .policy-content h2 {
            font-size: 20px;
        }

        .policy-sidebar {
            position: static;
        }
    }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<section class="bg-[#F8F9FB] border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-5 py-4">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-[#F36B38]">
                Home
            </a>
            <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
            <span class="text-[#14243A] font-semibold">Return & Refund Policy</span>
        </div>
    </div>
</section>

{{-- Hero --}}
<section class="policy-hero py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-5 text-center">
        <span class="inline-flex items-center gap-2 text-orange-400 text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fa-solid fa-rotate-left"></i>
            Customer Support
        </span>

        <h1 class="text-white text-3xl md:text-5xl font-bold mb-5">
            Return & Refund Policy
        </h1>

        <p class="text-gray-200 max-w-2xl mx-auto text-sm md:text-base leading-7">
            Your satisfaction matters to us. Learn about our return,
            replacement and refund request process.
        </p>
    </div>
</section>

{{-- Main Content --}}
<section class="bg-[#F8F9FB] py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-5">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            {{-- Sidebar --}}
            <aside class="lg:col-span-3">
                <div class="policy-sidebar bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <h3 class="text-[#14243A] font-bold text-lg mb-4">
                        Policy Contents
                    </h3>

                    <nav class="policy-nav space-y-1" id="policyNavigation">
                        <a href="#overview" class="active">Overview</a>
                        <a href="#eligibility">Return Eligibility</a>
                        <a href="#non-returnable">Non-Returnable Items</a>
                        <a href="#request">How to Request a Return</a>
                        <a href="#inspection">Inspection & Approval</a>
                        <a href="#refunds">Refund Process</a>
                        <a href="#exchanges">Exchanges & Replacements</a>
                        <a href="#damaged">Damaged or Incorrect Items</a>
                        <a href="#cancellation">Order Cancellation</a>
                        <a href="#contact">Contact & Support</a>
                    </nav>

                    <div class="mt-6 bg-[#F8F9FB] rounded-lg p-4">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-headset text-[#F36B38]"></i>
                        </div>

                        <h4 class="text-[#14243A] font-semibold mb-2">
                            Need Assistance?
                        </h4>

                        <p class="text-gray-500 text-xs leading-6 mb-3">
                            Our support team can help with return and refund enquiries.
                        </p>

                        <a href="{{ route('contact') }}"
                           class="text-[#F36B38] text-sm font-semibold hover:text-[#DF5728]">
                            Contact Us
                            <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Policy Content --}}
            <main class="lg:col-span-9">
                <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-10 shadow-sm policy-content">

                    {{-- Intro --}}
                    <div id="overview" class="policy-section mb-10">
                        <span class="text-[#F36B38] text-xs font-bold uppercase tracking-wider">
                            Our Customer Policy
                        </span>

                        <h2 class="mt-2">Return & Refund Overview</h2>

                        <p>
                            At ZIL Connexion, we aim to provide a smooth and reliable
                            shopping experience. If an order does not meet your
                            expectations, you may contact our support team to discuss
                            the available return, replacement or refund options.
                        </p>

                        <p class="mt-3">
                            Return requests are subject to product condition,
                            order verification and the applicable terms confirmed
                            at the time of purchase.
                        </p>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="policy-card bg-[#F8F9FB] rounded-xl p-5 border border-gray-100">
                                <div class="w-11 h-11 rounded-lg bg-orange-100 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-box-open text-[#F36B38] text-lg"></i>
                                </div>
                                <h4 class="text-[#14243A] font-semibold mb-1">
                                    Return Assistance
                                </h4>
                                <p class="text-xs">
                                    Get support when a product or order does not meet the agreed requirements.
                                </p>
                            </div>

                            <div class="policy-card bg-[#F8F9FB] rounded-xl p-5 border border-gray-100">
                                <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-money-bill-transfer text-blue-600 text-lg"></i>
                                </div>
                                <h4 class="text-[#14243A] font-semibold mb-1">
                                    Refund Assistance
                                </h4>
                                <p class="text-xs">
                                    Our team will guide you through the applicable refund process.
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Eligibility --}}
                    <div id="eligibility" class="policy-section mb-10">
                        <h2>Return Eligibility</h2>

                        <p>
                            Before submitting a return request, please make sure
                            the following conditions are reviewed. Final eligibility
                            depends on the product category and the terms of your order.
                        </p>

                        <ul>
                            <li>The purchase should be verifiable through an order reference or invoice.</li>
                            <li>The product should be in its original condition, unless the issue relates to damage or a defect.</li>
                            <li>Original packaging, labels and included accessories should be retained where applicable.</li>
                            <li>The return request should be submitted within the applicable return period communicated for the order.</li>
                            <li>Any special product-specific return conditions must also be followed.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Non Returnable --}}
                    <div id="non-returnable" class="policy-section mb-10">
                        <h2>Non-Returnable Items</h2>

                        <p>
                            Certain products may not qualify for return or exchange
                            due to their nature, condition or specific purchase terms.
                            Depending on the product category, these may include:
                        </p>

                        <ul>
                            <li>Products made or customised specifically for a customer.</li>
                            <li>Items clearly marked as final sale or non-returnable.</li>
                            <li>Products damaged after delivery due to improper handling or use.</li>
                            <li>Items returned without required components or original packaging, where applicable.</li>
                            <li>Products excluded from returns under applicable purchase terms or regulations.</li>
                        </ul>

                        <p class="mt-4">
                            Please check the product listing or contact our team
                            before placing an order if you are unsure about return eligibility.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Return Request --}}
                    <div id="request" class="policy-section mb-10">
                        <h2>How to Request a Return</h2>

                        <p>
                            If you believe your order qualifies for a return,
                            follow the steps below to contact our support team.
                        </p>

                        <div class="mt-6 space-y-5">
                            <div class="flex gap-4">
                                <div class="w-9 h-9 shrink-0 rounded-full bg-[#14243A] text-white flex items-center justify-center font-bold text-sm">
                                    01
                                </div>
                                <div>
                                    <h4 class="text-[#14243A] font-semibold mb-1">
                                        Gather Your Order Details
                                    </h4>
                                    <p>
                                        Keep your order number, invoice and relevant product details ready.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="w-9 h-9 shrink-0 rounded-full bg-[#14243A] text-white flex items-center justify-center font-bold text-sm">
                                    02
                                </div>
                                <div>
                                    <h4 class="text-[#14243A] font-semibold mb-1">
                                        Contact Customer Support
                                    </h4>
                                    <p>
                                        Explain the reason for your request and share clear photographs
                                        if the product is damaged or incorrect.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="w-9 h-9 shrink-0 rounded-full bg-[#14243A] text-white flex items-center justify-center font-bold text-sm">
                                    03
                                </div>
                                <div>
                                    <h4 class="text-[#14243A] font-semibold mb-1">
                                        Follow Return Instructions
                                    </h4>
                                    <p>
                                        Our team will review your request and share the next steps
                                        if the return is approved.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="w-9 h-9 shrink-0 rounded-full bg-[#14243A] text-white flex items-center justify-center font-bold text-sm">
                                    04
                                </div>
                                <div>
                                    <h4 class="text-[#14243A] font-semibold mb-1">
                                        Complete the Process
                                    </h4>
                                    <p>
                                        Follow the provided instructions for product collection
                                        or shipment, where applicable.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Inspection --}}
                    <div id="inspection" class="policy-section mb-10">
                        <h2>Inspection & Approval</h2>

                        <p>
                            Once a returned product is received, it may be inspected
                            to verify its condition and confirm whether it meets
                            the applicable return requirements.
                        </p>

                        <ul>
                            <li>Our team may verify the product against the original order.</li>
                            <li>Photographs or additional information may be requested.</li>
                            <li>Approval depends on the product condition and applicable policy.</li>
                            <li>You will be informed about the outcome and the next steps.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Refunds --}}
                    <div id="refunds" class="policy-section mb-10">
                        <h2>Refund Process</h2>

                        <p>
                            If a refund is approved, the applicable amount will be
                            processed according to the payment method and the terms
                            of the original transaction.
                        </p>

                        <div class="mt-5 bg-[#FFF7F2] border border-orange-100 rounded-xl p-5">
                            <div class="flex gap-3">
                                <i class="fa-solid fa-circle-info text-[#F36B38] mt-1"></i>
                                <div>
                                    <h4 class="text-[#14243A] font-semibold mb-1">
                                        Important Refund Information
                                    </h4>
                                    <p class="text-sm">
                                        Refund eligibility, deductions, processing time
                                        and any applicable shipping charges will be
                                        communicated during the return approval process.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p class="mt-5">
                            The time taken for the refunded amount to appear in your
                            account may also depend on your bank, card issuer or payment provider.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Exchanges --}}
                    <div id="exchanges" class="policy-section mb-10">
                        <h2>Exchanges & Replacements</h2>

                        <p>
                            If you receive an incorrect, defective or otherwise
                            eligible product, you may contact our team to enquire
                            about an exchange or replacement.
                        </p>

                        <ul>
                            <li>Replacement requests are subject to product availability.</li>
                            <li>The original order and product condition may be verified.</li>
                            <li>Alternative solutions may be discussed if the same item is unavailable.</li>
                            <li>Any additional charges or shipping arrangements will be communicated beforehand.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Damaged Items --}}
                    <div id="damaged" class="policy-section mb-10">
                        <h2>Damaged or Incorrect Items</h2>

                        <p>
                            If your order arrives damaged, incomplete or different
                            from what you purchased, please contact us as soon as
                            reasonably possible.
                        </p>

                        <p class="mt-3">
                            To help us investigate, please provide:
                        </p>

                        <ul>
                            <li>Your order number or invoice.</li>
                            <li>Clear photographs of the received product.</li>
                            <li>Photographs of the outer packaging, where relevant.</li>
                            <li>A brief description of the issue.</li>
                        </ul>

                        <p class="mt-4">
                            Our team will review the information and guide you
                            through the available resolution options.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Cancellation --}}
                    <div id="cancellation" class="policy-section mb-10">
                        <h2>Order Cancellation</h2>

                        <p>
                            If you need to cancel an order, contact our support
                            team as early as possible and provide your order reference.
                        </p>

                        <p class="mt-3">
                            Cancellation requests are subject to the current order
                            status and fulfilment stage. Orders that have already
                            been dispatched, customised or processed may not be
                            eligible for cancellation.
                        </p>

                        <p class="mt-3">
                            If a cancellation is approved after payment, any
                            applicable refund will be handled according to the
                            relevant refund terms.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Contact --}}
                    <div id="contact" class="policy-section">
                        <h2>Contact & Support</h2>

                        <p>
                            Have questions about a return, refund or replacement?
                            Our team is here to help you understand the process.
                        </p>

                        <div class="mt-6 rounded-xl bg-[#14243A] p-6 md:p-8 text-white">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                                <div>
                                    <h3 class="text-xl font-bold mb-2">
                                        Need Help With Your Order?
                                    </h3>
                                    <p class="text-gray-300 text-sm leading-6">
                                        Contact our support team with your order details
                                        and we'll guide you through the next steps.
                                    </p>
                                </div>

                                <a href="{{ route('contact') }}"
                                   class="inline-flex items-center justify-center gap-2 bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold text-sm px-6 py-3 rounded-lg transition shrink-0">
                                    Contact Support
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100">
                        <p class="text-xs text-gray-400">
                            Note: This policy is a general informational draft.
                            Product-specific conditions and final return and refund
                            terms should be confirmed before publication.
                        </p>
                    </div>

                </div>
            </main>
        </div>
    </div>
</section>

@endsection

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('#policyNavigation a');
        const sections = document.querySelectorAll('.policy-section');

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(item => item.classList.remove('active'));
                this.classList.add('active');
            });
        });

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const activeId = entry.target.id;

                    navLinks.forEach(link => {
                        link.classList.toggle(
                            'active',
                            link.getAttribute('href') === '#' + activeId
                        );
                    });
                }
            });
        }, {
            rootMargin: '-20% 0px -65% 0px'
        });

        sections.forEach(section => observer.observe(section));
    });
</script>
@endsection
