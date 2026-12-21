
@extends('layouts.master')

@section('title', 'Privacy Policy | ZIL Connexion')

@section('css')
<style>
    .privacy-hero {
        background:
            linear-gradient(90deg, rgba(20, 36, 58, .94), rgba(20, 36, 58, .76)),
            url('{{ asset('assets/images/home-banner2.webp') }}') center/cover no-repeat;
    }

    .privacy-sidebar {
        position: sticky;
        top: 110px;
    }

    .privacy-nav a {
        display: block;
        padding: 11px 15px;
        border-left: 3px solid transparent;
        color: #64748b;
        font-size: 14px;
        transition: all .25s ease;
    }

    .privacy-nav a:hover,
    .privacy-nav a.active {
        color: #14243A;
        background: #f1f5f9;
        border-left-color: #F36B38;
        font-weight: 600;
    }

    .privacy-section {
        scroll-margin-top: 110px;
    }

    .privacy-content h2 {
        color: #14243A;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .privacy-content p,
    .privacy-content li {
        color: #64748b;
        font-size: 14px;
        line-height: 1.9;
    }

    .privacy-content ul {
        list-style: disc;
        padding-left: 22px;
        margin-top: 12px;
    }

    .privacy-content li {
        padding-left: 4px;
        margin-bottom: 7px;
    }

    .privacy-content strong {
        color: #334155;
        font-weight: 600;
    }

    @media (max-width: 767px) {
        .privacy-content h2 {
            font-size: 20px;
        }

        .privacy-sidebar {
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
                Privacy Policy
            </span>
        </div>
    </div>
</section>

{{-- Hero --}}
<section class="privacy-hero py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-5 text-center">

        <span class="inline-flex items-center gap-2 text-orange-400 text-sm font-semibold uppercase tracking-[2px] mb-4">
            <i class="fa-solid fa-shield-halved"></i>
            Your Privacy Matters
        </span>

        <h1 class="text-white text-3xl md:text-5xl font-bold mb-5">
            Privacy Policy
        </h1>

        <p class="text-gray-200 max-w-2xl mx-auto text-sm md:text-base leading-7">
            Learn how ZIL Connexion handles personal information
            when you visit our website, create an account or place an order.
        </p>
    </div>
</section>

{{-- Main Content --}}
<section class="bg-[#F8F9FB] py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-5">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            {{-- Sidebar --}}
            <aside class="lg:col-span-3">
                <div class="privacy-sidebar bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                    <h3 class="text-[#14243A] font-bold text-lg mb-4">
                        Policy Contents
                    </h3>

                    <nav class="privacy-nav space-y-1" id="privacyNavigation">
                        <a href="#overview" class="active">Overview</a>
                        <a href="#information">Information We Collect</a>
                        <a href="#personal-data">Personal Information</a>
                        <a href="#usage">How We Use Information</a>
                        <a href="#sharing">Sharing Information</a>
                        <a href="#cookies">Cookies & Tracking</a>
                        <a href="#payments">Payment Information</a>
                        <a href="#retention">Data Retention</a>
                        <a href="#security">Data Security</a>
                        <a href="#rights">Your Privacy Rights</a>
                        <a href="#children">Children's Privacy</a>
                        <a href="#third-party">Third-Party Websites</a>
                        <a href="#international">International Transfers</a>
                        <a href="#changes">Policy Updates</a>
                        <a href="#contact">Contact Us</a>
                    </nav>

                    <div class="mt-6 bg-[#F8F9FB] rounded-lg p-4">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-lock text-[#F36B38]"></i>
                        </div>

                        <h4 class="text-[#14243A] font-semibold mb-2">
                            Privacy Support
                        </h4>

                        <p class="text-gray-500 text-xs leading-6 mb-3">
                            Have a question about your personal information?
                            Get in touch with our team.
                        </p>

                        <a href="{{ route('contact') }}"
                           class="text-[#F36B38] text-sm font-semibold hover:text-[#DF5728]">
                            Contact Us
                            <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Privacy Content --}}
            <main class="lg:col-span-9">
                <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-10 shadow-sm privacy-content">

                    {{-- Overview --}}
                    <div id="overview" class="privacy-section mb-10">
                        <span class="text-[#F36B38] text-xs font-bold uppercase tracking-wider">
                            Data Protection
                        </span>

                        <h2 class="mt-2">1. Privacy Policy Overview</h2>

                        <p>
                            At ZIL Connexion, we respect the privacy of
                            individuals who visit our website, use our
                            services or interact with our team.
                        </p>

                        <p class="mt-3">
                            This Privacy Policy explains the types of
                            information that may be collected, how that
                            information may be used, and the choices
                            available to individuals regarding their
                            personal information.
                        </p>

                        <p class="mt-3">
                            By using our website, you acknowledge that
                            you have had the opportunity to review
                            this Privacy Policy.
                        </p>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="bg-[#F8F9FB] rounded-xl p-5 border border-gray-100">
                                <div class="w-11 h-11 rounded-lg bg-orange-100 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-user-shield text-[#F36B38] text-lg"></i>
                                </div>

                                <h4 class="text-[#14243A] font-semibold mb-1">
                                    Personal Information
                                </h4>

                                <p class="text-xs">
                                    Understand how information provided
                                    through our website may be handled.
                                </p>
                            </div>

                            <div class="bg-[#F8F9FB] rounded-xl p-5 border border-gray-100">
                                <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-shield-halved text-blue-600 text-lg"></i>
                                </div>

                                <h4 class="text-[#14243A] font-semibold mb-1">
                                    Data Protection
                                </h4>

                                <p class="text-xs">
                                    Learn about our general approach
                                    to protecting personal information.
                                </p>
                            </div>

                        </div>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Information Collection --}}
                    <div id="information" class="privacy-section mb-10">
                        <h2>2. Information We Collect</h2>

                        <p>
                            Depending on how you interact with our
                            website, we may collect different types
                            of information.
                        </p>

                        <p class="mt-3">
                            This may include:
                        </p>

                        <ul>
                            <li>Information you provide when creating an account.</li>
                            <li>Details submitted when placing an order or requesting a quotation.</li>
                            <li>Information shared through contact forms or customer support enquiries.</li>
                            <li>Transaction-related details necessary to process purchases.</li>
                            <li>Technical information such as browser type, device information and website usage data.</li>
                            <li>Communication preferences and information you voluntarily provide.</li>
                        </ul>

                        <p class="mt-4">
                            The information collected depends on the
                            features you use and the information
                            you choose to provide.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Personal Data --}}
                    <div id="personal-data" class="privacy-section mb-10">
                        <h2>3. Personal Information</h2>

                        <p>
                            Personal information is information that
                            identifies or can reasonably be associated
                            with an individual.
                        </p>

                        <p class="mt-3">
                            Depending on the interaction, this may include:
                        </p>

                        <ul>
                            <li>Name and contact details.</li>
                            <li>Email address and telephone number.</li>
                            <li>Billing and delivery addresses.</li>
                            <li>Account login information.</li>
                            <li>Order history and transaction references.</li>
                            <li>Messages, enquiries and support communications.</li>
                        </ul>

                        <p class="mt-4">
                            Please avoid submitting sensitive personal
                            information unless it is specifically
                            required for a legitimate purpose.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Usage --}}
                    <div id="usage" class="privacy-section mb-10">
                        <h2>4. How We Use Your Information</h2>

                        <p>
                            Information collected through our website
                            may be used for legitimate business,
                            operational and customer-service purposes.
                        </p>

                        <ul>
                            <li>To create and manage customer accounts.</li>
                            <li>To process orders, payments and related requests.</li>
                            <li>To arrange shipping and delivery.</li>
                            <li>To respond to questions and customer support enquiries.</li>
                            <li>To provide order updates and important service notifications.</li>
                            <li>To maintain website functionality and improve user experience.</li>
                            <li>To detect suspicious activity and protect website security.</li>
                            <li>To comply with applicable legal and regulatory obligations.</li>
                        </ul>

                        <p class="mt-4">
                            Where required, we will seek appropriate
                            consent before using personal information
                            for optional marketing communications.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Sharing --}}
                    <div id="sharing" class="privacy-section mb-10">
                        <h2>5. Sharing of Information</h2>

                        <p>
                            We do not treat personal information as
                            public information. However, certain
                            information may need to be shared with
                            service providers or other parties
                            for legitimate business purposes.
                        </p>

                        <p class="mt-3">
                            Depending on the services used, these
                            parties may include:
                        </p>

                        <ul>
                            <li>Payment processors handling transactions.</li>
                            <li>Courier and logistics providers arranging deliveries.</li>
                            <li>Website hosting and technical service providers.</li>
                            <li>Customer support and communication service providers.</li>
                            <li>Professional advisers or authorities where legally required.</li>
                        </ul>

                        <p class="mt-4">
                            Information shared with service providers
                            should be limited to what is reasonably
                            necessary for the relevant service,
                            subject to applicable law and contractual
                            safeguards.
                        </p>

                        <p class="mt-3">
                            We do not sell personal information
                            as a commercial product.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Cookies --}}
                    <div id="cookies" class="privacy-section mb-10">
                        <h2>6. Cookies & Tracking Technologies</h2>

                        <p>
                            Our website may use cookies and similar
                            technologies to support website
                            functionality and understand how visitors
                            interact with our pages.
                        </p>

                        <p class="mt-3">
                            These technologies may be used for:
                        </p>

                        <ul>
                            <li>Remembering certain website preferences.</li>
                            <li>Supporting login sessions and shopping cart functionality.</li>
                            <li>Understanding website traffic and performance.</li>
                            <li>Improving website navigation and user experience.</li>
                            <li>Supporting optional analytics or marketing tools, where enabled.</li>
                        </ul>

                        <p class="mt-4">
                            You may be able to manage cookies through
                            your browser settings. Disabling certain
                            cookies may affect the functionality
                            of some website features.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Payments --}}
                    <div id="payments" class="privacy-section mb-10">
                        <h2>7. Payment Information</h2>

                        <p>
                            When you make a purchase, payment-related
                            information may be processed by the
                            payment provider used for the transaction.
                        </p>

                        <p class="mt-3">
                            Depending on the payment method, this
                            may include transaction references,
                            payment status and other information
                            necessary to confirm and manage
                            your purchase.
                        </p>

                        <p class="mt-3">
                            We do not intend to collect or store
                            complete payment card credentials
                            through ordinary website forms.
                            Actual payment data handling depends
                            on the payment integration used.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Retention --}}
                    <div id="retention" class="privacy-section mb-10">
                        <h2>8. Data Retention</h2>

                        <p>
                            Personal information may be retained
                            for as long as reasonably necessary
                            to fulfil the purposes described
                            in this policy.
                        </p>

                        <p class="mt-3">
                            Retention periods may depend on:
                        </p>

                        <ul>
                            <li>The nature of the information collected.</li>
                            <li>The purpose for which the information was obtained.</li>
                            <li>Customer account and transaction requirements.</li>
                            <li>Applicable legal, tax and regulatory obligations.</li>
                            <li>The need to resolve disputes or enforce agreements.</li>
                        </ul>

                        <p class="mt-4">
                            When information is no longer required,
                            it should be securely deleted,
                            anonymised or otherwise handled
                            in accordance with applicable law.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Security --}}
                    <div id="security" class="privacy-section mb-10">
                        <h2>9. Data Security</h2>

                        <p>
                            We recognise the importance of protecting
                            personal information against unauthorised
                            access, loss, misuse or disclosure.
                        </p>

                        <p class="mt-3">
                            Appropriate technical and organisational
                            safeguards should be maintained according
                            to the nature of the information and
                            the services being provided.
                        </p>

                        <ul>
                            <li>Access controls for authorised personnel.</li>
                            <li>Secure website and account management practices.</li>
                            <li>Appropriate safeguards for information handled by service providers.</li>
                            <li>Reasonable procedures for responding to security incidents.</li>
                        </ul>

                        <p class="mt-4">
                            No method of electronic transmission
                            or storage can be guaranteed to be
                            completely secure.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Rights --}}
                    <div id="rights" class="privacy-section mb-10">
                        <h2>10. Your Privacy Rights</h2>

                        <p>
                            Depending on applicable data protection
                            laws and your location, you may have
                            certain rights regarding your personal
                            information.
                        </p>

                        <p class="mt-3">
                            These rights may include:
                        </p>

                        <ul>
                            <li>Requesting access to personal information held about you.</li>
                            <li>Requesting correction of inaccurate or incomplete information.</li>
                            <li>Requesting deletion where legally available.</li>
                            <li>Withdrawing consent where processing is based on consent.</li>
                            <li>Objecting to or restricting certain processing where applicable.</li>
                            <li>Requesting information about relevant data-sharing practices.</li>
                        </ul>

                        <p class="mt-4">
                            To make a privacy-related request,
                            contact us using the details provided
                            at the end of this policy. We may need
                            to verify your identity before
                            responding.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Children --}}
                    <div id="children" class="privacy-section mb-10">
                        <h2>11. Children's Privacy</h2>

                        <p>
                            Our website and services are not
                            intentionally designed to collect
                            personal information directly from
                            children without appropriate
                            authorisation or legal basis.
                        </p>

                        <p class="mt-3">
                            If you believe that a child has
                            provided personal information
                            inappropriately, please contact
                            us so that the matter can be reviewed.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Third Party --}}
                    <div id="third-party" class="privacy-section mb-10">
                        <h2>12. Third-Party Websites & Services</h2>

                        <p>
                            Our website may contain links to
                            external websites or use services
                            operated by third parties.
                        </p>

                        <p class="mt-3">
                            These third parties may have
                            separate privacy policies and
                            data-handling practices.
                        </p>

                        <p class="mt-3">
                            We recommend reviewing their
                            privacy information before
                            providing personal information
                            or using their services.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- International --}}
                    <div id="international" class="privacy-section mb-10">
                        <h2>13. International Data Transfers</h2>

                        <p>
                            Depending on the location of our
                            service providers and the systems
                            used to operate the website,
                            information may be processed
                            or stored in different locations.
                        </p>

                        <p class="mt-3">
                            Where personal information is
                            transferred across borders,
                            appropriate safeguards and
                            applicable legal requirements
                            should be followed.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Changes --}}
                    <div id="changes" class="privacy-section mb-10">
                        <h2>14. Changes to This Privacy Policy</h2>

                        <p>
                            We may update this Privacy Policy
                            when our website, services,
                            business practices or legal
                            requirements change.
                        </p>

                        <p class="mt-3">
                            Any updated version will be
                            published on this page.
                            We encourage visitors to
                            review the policy periodically.
                        </p>
                    </div>

                    <hr class="border-gray-100 my-9">

                    {{-- Contact --}}
                    <div id="contact" class="privacy-section">
                        <h2>15. Contact Us</h2>

                        <p>
                            If you have questions about
                            this Privacy Policy or wish
                            to make a request concerning
                            your personal information,
                            please contact our team.
                        </p>

                        <div class="mt-6 rounded-xl bg-[#14243A] p-6 md:p-8 text-white">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                                <div>
                                    <h3 class="text-xl font-bold mb-2">
                                        Have a Privacy Concern?
                                    </h3>

                                    <p class="text-gray-300 text-sm leading-6">
                                        Get in touch with our team
                                        for assistance with
                                        privacy-related enquiries.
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
                            This is a general draft for website
                            presentation. The final policy must
                            accurately reflect the business's
                            actual data collection, processing,
                            storage, service providers and
                            applicable legal obligations.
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
        const navLinks = document.querySelectorAll('#privacyNavigation a');
        const sections = document.querySelectorAll('.privacy-section');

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
