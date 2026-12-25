{{-- PRODUCT STEP 1: PRODUCT DETAILS --}}
<div class="step-panel grid grid-cols-1 xl:grid-cols-4 gap-6 hidden"
    data-step="1">


    {{-- LEFT: PRODUCT FORM --}}
    <div class="xl:col-span-3 space-y-5">

        {{-- SECTION 1: BASIC PRODUCT INFORMATION --}}
        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 px-5 py-4 bg-gray-50 border-b border-gray-200">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-orange-400">
                    <x-heroicon-o-shopping-bag class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">Basic Product Information</h2>
                    <p class="text-xs text-gray-500">Tell us about your product.</p>
                </div>
            </div>

            <div class="p-5 space-y-5">

                {{-- PRODUCT CATEGORY --}}
                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Product Category <span class="text-red-800">*</span>
                    </label>

                    <select name="category_id"
                        id="product_category_id"
                        required
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                        <option value="">Select Product Category</option>

                        {{-- Load categories from database --}}

                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Select the most relevant category for your product.
                    </p>
                    <p class="err hidden mt-1 text-xs text-red-800" id="category_id_error"></p>
                </div>

                {{-- PRODUCT TITLE --}}
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="block text-sm font-bold text-gray-900">
                            Product Name / Title <span class="text-red-800">*</span>
                        </label>
                        <span class="text-xs text-gray-500" id="productTitleCount">0 / 200</span>
                    </div>

                    <input type="text"
                        name="product_name"
                        id="product_name"
                        maxlength="200"
                        required
                        placeholder="Enter complete product name"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">
                        Use a clear product title with important product details.
                    </p>
                    <p class="err hidden mt-1 text-xs text-red-800" id="product_name_error"></p>
                </div>

                {{-- BRAND AND SHORT NAME --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            Brand Name <span class="text-red-800">*</span>
                        </label>

                        <select name="brand_id"
                            id="product_brand_id"
                            required
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                            <option value="">Select Brand</option>

                        </select>

                        <p class="text-xs text-gray-500 mt-1">
                            Select the product manufacturer or brand.
                        </p>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            Product Name (Short)
                        </label>

                        <input type="text"
                            name="short_name"
                            id="short_name"
                            maxlength="100"
                            placeholder="Example: Non-Stick Frying Pan"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                        <p class="text-xs text-gray-500 mt-1">
                            Short name for product cards and listings.
                        </p>
                    </div>

                </div>

                {{-- SKU AND PRODUCT ID --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            SKU (Seller SKU) <span class="text-red-800">*</span>
                        </label>

                        <input type="text"
                            name="sku"
                            id="product_sku"
                            required
                            maxlength="100"
                            placeholder="Example: PAN-24-BLK"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                        <p class="text-xs text-gray-500 mt-1">
                            Unique internal code for inventory management.
                        </p>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            Product ID (GTIN / UPC / EAN)
                        </label>

                        <div class="flex gap-2">
                            <select name="product_id_type"
                                class="w-28 shrink-0 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 p-2.5">
                                <option value="EAN">EAN</option>
                                <option value="UPC">UPC</option>
                                <option value="GTIN">GTIN</option>
                                <option value="ISBN">ISBN</option>
                            </select>

                            <input type="text"
                                name="product_id"
                                id="product_id"
                                maxlength="30"
                                placeholder="Enter product ID"
                                class="min-w-0 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                        </div>

                        <label class="flex items-center gap-2 mt-3 cursor-pointer">
                            <input type="checkbox"
                                name="has_no_product_id"
                                id="has_no_product_id"
                                value="1"
                                class="w-4 h-4 accent-orange-500">
                            <span class="text-xs text-gray-700">
                                I don't have a product ID (GTIN / UPC / EAN)
                            </span>
                        </label>
                    </div>

                </div>

            </div>
        </div>

        {{-- SECTION 2: PRODUCT DETAILS --}}
        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 px-5 py-4 bg-gray-50 border-b border-gray-200">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-orange-400">
                    <x-heroicon-o-rectangle-stack class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">Product Details</h2>
                    <p class="text-xs text-gray-500">Add key product specifications.</p>
                </div>
            </div>

            <div class="p-5">

                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Material <span class="text-red-800">*</span>
                        </label>
                        <input type="text"
                            name="material"
                            placeholder="Aluminium"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Color <span class="text-red-800">*</span>
                        </label>
                        <input type="text"
                            name="color"
                            placeholder="Black"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Size / Capacity
                        </label>
                        <input type="text"
                            name="size"
                            placeholder="24 cm"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Item Weight
                        </label>
                        <input type="text"
                            name="item_weight"
                            placeholder="0.85 kg"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Package Weight
                        </label>
                        <input type="text"
                            name="package_weight"
                            placeholder="1.10 kg"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Length
                        </label>
                        <input type="number"
                            name="length"
                            step="0.01"
                            min="0"
                            placeholder="42 cm"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Width
                        </label>
                        <input type="number"
                            name="width"
                            step="0.01"
                            min="0"
                            placeholder="24 cm"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Height
                        </label>
                        <input type="number"
                            name="height"
                            step="0.01"
                            min="0"
                            placeholder="7 cm"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-900">
                            Dimension Unit
                        </label>
                        <select name="dimension_unit"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                            <option value="cm">Centimeter (cm)</option>
                            <option value="mm">Millimeter (mm)</option>
                            <option value="inch">Inch</option>
                        </select>
                    </div>

                </div>

                <p class="text-xs text-gray-500 mt-4">
                    Add specifications relevant to your product category. You can add more category-specific attributes later.
                </p>

            </div>
        </div>

        {{-- SECTION 3: PRODUCT DESCRIPTION --}}
        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 px-5 py-4 bg-gray-50 border-b border-gray-200">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-orange-400">
                    <x-heroicon-o-document-text class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">Product Description</h2>
                    <p class="text-xs text-gray-500">Share detailed information about your product.</p>
                </div>
            </div>

            <div class="p-5">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- BULLET POINTS --}}
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-bold text-gray-900">
                                Bullet Points (Key Features)
                                <span class="text-red-800">*</span>
                            </label>
                            <span class="text-xs text-gray-500" id="bulletCount">0 / 5</span>
                        </div>

                        <div id="bulletPointsContainer" class="space-y-2">

                            <div class="bullet-row">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="bullet_points[]" maxlength="100" placeholder="Enter product key feature"
                                        class="bullet-input flex-1 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                                    <button type="button"
                                        class="remove-bullet text-gray-500 hover:text-red-600 shrink-0"
                                        title="Remove bullet point">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                    </button>
                                </div>
                                <div class="flex justify-end pr-7">
                                    <span class="text-xs text-gray-400 bullet-char-count">0/100</span>
                                </div>
                            </div>

                            <div class="bullet-row">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="bullet_points[]" maxlength="100" placeholder="Enter another key feature"
                                        class="bullet-input flex-1 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2">
                                    <button type="button"
                                        class="remove-bullet text-gray-500 hover:text-red-600 shrink-0"
                                        title="Remove bullet point">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                    </button>
                                </div>
                                <div class="flex justify-end pr-7">
                                    <span class="text-xs text-gray-400 bullet-char-count">0/100</span>
                                </div>
                            </div>

                        </div>


                        <button type="button"
                            id="addBulletPoint"
                            class="mt-3 inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-orange-600 border border-orange-300 rounded-lg hover:bg-orange-50">
                            <x-heroicon-o-plus class="w-4 h-4" />
                            Add Another Bullet Point
                        </button>

                        <p class="text-xs text-gray-500 mt-2">
                            Add up to 7 important product features. Maximum 100 characters each.
                        </p>
                    </div>

                    {{-- DETAILED DESCRIPTION --}}
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-bold text-gray-900">
                                Product Description (Detailed)
                                <span class="text-red-800">*</span>
                            </label>
                            <span class="text-xs text-gray-500" id="descriptionCount">0 / 2000</span>
                        </div>

                        <textarea name="description"
                            id="product_description"
                            rows="10"
                            maxlength="2000"
                            required
                            placeholder="Describe your product, its features, benefits and uses..."
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-3"></textarea>

                        <p class="text-xs text-gray-500 mt-1">
                            Write a clear and useful description of your product.
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </div>

    {{-- RIGHT SIDEBAR --}}
    <div class="xl:col-span-1 space-y-5">

        {{-- LISTING HEALTH --}}
        <div class="bg-white border border-gray-300 rounded-xl p-5">

            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Listing Health</h3>
                    <p class="text-xs text-gray-500 mt-1">Complete your product listing.</p>
                </div>

                <div class="relative w-16 h-16 flex items-center justify-center">
                    <svg class="w-16 h-16 -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="42"
                            stroke="#e5e7eb" stroke-width="9" fill="none" />
                        <circle id="healthCircle"
                            cx="50" cy="50" r="42"
                            stroke="#16a34a" stroke-width="9" fill="none"
                            stroke-linecap="round"
                            stroke-dasharray="264"
                            stroke-dashoffset="264" />
                    </svg>
                    <span id="healthPercentage"
                        class="absolute text-sm font-bold text-gray-900">0%</span>
                </div>
            </div>

            <div class="mt-5 space-y-3 text-sm" id="listingHealthItems">

                <div class="flex items-center gap-2" data-health="basic">
                    <span class="health-icon text-gray-400">

                    </span>
                    <span class="text-gray-700">Basic Information</span>
                </div>

                <div class="flex items-center gap-2" data-health="specifications">
                    <span class="health-icon text-gray-400">

                    </span>
                    <span class="text-gray-700">Product Details</span>
                </div>

                <div class="flex items-center gap-2" data-health="description">
                    <span class="health-icon text-gray-400">

                    </span>
                    <span class="text-gray-700">Description</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-gray-400">

                    </span>
                    <span class="text-gray-700">Images</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-gray-400">

                    </span>
                    <span class="text-gray-700">Offer & Pricing</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-gray-400">

                    </span>
                    <span class="text-gray-700">Keywords</span>
                </div>

            </div>

            <p class="text-xs text-gray-500 mt-4 border-t border-gray-200 pt-3">
                Listing health is an indicative completion score, not an Amazon score.
            </p>
        </div>

        {{-- PRODUCT PREVIEW --}}
        <div class="bg-white border border-gray-300 rounded-xl p-5">

            <h3 class="text-base font-bold text-gray-900 mb-4">
                Product Preview
            </h3>

            <div class="border border-gray-200 rounded-lg overflow-hidden">

                <div class="p-3 border-b border-gray-200">
                    <span class="font-bold text-gray-900 text-lg">Your Store</span>
                </div>

                <div class="aspect-square bg-gray-50 flex items-center justify-center p-5">
                    <div class="text-center">
                        <x-heroicon-o-photo class="w-14 h-14 text-gray-300 mx-auto" />
                        <p class="text-xs text-gray-400 mt-2">Product image will appear here</p>
                    </div>
                </div>

                <div class="p-3">
                    <p id="previewBrand" class="text-xs text-gray-500">Brand Name</p>

                    <h4 id="previewProductName"
                        class="text-sm font-semibold text-gray-900 mt-1 leading-snug">
                        Your product name will appear here.
                    </h4>

                    <div class="flex items-center gap-1 mt-2">
                        <span class="text-yellow-500 text-sm">★★★★★</span>
                        <span class="text-xs text-gray-500">(No reviews)</span>
                    </div>

                    <div class="mt-3">
                        <span class="text-lg font-bold text-gray-900">₹ --</span>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Product price will be added in Offer & Pricing.
                    </p>
                </div>

            </div>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <p class="text-xs text-gray-500 mb-1">PRODUCT SKU</p>
                <p id="previewSku" class="text-sm font-semibold text-gray-800">Not added</p>

                <p class="text-xs text-gray-500 mt-3 mb-1">CATEGORY</p>
                <p id="previewCategory" class="text-sm font-semibold text-gray-800">Not selected</p>
            </div>

        </div>

    </div>

</div>

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const productName = document.getElementById('product_name');
        const shortName = document.getElementById('short_name');
        const sku = document.getElementById('product_sku');
        const brand = document.getElementById('product_brand_id');
        const category = document.getElementById('product_category_id');
        const description = document.getElementById('product_description');

        const setText = (id, value, fallback = 'Not added') => {
            const element = document.getElementById(id);
            if (element) element.textContent = value || fallback;
        };

        // PRODUCT TITLE COUNTER
        productName?.addEventListener('input', function() {
            setText('productTitleCount', `${this.value.length} / 200`, '0 / 200');
            setText('previewProductName', this.value, 'Your product name will appear here.');
            updateHealth();
        });

        // SHORT NAME PREVIEW
        shortName?.addEventListener('input', function() {
            if (!productName?.value) {
                setText('previewProductName', this.value, 'Your product name will appear here.');
            }
        });

        // BRAND PREVIEW
        brand?.addEventListener('change', function() {
            setText(
                'previewBrand',
                this.selectedOptions[0]?.text,
                'Brand Name'
            );
            updateHealth();
        });

        // CATEGORY PREVIEW
        category?.addEventListener('change', function() {
            setText(
                'previewCategory',
                this.selectedOptions[0]?.text,
                'Not selected'
            );
            updateHealth();
        });

        // SKU PREVIEW
        sku?.addEventListener('input', function() {
            setText('previewSku', this.value);
            updateHealth();
        });

        // PRODUCT ID CHECKBOX
        const noProductId = document.getElementById('has_no_product_id');
        const productId = document.getElementById('product_id');

        noProductId?.addEventListener('change', function() {
            if (productId) {
                productId.disabled = this.checked;
                productId.value = this.checked ? '' : productId.value;
                productId.classList.toggle('bg-gray-100', this.checked);
            }
        });

        // BULLET POINTS
        const bulletContainer = document.getElementById('bulletPointsContainer');
        const addBulletButton = document.getElementById('addBulletPoint');

        function updateBulletCount() {
            const rows = bulletContainer.querySelectorAll('.bullet-row');
            const count = [...rows].filter(row => {
                return row.querySelector('.bullet-input').value.trim() !== '';
            }).length;

            setText('bulletCount', `${count} / 7`);
            addBulletButton.disabled = rows.length >= 7;
            addBulletButton.classList.toggle('opacity-50', rows.length >= 7);
            updateHealth();
        }

        function updateBulletCharacterCount(input) {
            const counter = input.closest('.bullet-row')
                ?.querySelector('.bullet-char-count');

            if (counter) {
                counter.textContent = `${input.value.length}/100`;
            }
        }

        addBulletButton?.addEventListener('click', function() {
            const rows = bulletContainer.querySelectorAll('.bullet-row');

            if (rows.length >= 7) return;

            const row = document.createElement('div');
            row.className = 'bullet-row';

            const inputRow = document.createElement('div');
            inputRow.className = 'flex items-center gap-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'bullet_points[]';
            input.maxLength = 100;
            input.placeholder = 'Enter product key feature';
            input.className = 'bullet-input flex-1 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'remove-bullet text-gray-500 hover:text-red-600 shrink-0';
            removeButton.title = 'Remove bullet point';
            removeButton.innerHTML = `<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
    </svg>`;

            inputRow.append(input, removeButton);

            const counterWrapper = document.createElement('div');
            counterWrapper.className = 'flex justify-end pr-7';

            const counter = document.createElement('span');
            counter.className = 'text-xs text-gray-400 bullet-char-count';
            counter.textContent = '0/100';

            counterWrapper.appendChild(counter);
            row.append(inputRow, counterWrapper);
            bulletContainer.appendChild(row);

            if (typeof updateBulletCount === 'function') {
                updateBulletCount();
            }
            input.focus();
        });


        bulletContainer?.addEventListener('input', function(event) {
            if (event.target.classList.contains('bullet-input')) {
                updateBulletCharacterCount(event.target);
                updateBulletCount();
            }
        });

        bulletContainer?.addEventListener('click', function(event) {
            const button = event.target.closest('.remove-bullet');
            if (!button) return;

            const rows = bulletContainer.querySelectorAll('.bullet-row');

            if (rows.length <= 1) {
                const input = rows[0].querySelector('.bullet-input');
                input.value = '';
                updateBulletCharacterCount(input);
            } else {
                button.closest('.bullet-row').remove();
            }

            updateBulletCount();
        });

        // DESCRIPTION COUNTER
        description?.addEventListener('input', function() {
            setText('descriptionCount', `${this.value.length} / 2000`);
            updateHealth();
        });

        // LISTING HEALTH
        function updateHealth() {
            const basicComplete = !!productName?.value.trim() &&
                !!sku?.value.trim() &&
                !!brand?.value &&
                !!category?.value;

            const specificationsComplete = !!document.querySelector('[name="material"]')?.value.trim() &&
                !!document.querySelector('[name="color"]')?.value.trim();

            const bulletsComplete = [...document.querySelectorAll('.bullet-input')]
                .some(input => input.value.trim() !== '');

            const descriptionComplete = !!description?.value.trim() && bulletsComplete;

            const checks = [
                ['basic', basicComplete],
                ['specifications', specificationsComplete],
                ['description', descriptionComplete]
            ];

            let completed = 0;

            checks.forEach(([key, isComplete]) => {
                const row = document.querySelector(`[data-health="${key}"]`);
                const icon = row?.querySelector('.health-icon');

                if (!row || !icon) return;

                if (isComplete) {
                    completed++;
                    icon.innerHTML = '<svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 12 4 4L19 6"/></svg>';
                } else {
                    icon.innerHTML = '<svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>';
                }
            });

            const percentage = Math.round((completed / checks.length) * 100);
            const circle = document.getElementById('healthCircle');

            setText('healthPercentage', `${percentage}%`);

            if (circle) {
                const circumference = 264;
                circle.style.strokeDashoffset =
                    circumference - (percentage / 100) * circumference;
            }
        }

        // SPECIFICATION INPUTS
        document.querySelectorAll(
            '[name="material"], [name="color"]'
        ).forEach(input => {
            input.addEventListener('input', updateHealth);
        });

        // INITIALIZE
        bulletContainer?.querySelectorAll('.bullet-input').forEach(input => {
            updateBulletCharacterCount(input);
        });

        updateBulletCount();
        updateHealth();

    });
</script>
@endsection