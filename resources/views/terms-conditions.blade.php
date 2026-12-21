
@extends('layouts.master')

@section('title', 'Terms & Conditions | ZIL Connexion')

@section('css')
<style>
    .terms-hero {
        background:
            linear-gradient(90deg, rgba(20, 36, 58, .94), rgba(20, 36, 58, .76)),
            url('{{ asset('assets/images/home-banner2.webp') }}') center/cover no-repeat;
    }

    .terms-sidebar {
        position: sticky;
        top: 110px;
    }

    .terms-nav a {
        display: block;
        padding: 11px 15px;
        border-left: 3px solid transparent;
        color: #64748b;
        font-size: 14px;
        transition: all .25s ease;
    }

    .terms-nav a:hover,
    .terms-nav a.active {
        color: #14243A;
        background: #f1f5f9;
        border-left-color: #F36B38;
        font-weight: 600;
    }

    .terms-section {
        scroll-margin-top: 110px;
    }

    .terms-content h2 {
        color: #14243A;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .terms-content p,
    .terms-content li {
        color: #64748b;
        font-size: 14px;
        line-height: 1.9;
    }

    .terms-content ul,
    .terms-content ol {
        padding-left: 22px;
        margin-top: 12px;
    }

    .terms-content ul {
        list-style: disc;
    }

    .terms-content ol {
        list-style: decimal;
    }

    .terms-content li {
        padding-left: 4px;
        margin-bottom: 7px;
    }

    .terms-content strong {
        color: #334155;
        font-weight: 600;
    }

    @media (max-width: 767px) {
        .terms-content h2 {
            font-size: 20px;
        }

        .terms-sidebar {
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
            <a href="{{ route('home') }}"
               class="text-gray-500 hover:text-[#F36B38]">
                Home
            </a>

            <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>

            <span class="text-[#14243A] font-semibold">
                Terms & Conditions
            </span>
        </div>
    </div>
</section>

{{-- Hero --}}
<section class="terms-hero py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-5 text-center">

        <span class="inline-flex items-center gap-2 text-orange-400 text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fa-solid fa-file-contract"></i>
            Website Guidelines
        </span>

        <h1 class="text-white text-3xl md:text-5xl font-bold mb-5">
            Terms & Conditions
        </h1>

        <p class="text-gray-200 max-w-2xl mx-auto text-sm md:text-base leading-7">
            Please review the terms governing your access to and use of
            the ZIL Connexion website and services.
        </p>
    </div>
</section>

{{-- Main Content --}}
<section class="bg-[#F8F9FB] py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-5">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            {{-- Sidebar --}}
            <aside class="lg:col-span-3">
                <div class="terms-sidebar bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <h3 class="text-[#14243A] font-bold text-lg mb-4">
                        Terms Contents
                    </h3>

                    <nav class="terms-nav space-y-1" id="termsNavigation">
                        <a href="#introduction" class="active">Introduction</a>
                        <a href="#acceptance">Acceptance of Terms</a>
                        <a href="#eligibility">Eligibility & Accounts</a>
                        <a href="#website-use">Website Use</a>
                        <a href="#products">Products & Information</a>
                        <a href="#orders">Orders & Payments</a>
                        <a href="#shipping">Shipping & Delivery</a>
                        <a href="#returns">Returns & Refunds</a>
                        <a href="#intellectual-property">Intellectual Property</a>
                        <a href="#user-content">User Submissions</a>
                        <a href="#third-party">Third-Party Links</a>
                        <a href="#liability">Limitation of Liability</a>
                        <a href="#indemnification">Indemnification</a>
                        <a href="#termination">Termination</a>
                        <a href="#privacy">Privacy</a>
                        <a href="#governing-law">Governing Law</a>
                        <a href="#changes">Changes to Terms</a>
                        <a href="#contact">Contact Information</a>
                    </nav>

                    <div class="mt-6 bg-[#F8F9FB] rounded-lg p-4">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-headset text-[#F36B38]"></i>
                        </div>

                        <h4 class="text-[#14243A] font-semibold mb-2">
                            Have Questions?
                        </h4>

                        <p class="text-gray-500 text-xs leading-6 mb-3">
                            Contact our team if you need clarification about these terms.
                        </p>

                        <a href="{{ route('contact') }}"
                           class="text-[#F36B38] text-sm font-semibold hover:text-[#DF5728]">
                            Contact Us
                            <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Terms Content --}}
            <main class="lg:col-span-9">
                <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-10 shadow-sm terms-content">

                    {{-- Introduction --}}
                    <div id="introduction" class="terms-section mb-10">
                        <span class="text-[#F36B38] text-xs font-bold uppercase tracking-wider">
                            Legal Information
                        </span>

                        <h2 class="mt-2">1. Introduction</h2>

                        <p>
                            Welcome to ZIL Connexion. These Terms & Conditions
                            govern your access to and use of our website,
                            products and related services.
                        </p>

                        <p class="mt-3">
                            By browsing our website, creating an account or
                            placing an order, you agree to comply with these
                            terms and any applicable policies referenced here.
                        </p>

                        <p class="mt-3">
                            Please read these terms carefully before using
                            our website or purchasing any products.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Acceptance --}}
                    <div id="acceptance" class="terms-section mb-10">
                        <h2>2. Acceptance of Terms</h2>

                        <p>
                            By accessing or using this website, you acknowledge
                            that you have read and understood these Terms &
                            Conditions and agree to be bound by them.
                        </p>

                        <p class="mt-3">
                            If you do not agree with any part of these terms,
                            please discontinue use of the website.
                        </p>

                        <p class="mt-3">
                            Additional terms may apply to particular products,
                            services, promotions or transactions. Where
                            applicable, those terms will be communicated
                            separately.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Eligibility --}}
                    <div id="eligibility" class="terms-section mb-10">
                        <h2>3. Eligibility & User Accounts</h2>

                        <p>
                            Certain features of our website may require you
                            to create an account or provide personal information.
                        </p>

                        <ul>
                            <li>You must provide accurate and complete information when registering.</li>
                            <li>You are responsible for maintaining the confidentiality of your login credentials.</li>
                            <li>You should notify us if you suspect unauthorised access to your account.</li>
                            <li>You are responsible for activities carried out through your account, subject to applicable law.</li>
                            <li>You must not create accounts using misleading or false information.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Website Use --}}
                    <div id="website-use" class="terms-section mb-10">
                        <h2>4. Acceptable Website Use</h2>

                        <p>
                            You agree to use this website only for lawful
                            purposes and in a manner that does not interfere
                            with the rights of others or the operation of
                            our services.
                        </p>

                        <p class="mt-3">You must not:</p>

                        <ul>
                            <li>Use the website for fraudulent or unlawful activities.</li>
                            <li>Attempt to gain unauthorised access to our systems or accounts.</li>
                            <li>Introduce malicious code, viruses or harmful software.</li>
                            <li>Copy, scrape or extract website content through unauthorised methods.</li>
                            <li>Interfere with website security, availability or functionality.</li>
                            <li>Misuse our contact forms, communication channels or services.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Products --}}
                    <div id="products" class="terms-section mb-10">
                        <h2>5. Products & Website Information</h2>

                        <p>
                            We make reasonable efforts to display product
                            descriptions, specifications, photographs and
                            pricing information accurately.
                        </p>

                        <p class="mt-3">
                            However, display settings, photography, supplier
                            updates or other factors may result in minor
                            differences between website information and
                            the actual product.
                        </p>

                        <ul>
                            <li>Product availability may change without prior notice.</li>
                            <li>Descriptions and specifications should be reviewed before placing an order.</li>
                            <li>Images are provided for product identification and illustration.</li>
                            <li>We reserve the right to correct genuine listing or pricing errors, subject to applicable law.</li>
                        </ul>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Orders --}}
                    <div id="orders" class="terms-section mb-10">
                        <h2>6. Orders & Payments</h2>

                        <p>
                            When you place an order through our website,
                            you are submitting a purchase request for the
                            selected products.
                        </p>

                        <ul>
                            <li>Orders are subject to availability and confirmation.</li>
                            <li>You must provide accurate billing, delivery and contact details.</li>
                            <li>Applicable prices, taxes, shipping charges and payment terms will be shown or communicated during the purchase process.</li>
                            <li>Payment must be completed through the available payment methods and applicable terms.</li>
                            <li>Order confirmation does not remove the possibility of resolving genuine pricing, availability or processing errors.</li>
                        </ul>

                        <p class="mt-3">
                            If an issue arises with your order, our team may
                            contact you using the information provided during
                            checkout.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Shipping --}}
                    <div id="shipping" class="terms-section mb-10">
                        <h2>7. Shipping & Delivery</h2>

                        <p>
                            Orders are processed and delivered according to
                            the applicable shipping arrangements and delivery
                            information provided at the time of purchase.
                        </p>

                        <p class="mt-3">
                            Estimated delivery timelines are indicative and
                            may be affected by location, logistics providers,
                            customs procedures, weather or other circumstances
                            outside our reasonable control.
                        </p>

                        <p class="mt-3">
                            For additional information, please review our
                            <a href="{{ route('shipping.policy') }}"
                               class="text-[#F36B38] font-semibold hover:underline">
                                Shipping & Delivery Policy
                            </a>.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Returns --}}
                    <div id="returns" class="terms-section mb-10">
                        <h2>8. Returns, Replacements & Refunds</h2>

                        <p>
                            Return, replacement, cancellation and refund
                            requests are handled according to the applicable
                            product and purchase conditions.
                        </p>

                        <p class="mt-3">
                            Customers should review our
                            <a href="{{ route('return.refund.policy') }}"
                               class="text-[#F36B38] font-semibold hover:underline">
                                Return & Refund Policy
                            </a>
                            before submitting a request.
                        </p>

                        <p class="mt-3">
                            Any approved refund or replacement will be
                            processed according to the relevant terms
                            and applicable laws.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Intellectual Property --}}
                    <div id="intellectual-property" class="terms-section mb-10">
                        <h2>9. Intellectual Property</h2>

                        <p>
                            Unless otherwise stated, the content available
                            on this website, including text, graphics,
                            photographs, logos, icons, designs and other
                            materials, is owned by or licensed to
                            ZIL Connexion.
                        </p>

                        <p class="mt-3">
                            You may access and use this content for personal
                            or legitimate purchasing purposes.
                        </p>

                        <p class="mt-3">
                            You must not reproduce, distribute, modify,
                            publish or commercially exploit website content
                            without prior written permission, except where
                            permitted by applicable law.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- User Submissions --}}
                    <div id="user-content" class="terms-section mb-10">
                        <h2>10. User Submissions & Communications</h2>

                        <p>
                            When you submit reviews, enquiries, feedback,
                            photographs or other information through our
                            website, you are responsible for ensuring that
                            the material is lawful and accurate.
                        </p>

                        <ul>
                            <li>Do not submit misleading, abusive or unlawful content.</li>
                            <li>Do not share another person's private information without permission.</li>
                            <li>Do not submit content that infringes third-party rights.</li>
                            <li>We may review or remove content where reasonably necessary and permitted by law.</li>
                        </ul>

                        <p class="mt-3">
                            Any permitted use of submitted content will be
                            subject to applicable law and our Privacy Policy.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Third Party --}}
                    <div id="third-party" class="terms-section mb-10">
                        <h2>11. Third-Party Links & Services</h2>

                        <p>
                            Our website may contain links to external
                            websites, payment providers, delivery services
                            or other third-party platforms.
                        </p>

                        <p class="mt-3">
                            These services may operate under their own
                            terms and privacy policies. We encourage you
                            to review those policies before using
                            third-party services.
                        </p>

                        <p class="mt-3">
                            We are not responsible for the content,
                            availability or practices of external
                            websites, except where liability cannot
                            lawfully be excluded.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Liability --}}
                    <div id="liability" class="terms-section mb-10">
                        <h2>12. Limitation of Liability</h2>

                        <p>
                            To the extent permitted by applicable law,
                            ZIL Connexion will not be liable for indirect,
                            incidental or consequential losses arising
                            from the use of this website or temporary
                            service interruptions.
                        </p>

                        <p class="mt-3">
                            Nothing in these terms excludes or limits
                            liability that cannot legally be excluded
                            or limited, including any mandatory consumer
                            rights or statutory protections.
                        </p>

                        <p class="mt-3">
                            Users remain responsible for maintaining
                            appropriate security when accessing
                            the website and their accounts.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Indemnification --}}
                    <div id="indemnification" class="terms-section mb-10">
                        <h2>13. Indemnification</h2>

                        <p>
                            To the extent permitted by applicable law,
                            you may be responsible for losses or claims
                            arising directly from your unlawful use
                            of the website, violation of these terms
                            or infringement of another person's rights.
                        </p>

                        <p class="mt-3">
                            This provision does not affect any rights
                            or protections that cannot legally be
                            restricted or excluded.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Termination --}}
                    <div id="termination" class="terms-section mb-10">
                        <h2>14. Suspension & Termination</h2>

                        <p>
                            We may restrict, suspend or discontinue
                            access to certain website features where
                            reasonably necessary for security,
                            maintenance, legal compliance or
                            prevention of misuse.
                        </p>

                        <p class="mt-3">
                            Where appropriate and legally required,
                            we will provide relevant information
                            about the action taken.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Privacy --}}
                    <div id="privacy" class="terms-section mb-10">
                        <h2>15. Privacy & Personal Information</h2>

                        <p>
                            We may collect and process personal
                            information when you browse our website,
                            create an account, place an order or
                            contact our team.
                        </p>

                        <p class="mt-3">
                            Personal information is handled according
                            to applicable data protection laws and
                            the privacy information made available
                            by ZIL Connexion.
                        </p>

                        <p class="mt-3">
                            Please review our Privacy Policy for
                            further information about data collection,
                            use, storage and relevant rights.
                        </p>

                        <p class="mt-3 text-sm text-gray-400">
                            A dedicated Privacy Policy page should
                            be published and linked here before launch.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Governing Law --}}
                    <div id="governing-law" class="terms-section mb-10">
                        <h2>16. Governing Law & Disputes</h2>

                        <p>
                            These terms and any disputes arising from
                            website use or transactions will be
                            governed by the laws applicable to the
                            relevant business and transaction,
                            subject to mandatory legal protections.
                        </p>

                        <p class="mt-3">
                            Where possible, we encourage customers
                            to contact our support team first so
                            that concerns can be discussed and
                            resolved constructively.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Changes --}}
                    <div id="changes" class="terms-section mb-10">
                        <h2>17. Changes to These Terms</h2>

                        <p>
                            We may update these Terms & Conditions
                            from time to time to reflect changes
                            in our services, business operations
                            or applicable legal requirements.
                        </p>

                        <p class="mt-3">
                            Updated terms will be published on
                            this page. The revised version will
                            apply from its stated effective date,
                            subject to applicable law.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Contact --}}
                    <div id="contact" class="terms-section">
                        <h2>18. Contact Information</h2>

                        <p>
                            If you have questions about these
                            Terms & Conditions or need assistance
                            with a website-related concern,
                            please contact our team.
                        </p>

                        <div class="mt-6 rounded-xl bg-[#14243A] p-6 md:p-8 text-white">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                                <div>
                                    <h3 class="text-xl font-bold mb-2">
                                        We're Here to Help
                                    </h3>

                                    <p class="text-gray-300 text-sm leading-6">
                                        Send us your enquiry and
                                        our team will guide you
                                        to the appropriate support.
                                    </p>
                                </div>

                                <a href="{{ route('contact') }}"
                                   class="inline-flex items-center justify-center gap-2 bg-[#F36B38] hover:bg-[#DF5728] text-white font-semibold text-sm px-6 py-3 rounded-lg transition shrink-0">
                                    Contact Us
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Disclaimer --}}
                    <div class="mt-10 pt-6 border-t border-gray-100">
                        <p class="text-xs text-gray-400">
                            This is a general draft for website presentation
                            and should be reviewed and approved by the
                            business before publication.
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
        const navLinks = document.querySelectorAll('#termsNavigation a');
        const sections = document.querySelectorAll('.terms-section');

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
