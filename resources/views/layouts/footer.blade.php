<!-- <div class="container m-auto py-12">
	<div class="footer-wrapper flex flex-col md:flex-row gap-20 justify-between text-text pb-7">
		<div class="f-content  flex-1">
			<h3 class="text-3xl font-semibold text-orange-accent  pb-7.5"><a href="/">Zil Connexion</a></h3>
			<p class="text-sm/7 max-w-63 text-background">We have clothes that suits your style and which you're proud to wear. From
				women to men.</p>
		</div>
		<div class="flex justify-between md:gap-4 flex-col md:flex-row flex-2">
			<div class="f-content ">
				<h3 class="pb-7.5 uppercase tracking-[4px]">Company</h3>
				<ul>
					<li class="dropdown-item"><a href="#" class="dropdown-link">About</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Features</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Works</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Career</a></li>
				</ul>
			</div>
			<div class="f-content ">
				<h3 class="pb-7.5 uppercase tracking-[4px]">Help</h3>
				<ul>
					<li class="dropdown-item"><a href="#" class="dropdown-link">customer Support</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Delivery Details</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Terms & Conditions</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Privacy Policy</a></li>
				</ul>
			</div>
			<div class="f-content ">
				<h3 class="pb-7.5 uppercase tracking-[4px]">FAQ</h3>
				<ul>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Account</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Manage Delivery </a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Orders</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Payments</a></li>
				</ul>
			</div>
			<div class="f-content ">
				<h3 class="pb-7.5 uppercase tracking-[4px]">Resources</h3>
				<ul>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Free eBook</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Development Tutorial </a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">How to-Blog</a></li>
					<li class="dropdown-item"><a href="#" class="dropdown-link">Youtube Playlist</a></li>
				</ul>
			</div>
		</div>
	</div>
	<hr class="border-gray-500">
	<div class="copyright-payments flex flex-col md:flex-row gap-4 items-center justify-between mt-5">
		<p class="text-xs text-gray-100 ">Zil Connexion &copy; 2026-2027. All right Reserved</p>
		<div class="payments_method flex items-center gap-4">
			<a href="#" class="inline-block bg-text px-2.5">
			<x-ri-visa-line  class="w-8"/>
			</a>
			<a href="#" class="inline-block bg-text px-3.5 ">
			<x-bi-paypal class="w-6 h-8" />
			</a>
			<a href="#" class="inline-block bg-text px-2.5">
			<x-ri-mastercard-fill class="w-8 h-8" />
			</a>
			<a href="#" class="inline-block px-2.5 bg-text">
			<x-ri-visa-line  class="w-8"/>
			</a>
		</div>
	</div>
</div> -->

