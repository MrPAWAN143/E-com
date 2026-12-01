<!-- Sidebar -->
<aside class="dashboard-sidebar">

    <div class="w-72 bg-white text-gray-800 flex flex-col p-4 space-y-6
                overflow-y-auto sticky top-0 h-screen shadow-lg z-10">

        <!-- Logo -->
        <div class="text-2xl font-bold flex items-center">
            <a href="{{ url('/admin/dashboard') }}"
               class="flex items-center justify-center space-x-2">
                <img src="{{ asset('assets/logo/zil_connection_logo.webp') }}"
                     alt="logo"
                     class="h-auto w-40 item-center">
            </a>
        </div>

        <!-- Search -->
        <div>
            <input type="text"
                   id="sidebarSearch"
                   placeholder="Search menu..."
                   class="w-full py-2 px-3 bg-gray-100 rounded text-gray-800
                          border border-gray-300 focus:border-blue-500
                          focus:outline-none focus:ring-0">
        </div>

        <!-- Dashboard -->
        <div class="sidebar-section">
            <p class="uppercase text-xs text-gray-500 mb-2">Overview</p>

            <a href="{{ url('/admin/dashboard') }}"
               class="sidebar-link block py-2 px-3 rounded
               {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-blue-800 to-blue-900 text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                <span>📊 Dashboard</span>
            </a>
        </div>


        <!-- E-commerce -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">E-commerce</p>

            <!-- Products -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2
                               hover:bg-gray-100 rounded toggle-group"
                        data-target="#productMenu">

                    <span>📦 Products</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="productMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/products') }}" class="sidebar-link block py-1 text-sm hover:underline">All Products</a>
                    <a href="{{ url('/admin/products/create') }}" class="sidebar-link block py-1 text-sm hover:underline">Add New Product</a>
                    <a href="{{ url('/admin/products/featured') }}" class="sidebar-link block py-1 text-sm hover:underline">Featured Products</a>
                    <a href="{{ url('/admin/products/reviews') }}" class="sidebar-link block py-1 text-sm hover:underline">Product Reviews</a>
                    <a href="{{ url('/admin/products/trash') }}" class="sidebar-link block py-1 text-sm hover:underline">Deleted Products</a>
                    <a href="{{ url('/admin/products/import-export') }}" class="sidebar-link block py-1 text-sm hover:underline">Import / Export</a>
                </div>
            </div>


            <!-- Categories -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#categoryMenu">

                    <span>📂 Categories & Brands</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="categoryMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ route('super_admin.categories.index') }}" class="block py-1 text-sm hover:underline">All Categories</a>
                    <a href="{{ url('/category-list') }}" class="block py-1 text-sm hover:underline">All Sub Categories</a>
                    <a href="{{ route('super_admin.category.create') }}" class="block py-1 text-sm hover:underline">Add Category</a>
                    <a href="{{ url('/super_admin.add_SubCategory') }}" class="block py-1 text-sm hover:underline">Add Sub Categories</a>
                    <a href="{{ url('/super_admin.add_SubCategory') }}" class="block py-1 text-sm hover:underline">Sub Categories</a>
                    <a href="{{ url('/admin/brands') }}" class="block py-1 text-sm hover:underline">All Brands</a>
                    <a href="{{ url('/admin/attributes') }}" class="block py-1 text-sm hover:underline">Attributes</a>
                </div>
            </div>


            <!-- Inventory -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#inventoryMenu">

                    <span>🏬 Inventory</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="inventoryMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/inventory') }}" class="block py-1 text-sm hover:underline">Stock Overview</a>
                    <a href="{{ url('/admin/inventory/low-stock') }}" class="block py-1 text-sm hover:underline">Low Stock</a>
                    <a href="{{ url('/admin/inventory/out-of-stock') }}" class="block py-1 text-sm hover:underline">Out of Stock</a>
                    <a href="{{ url('/admin/inventory/adjustments') }}" class="block py-1 text-sm hover:underline">Stock Adjustment</a>
                    <a href="{{ url('/admin/inventory/history') }}" class="block py-1 text-sm hover:underline">Stock History</a>
                    <a href="{{ url('/admin/suppliers') }}" class="block py-1 text-sm hover:underline">Suppliers</a>
                </div>
            </div>

        </div>


        <!-- Sales Management -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Sales Management</p>

            <!-- Orders -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#orderMenu">

                    <span>🛒 Orders</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="orderMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/orders') }}" class="block py-1 text-sm hover:underline">All Orders</a>
                    <a href="{{ url('/admin/orders/new') }}" class="block py-1 text-sm hover:underline">New Orders</a>
                    <a href="{{ url('/admin/orders/pending') }}" class="block py-1 text-sm hover:underline">Pending Orders</a>
                    <a href="{{ url('/admin/orders/processing') }}" class="block py-1 text-sm hover:underline">Processing Orders</a>
                    <a href="{{ url('/admin/orders/packed') }}" class="block py-1 text-sm hover:underline">Packed Orders</a>
                    <a href="{{ url('/admin/orders/shipped') }}" class="block py-1 text-sm hover:underline">Shipped Orders</a>
                    <a href="{{ url('/admin/orders/delivered') }}" class="block py-1 text-sm hover:underline">Delivered Orders</a>
                    <a href="{{ url('/admin/orders/cancelled') }}" class="block py-1 text-sm hover:underline">Cancelled Orders</a>
                    <a href="{{ url('/admin/orders/create') }}" class="block py-1 text-sm hover:underline">Create Order</a>
                    <a href="{{ url('/admin/orders/invoices') }}" class="block py-1 text-sm hover:underline">Invoices</a>
                </div>
            </div>


            <!-- Payments -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#paymentMenu">

                    <span>💳 Payments</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="paymentMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/payments') }}" class="block py-1 text-sm hover:underline">All Transactions</a>
                    <a href="{{ url('/admin/payments/successful') }}" class="block py-1 text-sm hover:underline">Successful Payments</a>
                    <a href="{{ url('/admin/payments/pending') }}" class="block py-1 text-sm hover:underline">Pending Payments</a>
                    <a href="{{ url('/admin/payments/failed') }}" class="block py-1 text-sm hover:underline">Failed Payments</a>
                    <a href="{{ url('/admin/payments/cod') }}" class="block py-1 text-sm hover:underline">Cash on Delivery</a>
                    <a href="{{ url('/admin/refunds') }}" class="block py-1 text-sm hover:underline">Refund Management</a>
                </div>
            </div>


            <!-- Shipping -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#shippingMenu">

                    <span>🚚 Shipping & Delivery</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="shippingMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/shipments') }}" class="block py-1 text-sm hover:underline">All Shipments</a>
                    <a href="{{ url('/admin/shipments/create') }}" class="block py-1 text-sm hover:underline">Create Shipment</a>
                    <a href="{{ url('/admin/shipments/tracking') }}" class="block py-1 text-sm hover:underline">Track Shipment</a>
                    <a href="{{ url('/admin/couriers') }}" class="block py-1 text-sm hover:underline">Courier Partners</a>
                    <a href="{{ url('/admin/shipping/methods') }}" class="block py-1 text-sm hover:underline">Shipping Methods</a>
                    <a href="{{ url('/admin/shipping/zones') }}" class="block py-1 text-sm hover:underline">Shipping Zones</a>
                    <a href="{{ url('/admin/shipping/settings') }}" class="block py-1 text-sm hover:underline">Shipping Settings</a>
                </div>
            </div>


            <!-- Returns -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#returnMenu">

                    <span>🔄 Returns & Refunds</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="returnMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/returns') }}" class="block py-1 text-sm hover:underline">All Requests</a>
                    <a href="{{ url('/admin/returns/pending') }}" class="block py-1 text-sm hover:underline">Pending Requests</a>
                    <a href="{{ url('/admin/returns/approved') }}" class="block py-1 text-sm hover:underline">Approved Returns</a>
                    <a href="{{ url('/admin/returns/rejected') }}" class="block py-1 text-sm hover:underline">Rejected Returns</a>
                    <a href="{{ url('/admin/replacements') }}" class="block py-1 text-sm hover:underline">Replacements</a>
                    <a href="{{ url('/admin/refunds/history') }}" class="block py-1 text-sm hover:underline">Refund History</a>
                </div>
            </div>

        </div>


        <!-- Customers -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Customers</p>

            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#customerMenu">

                    <span>👥 Customer Management</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="customerMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/customers') }}" class="block py-1 text-sm hover:underline">All Customers</a>
                    <a href="{{ url('/admin/customers/create') }}" class="block py-1 text-sm hover:underline">Add Customer</a>
                    <a href="{{ url('/admin/customers/groups') }}" class="block py-1 text-sm hover:underline">Customer Groups</a>
                    <a href="{{ url('/admin/customers/vip') }}" class="block py-1 text-sm hover:underline">VIP Customers</a>
                    <a href="{{ url('/admin/customers/blocked') }}" class="block py-1 text-sm hover:underline">Blocked Customers</a>
                    <a href="{{ url('/admin/customers/reviews') }}" class="block py-1 text-sm hover:underline">Customer Reviews</a>
                    <a href="{{ url('/admin/customers/activity') }}" class="block py-1 text-sm hover:underline">Customer Activity</a>
                </div>
            </div>

        </div>


        <!-- Marketing -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Marketing</p>

            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#marketingMenu">

                    <span>🏷️ Promotions & Marketing</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="marketingMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/coupons') }}" class="block py-1 text-sm hover:underline">All Coupons</a>
                    <a href="{{ url('/admin/coupons/create') }}" class="block py-1 text-sm hover:underline">Create Coupon</a>
                    <a href="{{ url('/admin/discounts') }}" class="block py-1 text-sm hover:underline">Discounts</a>
                    <a href="{{ url('/admin/flash-sales') }}" class="block py-1 text-sm hover:underline">Flash Sales</a>
                    <a href="{{ url('/admin/campaigns') }}" class="block py-1 text-sm hover:underline">Campaigns</a>
                    <a href="{{ url('/admin/banners') }}" class="block py-1 text-sm hover:underline">Promotional Banners</a>
                    <a href="{{ url('/admin/abandoned-carts') }}" class="block py-1 text-sm hover:underline">Abandoned Carts</a>
                    <a href="{{ url('/admin/newsletter') }}" class="block py-1 text-sm hover:underline">Newsletter Subscribers</a>
                    <a href="{{ url('/admin/loyalty-points') }}" class="block py-1 text-sm hover:underline">Loyalty Points</a>
                </div>
            </div>

        </div>


        <!-- Website Management -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Website Management</p>

            <!-- Website Content -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#websiteMenu">

                    <span>🌐 Website Management</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="websiteMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/website/homepage') }}" class="block py-1 text-sm hover:underline">Homepage Layout</a>
                    <a href="{{ url('/admin/website/header') }}" class="block py-1 text-sm hover:underline">Header Management</a>
                    <a href="{{ url('/admin/website/footer') }}" class="block py-1 text-sm hover:underline">Footer Management</a>
                    <a href="{{ url('/admin/website/menus') }}" class="block py-1 text-sm hover:underline">Navigation Menus</a>
                    <a href="{{ url('/admin/website/banners') }}" class="block py-1 text-sm hover:underline">Banners & Sliders</a>
                    <a href="{{ url('/admin/website/popups') }}" class="block py-1 text-sm hover:underline">Popup Management</a>
                    <a href="{{ url('/admin/website/theme') }}" class="block py-1 text-sm hover:underline">Theme Settings</a>
                </div>
            </div>


            <!-- Pages & Blog -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#contentMenu">

                    <span>📄 Pages & Blog</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="contentMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/pages') }}" class="block py-1 text-sm hover:underline">All Pages</a>
                    <a href="{{ url('/admin/pages/create') }}" class="block py-1 text-sm hover:underline">Create Page</a>
                    <a href="{{ url('/admin/blogs') }}" class="block py-1 text-sm hover:underline">All Blogs</a>
                    <a href="{{ url('/admin/blogs/create') }}" class="block py-1 text-sm hover:underline">Add Blog</a>
                    <a href="{{ url('/admin/blog/categories') }}" class="block py-1 text-sm hover:underline">Blog Categories</a>
                    <a href="{{ url('/admin/media') }}" class="block py-1 text-sm hover:underline">Media Library</a>
                </div>
            </div>


            <!-- SEO -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#seoMenu">

                    <span>🔍 SEO Management</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="seoMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/seo/settings') }}" class="block py-1 text-sm hover:underline">Global SEO Settings</a>
                    <a href="{{ url('/admin/seo/products') }}" class="block py-1 text-sm hover:underline">Product SEO</a>
                    <a href="{{ url('/admin/seo/categories') }}" class="block py-1 text-sm hover:underline">Category SEO</a>
                    <a href="{{ url('/admin/seo/pages') }}" class="block py-1 text-sm hover:underline">Page SEO</a>
                    <a href="{{ url('/admin/seo/redirects') }}" class="block py-1 text-sm hover:underline">Redirect Management</a>
                    <a href="{{ url('/admin/seo/sitemap') }}" class="block py-1 text-sm hover:underline">Sitemap</a>
                    <a href="{{ url('/admin/seo/robots') }}" class="block py-1 text-sm hover:underline">Robots.txt</a>
                </div>
            </div>

        </div>


        <!-- Support -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Support</p>

            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#supportMenu">

                    <span>🎧 Customer Support</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="supportMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/support') }}" class="block py-1 text-sm hover:underline">All Tickets</a>
                    <a href="{{ url('/admin/support/open') }}" class="block py-1 text-sm hover:underline">Open Tickets</a>
                    <a href="{{ url('/admin/support/pending') }}" class="block py-1 text-sm hover:underline">Pending Tickets</a>
                    <a href="{{ url('/admin/support/resolved') }}" class="block py-1 text-sm hover:underline">Resolved Tickets</a>
                    <a href="{{ url('/admin/enquiries') }}" class="block py-1 text-sm hover:underline">Contact Enquiries</a>
                    <a href="{{ url('/admin/support/settings') }}" class="block py-1 text-sm hover:underline">Support Settings</a>
                </div>
            </div>

            <!-- Notifications -->
            <a href="{{ url('/admin/notifications') }}"
               class="block py-2 px-3 rounded hover:bg-gray-100 text-gray-700">
                🔔 Notifications
            </a>

        </div>


        <!-- Reports -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Reports & Analytics</p>

            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#reportsMenu">

                    <span>📈 Reports & Analytics</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="reportsMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/reports/sales') }}" class="block py-1 text-sm hover:underline">Sales Reports</a>
                    <a href="{{ url('/admin/reports/revenue') }}" class="block py-1 text-sm hover:underline">Revenue Reports</a>
                    <a href="{{ url('/admin/reports/orders') }}" class="block py-1 text-sm hover:underline">Order Reports</a>
                    <a href="{{ url('/admin/reports/customers') }}" class="block py-1 text-sm hover:underline">Customer Reports</a>
                    <a href="{{ url('/admin/reports/products') }}" class="block py-1 text-sm hover:underline">Product Reports</a>
                    <a href="{{ url('/admin/reports/inventory') }}" class="block py-1 text-sm hover:underline">Inventory Reports</a>
                    <a href="{{ url('/admin/reports/payments') }}" class="block py-1 text-sm hover:underline">Payment Reports</a>
                    <a href="{{ url('/admin/reports/tax') }}" class="block py-1 text-sm hover:underline">GST Reports</a>
                </div>
            </div>

        </div>


        <!-- Admin & Staff Management -->
        @if(auth()->check() && auth()->user()->user_type === 'super_admin')

        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Administration</p>

            <!-- Admin Management -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#adminManagementMenu">

                    <span>👨‍💼 Admin & Staff</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="adminManagementMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/users') }}" class="block py-1 text-sm hover:underline">All Admin Users</a>
                    <a href="{{ url('/admin/users/create') }}" class="block py-1 text-sm hover:underline">Add Admin</a>
                    <a href="{{ url('/admin/staff') }}" class="block py-1 text-sm hover:underline">Staff Members</a>
                    <a href="{{ url('/admin/departments') }}" class="block py-1 text-sm hover:underline">Departments</a>
                    <a href="{{ url('/admin/users/login-history') }}" class="block py-1 text-sm hover:underline">Login History</a>
                    <a href="{{ url('/admin/users/activity') }}" class="block py-1 text-sm hover:underline">Admin Activity</a>
                </div>
            </div>


            <!-- Roles -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#rolesMenu">

                    <span>🔐 Roles & Permissions</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="rolesMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/roles') }}" class="block py-1 text-sm hover:underline">All Roles</a>
                    <a href="{{ url('/admin/roles/create') }}" class="block py-1 text-sm hover:underline">Create Role</a>
                    <a href="{{ url('/admin/permissions') }}" class="block py-1 text-sm hover:underline">Permissions</a>
                    <a href="{{ url('/admin/roles/assign') }}" class="block py-1 text-sm hover:underline">Assign Roles</a>
                </div>
            </div>

        </div>

        @endif


        <!-- Settings -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">System</p>

            @if(auth()->check() && auth()->user()->user_type === 'super_admin')

            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#settingsMenu">

                    <span>⚙️ Website Settings</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="settingsMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/settings/general') }}" class="block py-1 text-sm hover:underline">General Settings</a>
                    <a href="{{ url('/admin/settings/logo') }}" class="block py-1 text-sm hover:underline">Logo & Favicon</a>
                    <a href="{{ url('/admin/settings/contact') }}" class="block py-1 text-sm hover:underline">Contact Details</a>
                    <a href="{{ url('/admin/settings/currency') }}" class="block py-1 text-sm hover:underline">Currency Settings</a>
                    <a href="{{ url('/admin/settings/tax') }}" class="block py-1 text-sm hover:underline">Tax / GST Settings</a>
                    <a href="{{ url('/admin/settings/payment') }}" class="block py-1 text-sm hover:underline">Payment Settings</a>
                    <a href="{{ url('/admin/settings/email') }}" class="block py-1 text-sm hover:underline">Email / SMTP Settings</a>
                    <a href="{{ url('/admin/settings/api') }}" class="block py-1 text-sm hover:underline">API Settings</a>
                    <a href="{{ url('/admin/settings/maintenance') }}" class="block py-1 text-sm hover:underline">Maintenance Mode</a>
                </div>
            </div>

            <!-- Security -->
            <div>
                <button type="button"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-gray-100 rounded toggle-group"
                        data-target="#securityMenu">

                    <span>🛡️ Security & Logs</span>

                    <svg class="w-4 h-4 transition-transform transform"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="securityMenu" class="ml-4 mt-1 hidden space-y-1">
                    <a href="{{ url('/admin/logs/activity') }}" class="block py-1 text-sm hover:underline">Activity Logs</a>
                    <a href="{{ url('/admin/logs/audit') }}" class="block py-1 text-sm hover:underline">Audit Trail</a>
                    <a href="{{ url('/admin/logs/login') }}" class="block py-1 text-sm hover:underline">Login History</a>
                    <a href="{{ url('/admin/logs/errors') }}" class="block py-1 text-sm hover:underline">System Error Logs</a>
                    <a href="{{ url('/admin/backup') }}" class="block py-1 text-sm hover:underline">Database Backup</a>
                </div>
            </div>

            @endif

        </div>


        <!-- Account -->
        <div class="sidebar-section">

            <p class="uppercase text-xs text-gray-500 mb-2">Account</p>

            <a href="{{ url('/admin/profile') }}"
               class="block py-2 px-3 rounded hover:bg-gray-100 text-gray-700">
                👤 My Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left block py-2 px-3 rounded hover:bg-red-50 text-red-600">
                    🚪 Logout
                </button>
            </form>

        </div>

    </div>
</aside>