<footer class="bg-[#14243A] text-white pt-16 pb-6">

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">

            <!-- Brand -->
            <div class="lg:col-span-2">

                <a href="/" class="inline-flex items-center gap-2 mb-5">
                    <span class="text-3xl font-extrabold tracking-tight uppercase">
                        Zil Conne<span class="text-[#F36B38]">x</span>ion
                    </span>
                </a>

                <p class="text-gray-300 text-sm leading-7 max-w-sm">
                    Your trusted destination for quality automotive parts and accessories.
                    We connect you with reliable components to keep every vehicle running smoothly.
                </p>

                <!-- Social Media -->
                <div class="flex items-center gap-3 mt-6">

                    <a href="#" aria-label="Facebook"
                       class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#F36B38] transition duration-300">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#" aria-label="Instagram"
                       class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#F36B38] transition duration-300">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#" aria-label="LinkedIn"
                       class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#F36B38] transition duration-300">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>

                    <a href="#" aria-label="YouTube"
                       class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#F36B38] transition duration-300">
                        <i class="fa-brands fa-youtube"></i>
                    </a>

                </div>
            </div>


            <!-- Quick Links -->
            <div>

                <h3 class="text-white font-semibold text-lg mb-5">
                    Quick Links
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">

                    <li>
                        <a href="/" class="hover:text-[#F36B38] transition">Home</a>
                    </li>

                    <li>
                        <a href="/about" class="hover:text-[#F36B38] transition">About Us</a>
                    </li>

                    <li>
                        <a href="{{route('product')}}" class="hover:text-[#F36B38] transition">Shop</a>
                    </li>

                    <li>
                        <a href="/contact" class="hover:text-[#F36B38] transition">Contact Us</a>
                    </li>

                    <li>
                        <a href="{{route('blog')}}" class="hover:text-[#F36B38] transition">Blogs</a>
                    </li>

                </ul>
            </div>


            <!-- Categories -->
            <div>

                <h3 class="text-white font-semibold text-lg mb-5">
                    Shop Categories
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">

                    <li>
                        <a href="#" class="hover:text-[#F36B38] transition">Engine Parts</a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-[#F36B38] transition">Brake System</a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-[#F36B38] transition">Suspension</a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-[#F36B38] transition">Electrical Parts</a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-[#F36B38] transition">Filters & Accessories</a>
                    </li>

                </ul>
            </div>


            <!-- Support -->
            <div>

                <h3 class="text-white font-semibold text-lg mb-5">
                    Customer Support
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">

                    <li>
                        <a href="{{route('contact')}}" class="hover:text-[#F36B38] transition">Help & Support</a>
                    </li>

                    <li>
                        <a href="{{route('shipping.policy')}}" class="hover:text-[#F36B38] transition">Shipping Policy</a>
                    </li>

                    <li>
                        <a href="{{route('return.refund.policy')}}" class="hover:text-[#F36B38] transition">Return & Refund</a>
                    </li>

                    <li>
                        <a href="{{route('privacy.policy')}}" class="hover:text-[#F36B38] transition">Privacy Policy</a>
                    </li>

                    <li>
                        <a href="{{route('terms.conditions')}}" class="hover:text-[#F36B38] transition">Terms & Conditions</a>
                    </li>

                </ul>
            </div>

        </div>


        <!-- Newsletter Section -->
        <div class="py-10 border-b border-white/10">

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">

                <div>
                    <h3 class="text-xl font-bold text-white">
                        Stay Updated
                    </h3>

                    <p class="text-sm text-gray-300 mt-2">
                        Get updates on new products, exclusive offers and automotive essentials.
                    </p>
                </div>

                <form action="#" method="POST"
                      class="w-full lg:max-w-md flex flex-col sm:flex-row gap-3">

                    <input type="email"
                           placeholder="Enter your email address"
                           class="w-full px-4 py-3 rounded-lg bg-white text-gray-800 text-sm outline-none focus:ring-2 focus:ring-[#F36B38]">

                    <button type="submit"
                            class="px-6 py-3 bg-[#F36B38] text-white font-semibold text-sm rounded-lg hover:bg-orange-600 transition duration-300 whitespace-nowrap">
                        Subscribe
                    </button>

                </form>

            </div>

        </div>


        <!-- Contact Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-8">

            <!-- Phone -->
            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#F36B38]">
                    <i class="fa-solid fa-phone text-lg"></i>
                </div>

                <div>
                    <p class="text-gray-400 text-xs mb-1">Call Us</p>
                    <a href="tel:+910000000000"
                       class="text-white text-sm font-medium hover:text-[#F36B38]">
                        +91 XXXXX XXXXX
                    </a>
                </div>

            </div>


            <!-- Email -->
            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#F36B38]">
                    <i class="fa-solid fa-envelope text-lg"></i>
                </div>

                <div>
                    <p class="text-gray-400 text-xs mb-1">Email Us</p>
                    <a href="mailto:info@example.com"
                       class="text-white text-sm font-medium hover:text-[#F36B38]">
                        info@example.com
                    </a>
                </div>

            </div>


            <!-- Location -->
            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#F36B38]">
                    <i class="fa-solid fa-location-dot text-lg"></i>
                </div>

                <div>
                    <p class="text-gray-400 text-xs mb-1">Our Location</p>
                    <p class="text-white text-sm font-medium">
                        Your Business Address
                    </p>
                </div>

            </div>

        </div>


        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 pt-6">

            <p class="text-gray-400 text-xs text-center md:text-left">
                &copy; {{ date('Y') }} ZIL CONNEXION. All rights reserved.
            </p>

            <div class="flex items-center gap-5 text-xs text-gray-400">

                <a href="/privacy-policy" class="hover:text-[#F36B38] transition">
                    Privacy
                </a>

                <a href="/terms" class="hover:text-[#F36B38] transition">
                    Terms
                </a>

                <a href="/contact" class="hover:text-[#F36B38] transition">
                    Support
                </a>

            </div>

        </div>

    </div>

</footer>