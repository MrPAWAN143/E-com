<div class="step-panel " data-step="2">

    {{-- ==========================================
        PRODUCT KEY SECTIONS
    =========================================== --}}

    <div class="mb-5">
        <h2 class="text-xl font-bold text-gray-900">
            Product Details & Listing Information
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Add variations, pricing, images, keywords and additional product details.
        </p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- ==========================================
            1. VARIATIONS
        =========================================== --}}

        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-5 py-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-orange-400">
                    <x-heroicon-o-rectangle-stack class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        Variations <span class="text-sm font-normal text-gray-500">(Optional)</span>
                    </h3>
                    <p class="text-xs text-gray-500">
                        Create product variants like size, color or pack.
                    </p>
                </div>
            </div>

            <div class="p-5">

                <label class="flex items-center gap-3 cursor-pointer mb-5">
                    <input type="checkbox"
                        name="has_variations"
                        id="has_variations"
                        value="1"
                        class="sr-only peer">

                    <span class="relative w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-400 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></span>

                    <span class="text-sm font-semibold text-gray-900">
                        This product has variations
                    </span>
                </label>

                <div id="variationContent" class="block">

                    <div class="mb-4">
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            Variation Theme <span class="text-red-800">*</span>
                        </label>

                        <select name="variation_theme"
                            id="variation_theme"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                            <option value="">Select Theme</option>
                            <option value="color">Color</option>
                            <option value="size">Size</option>
                            <option value="color_size">Color + Size</option>
                            <option value="material">Material</option>
                            <option value="pack">Pack of</option>
                        </select>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2">Color</th>
                                    <th class="p-2">Size</th>
                                    <th class="p-2">SKU</th>
                                    <th class="p-2">Price</th>
                                    <th class="p-2"></th>
                                </tr>
                            </thead>

                            <tbody id="variationRows">
                                <tr class="variation-row border-b border-gray-200">
                                    <td class="p-2">
                                        <input type="text"
                                            name="variations[0][color]"
                                            placeholder="Black"
                                            class="w-20 border border-gray-300 rounded-lg p-2">
                                    </td>
                                    <td class="p-2">
                                        <input type="text"
                                            name="variations[0][size]"
                                            placeholder="M"
                                            class="w-14 border border-gray-300 rounded-lg p-2">
                                    </td>
                                    <td class="p-2">
                                        <input type="text"
                                            name="variations[0][sku]"
                                            placeholder="SKU-M"
                                            class="w-20 border border-gray-300 rounded-lg p-2">
                                    </td>
                                    <td class="p-2">
                                        <input type="number"
                                            name="variations[0][price]"
                                            placeholder="499"
                                            min="0"
                                            step="0.01"
                                            class="w-20 border border-gray-300 rounded-lg p-2">
                                    </td>
                                    <td class="p-2">
                                        <button type="button" class="remove-variation text-red-500">
                                            <x-heroicon-o-trash class="w-4 h-4" />
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button"
                        id="addVariation"
                        class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-orange-600 border border-orange-300 rounded-lg px-3 py-2 hover:bg-orange-50">
                        <x-heroicon-o-plus class="w-4 h-4" />
                        Add Another Variation
                    </button>

                </div>

                <p id="variationEmptyMessage" class="text-xs text-gray-500">
                    Enable variations if your product is available in different sizes, colors or packs.
                </p>

            </div>
        </div>


        {{-- ==========================================
            2. OFFER & PRICING
        =========================================== --}}

        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-5 py-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-orange-400">
                    <x-heroicon-o-tag class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Offer & Pricing</h3>
                    <p class="text-xs text-gray-500">
                        Set price, MRP, stock and fulfilment.
                    </p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            Selling Price <span class="text-red-800">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-500">₹</span>
                            <input type="number"
                                name="selling_price"
                                id="selling_price"
                                min="0"
                                step="0.01"
                                placeholder="499"
                                class="border border-gray-300 text-sm rounded-lg block w-full pl-8 p-2.5 focus:outline-orange-300">
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">
                            MRP <span class="text-red-800">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-500">₹</span>
                            <input type="number"
                                name="mrp"
                                id="mrp"
                                min="0"
                                step="0.01"
                                placeholder="999"
                                class="border border-gray-300 text-sm rounded-lg block w-full pl-8 p-2.5 focus:outline-orange-300">
                        </div>
                    </div>

                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Discount (Auto Calculated)
                    </label>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-2.5">
                        <span id="discountPreview" class="text-sm font-bold text-green-700">
                            0% Off
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Quantity / Stock <span class="text-red-800">*</span>
                    </label>
                    <input type="number"
                        name="stock_quantity"
                        id="stock_quantity"
                        min="0"
                        placeholder="100"
                        class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                </div>

              
            </div>
        </div>


        {{-- ==========================================
            3. PRODUCT IMAGES
        =========================================== --}}

        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-5 py-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-orange-400">
                    <x-heroicon-o-photo class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Product Images</h3>
                    <p class="text-xs text-gray-500">
                        Upload product images (1 to 9).
                    </p>
                </div>
            </div>

            <div class="p-5">

                <div id="imagePreviewContainer"
                    class="grid grid-cols-3 sm:grid-cols-4 gap-2 mb-4">

                    <div id="imagePlaceholder"
                        class="col-span-3 sm:col-span-4 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg py-10 text-gray-400">
                        <x-heroicon-o-photo class="w-12 h-12" />
                        <p class="text-sm mt-2">No product images added</p>
                    </div>

                </div>

                <label for="product_images"
                    class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg p-6 cursor-pointer hover:border-orange-400 hover:bg-orange-50">

                    <x-heroicon-o-cloud-arrow-up class="w-9 h-9 text-blue-600" />

                    <span class="text-sm font-semibold text-blue-700 mt-2">
                        Upload Images
                    </span>

                    <span class="text-xs text-gray-500 mt-1 text-center">
                        JPG, PNG or WEBP. Maximum 10 MB each.
                    </span>

                    <input type="file"
                        name="product_images[]"
                        id="product_images"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="hidden">
                </label>

                <p id="imageCount" class="text-xs text-gray-500 mt-3">
                    0 / 9 Images Added
                </p>

            </div>
        </div>


        {{-- ==========================================
            4. KEYWORDS
        =========================================== --}}

        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-5 py-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-orange-400">
                    <x-heroicon-o-magnifying-glass class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Keywords / Search Terms</h3>
                    <p class="text-xs text-gray-500">
                        Improve product search visibility.
                    </p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Search Terms <span class="text-red-800">*</span>
                    </label>

                    <textarea name="search_terms"
                        id="search_terms"
                        rows="3"
                        maxlength="250"
                        placeholder="wireless headphones, bluetooth headphones..."
                        class="border border-gray-300 text-sm rounded-lg block w-full p-3 focus:outline-orange-300"></textarea>

                    <p class="text-xs text-gray-500 mt-1">
                        Separate keywords with commas.
                        <span id="searchTermsCount">0 / 250</span>
                    </p>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Generic Keywords (Optional)
                    </label>
                    <input type="text"
                        name="generic_keywords"
                        placeholder="headphones, bluetooth, wireless, audio"
                        class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Target Keywords (Optional)
                    </label>
                    <textarea name="target_keywords"
                        rows="2"
                        placeholder="best wireless headphones, headphones for work..."
                        class="border border-gray-300 text-sm rounded-lg block w-full p-3 focus:outline-orange-300"></textarea>
                </div>

            </div>
        </div>


        {{-- ==========================================
            5. MORE DETAILS
        =========================================== --}}

        <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

            <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-5 py-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-orange-400">
                    <x-heroicon-o-document-text class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">More Details</h3>
                    <p class="text-xs text-gray-500">
                        Product specifications and compliance.
                    </p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Material</label>
                        <input type="text"
                            name="material_detail"
                            placeholder="Plastic"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Color</label>
                        <input type="text"
                            name="color"
                            placeholder="Black"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Item Weight</label>
                        <input type="text"
                            name="item_weight_detail"
                            placeholder="0.25 kg"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Package Weight</label>
                        <input type="text"
                            name="package_weight_detail"
                            placeholder="0.45 kg"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Manufacturer</label>
                        <input type="text"
                            name="manufacturer"
                            placeholder="Company Name"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Country of Origin</label>
                        <select name="country_of_origin"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                            <option value="">Select Country</option>
                            <option value="India">India</option>
                            <option value="China">China</option>
                            <option value="USA">USA</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                </div>

                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900">
                        Product Dimensions (L × W × H)
                    </label>

                    <div class="grid grid-cols-3 gap-2">
                        <input type="number" name="dimension_length" min="0" step="0.01" placeholder="Length"
                            class="border border-gray-300 text-sm rounded-lg w-full p-2.5 focus:outline-orange-300">

                        <input type="number" name="dimension_width" min="0" step="0.01" placeholder="Width"
                            class="border border-gray-300 text-sm rounded-lg w-full p-2.5 focus:outline-orange-300">

                        <input type="number" name="dimension_height" min="0" step="0.01" placeholder="Height"
                            class="border border-gray-300 text-sm rounded-lg w-full p-2.5 focus:outline-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">Warranty</label>
                        <select name="warranty"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                            <option value="">Select Warranty</option>
                            <option value="No Warranty">No Warranty</option>
                            <option value="6 Months">6 Months</option>
                            <option value="1 Year">1 Year</option>
                            <option value="2 Years">2 Years</option>
                            <option value="5 Years">5 Years</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-bold text-gray-900">HSN Code</label>
                        <input type="text"
                            name="hsn_code"
                            placeholder="85183000"
                            class="border border-gray-300 text-sm rounded-lg block w-full p-2.5 focus:outline-orange-300">
                    </div>

                </div>

                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900">
                        Compliance / Certifications
                    </label>

                    <div class="flex flex-wrap gap-4">
                        @foreach(['BIS (India)', 'CE', 'RoHS', 'FCC'] as $certification)
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox"
                                name="certifications[]"
                                value="{{ $certification }}"
                                class="w-4 h-4 accent-orange-500">
                            {{ $certification }}
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Additional Information
                    </label>
                    <textarea name="additional_information"
                        rows="3"
                        placeholder="Additional product information..."
                        class="border border-gray-300 text-sm rounded-lg block w-full p-3 focus:outline-orange-300"></textarea>
                </div>

            </div>
        </div>


        {{-- ==========================================
            6. LISTING PREVIEW + HEALTH
        =========================================== --}}

        <div class="space-y-5">

            {{-- LISTING PREVIEW --}}
            <div class="bg-white border border-gray-300 rounded-xl overflow-hidden">

                <div class="bg-gray-50 border-b border-gray-200 px-5 py-4">
                    <h3 class="text-lg font-bold text-gray-900">
                        Listing Preview
                        <span class="text-sm font-normal text-gray-500">(Your Store)</span>
                    </h3>
                </div>

                <div class="p-5">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <div class="aspect-square bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                                <img id="listingMainImage"
                                    src=""
                                    alt="Product Preview"
                                    class="hidden w-full h-full object-contain">

                                <div id="listingImagePlaceholder" class="text-center text-gray-400">
                                    <x-heroicon-o-photo class="w-16 h-16 mx-auto" />
                                    <p class="text-xs mt-2">Product image preview</p>
                                </div>
                            </div>

                            <div id="listingThumbnailPreview" class="grid grid-cols-5 gap-2 mt-2"></div>
                        </div>

                        <div>
                            <p id="listingBrand" class="text-xs text-gray-500">
                                Brand: Not added
                            </p>

                            <h3 id="listingProductName" class="text-base font-bold text-gray-900 mt-2">
                                Your Product Name
                            </h3>

                            <div class="mt-2 text-yellow-500 text-sm">
                                ★★★★★
                                <span class="text-xs text-gray-500">No ratings yet</span>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span id="listingSellingPrice" class="text-2xl font-bold text-red-700">₹0</span>
                                <span id="listingMrp" class="text-sm text-gray-500 line-through">₹0</span>
                                <span id="listingDiscount" class="text-xs font-semibold bg-orange-100 text-orange-700 px-2 py-1 rounded">0% Off</span>
                            </div>

                            <p id="listingStock" class="text-sm text-green-700 font-semibold mt-3">
                                Stock not added
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                Sold by your store
                            </p>

                            <button type="button" class="w-full mt-4 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold text-sm py-2.5 rounded-full">
                                <x-heroicon-o-shopping-cart class="w-4 h-4 inline-block mr-1" />
                                Add to Cart
                            </button>

                            <button type="button" class="w-full mt-2 bg-orange-400 hover:bg-orange-500 text-white font-semibold text-sm py-2.5 rounded-full">
                                Buy Now
                            </button>
                        </div>

                    </div>

                </div>
            </div>


            {{-- LISTING HEALTH --}}
            <div class="bg-white border border-gray-300 rounded-xl p-5">

                <div class="flex items-center justify-between gap-3 mb-5">

                    <div>
                        <h3 class="text-base font-bold text-gray-900">
                            Listing Health
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Complete your product listing.
                        </p>
                    </div>

                    <div class="relative w-16 h-16 shrink-0">

                        <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">

                            <circle cx="50" cy="50" r="43"
                                fill="none" stroke="#e5e7eb" stroke-width="8" />

                            <circle id="healthProgressCircle"
                                cx="50" cy="50" r="43"
                                fill="none" stroke="#16a34a"
                                stroke-width="8" stroke-linecap="round"
                                stroke-dasharray="270.18"
                                stroke-dashoffset="270.18"
                                class="transition-all duration-500" />

                        </svg>

                        <div class="absolute inset-0 flex items-center justify-center">
                            <span id="healthPercentage" class="text-sm font-bold text-gray-900">0%</span>
                        </div>

                    </div>

                </div>

                <div class="space-y-3" id="listingHealthChecklist">

                    @php
                    $healthItems = [
                    'basic_information' => 'Basic Information',
                    'product_details' => 'Product Details',
                    'description' => 'Description',
                    'images' => 'Images',
                    'offer_pricing' => 'Offer & Pricing',
                    'keywords' => 'Keywords',
                    ];
                    @endphp

                    @foreach($healthItems as $key => $label)

                    <div class="flex items-center gap-2.5"
                        data-health-item="{{ $key }}">

                        <span class="health-icon w-4 h-4 rounded-full border-2 border-gray-400 flex items-center justify-center shrink-0">
                            <x-heroicon-o-check class="health-check hidden w-3 h-3 text-white" />
                        </span>

                        <span class="text-sm text-gray-700">{{ $label }}</span>

                    </div>

                    @endforeach

                </div>

                <div class="border-t border-gray-200 mt-5 pt-3">
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Listing health is an indicative completion score, not an Amazon score.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>


@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ==========================================
        // HELPER FUNCTIONS
        // ==========================================

        const getField = (name) =>
            document.querySelector(`[name="${name}"]`);

        const getValue = (name) =>
            getField(name)?.value?.trim() || '';

        const formatPrice = (value) =>
            '₹' + Number(value || 0).toLocaleString('en-IN');


        // ==========================================
        // 1. PRODUCT VARIATIONS
        // ==========================================

        const variationToggle = document.getElementById('has_variations');
        const variationContent = document.getElementById('variationContent');
        const variationEmptyMessage = document.getElementById('variationEmptyMessage');
        const variationRows = document.getElementById('variationRows');
        const addVariation = document.getElementById('addVariation');

        let variationIndex = 1;

        variationToggle?.addEventListener('change', function() {

            variationContent.classList.toggle('hidden', !this.checked);
            variationEmptyMessage.classList.toggle('hidden', this.checked);

            updateListingHealth();
        });

        addVariation?.addEventListener('click', function() {

            const row = document.createElement('tr');

            row.className = 'variation-row border-b border-gray-200';

            row.innerHTML = `
                <td class="p-2">
                    <input type="text"
                        name="variations[${variationIndex}][color]"
                        placeholder="Black"
                        class="w-20 border border-gray-300 rounded-lg p-2">
                </td>

                <td class="p-2">
                    <input type="text"
                        name="variations[${variationIndex}][size]"
                        placeholder="M"
                        class="w-14 border border-gray-300 rounded-lg p-2">
                </td>

                <td class="p-2">
                    <input type="text"
                        name="variations[${variationIndex}][sku]"
                        placeholder="SKU-M"
                        class="w-20 border border-gray-300 rounded-lg p-2">
                </td>

                <td class="p-2">
                    <input type="number"
                        name="variations[${variationIndex}][price]"
                        placeholder="499"
                        min="0"
                        step="0.01"
                        class="w-20 border border-gray-300 rounded-lg p-2">
                </td>

                <td class="p-2">
                    <button type="button" class="remove-variation text-red-500">
                        ×
                    </button>
                </td>
            `;

            variationRows.appendChild(row);

            variationIndex++;
        });

        variationRows?.addEventListener('click', function(event) {

            const removeButton = event.target.closest('.remove-variation');

            if (removeButton) {
                removeButton.closest('.variation-row').remove();
            }

        });


        // ==========================================
        // 2. PRICE AND DISCOUNT
        // ==========================================

        const sellingPrice = document.getElementById('selling_price');
        const mrp = document.getElementById('mrp');

        function updatePricePreview() {

            const price = parseFloat(sellingPrice?.value) || 0;
            const maximumPrice = parseFloat(mrp?.value) || 0;

            let discount = 0;

            if (maximumPrice > 0 && price >= 0 && price <= maximumPrice) {
                discount = Math.round(
                    ((maximumPrice - price) / maximumPrice) * 100
                );
            }

            document.getElementById('discountPreview').textContent =
                discount + '% Off';

            document.getElementById('listingSellingPrice').textContent =
                formatPrice(price);

            document.getElementById('listingMrp').textContent =
                formatPrice(maximumPrice);

            document.getElementById('listingDiscount').textContent =
                discount + '% Off';

        }

        sellingPrice?.addEventListener('input', updatePricePreview);
        mrp?.addEventListener('input', updatePricePreview);


        // ==========================================
        // 3. STOCK PREVIEW
        // ==========================================

        document.getElementById('stock_quantity')?.addEventListener('input', function() {

            const quantity = Number(this.value);

            document.getElementById('listingStock').textContent =
                this.value !== '' && quantity > 0 ?
                'In stock' :
                'Out of stock';

        });


        // ==========================================
        // 4. PRODUCT IMAGE UPLOAD AND PREVIEW
        // ==========================================

        const imageInput = document.getElementById('product_images');

        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const mainImage = document.getElementById('listingMainImage');
        const mainImagePlaceholder = document.getElementById('listingImagePlaceholder');
        const thumbnailContainer = document.getElementById('listingThumbnailPreview');

        const imageCount = document.getElementById('imageCount');

        let selectedImages = [];
        let imageUrls = [];

        function clearImageUrls() {
            imageUrls.forEach(url => URL.revokeObjectURL(url));
            imageUrls = [];
        }

        function updateImageInput() {

            const dataTransfer = new DataTransfer();

            selectedImages.forEach(file => {
                dataTransfer.items.add(file);
            });

            imageInput.files = dataTransfer.files;
        }

        function renderImages() {

            clearImageUrls();

            imagePreviewContainer.innerHTML = '';
            thumbnailContainer.innerHTML = '';

            if (selectedImages.length === 0) {

                imagePreviewContainer.innerHTML = `
                    <div class="col-span-3 sm:col-span-4 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg py-10 text-gray-400">
                        <span class="text-4xl">▧</span>
                        <p class="text-sm mt-2">No product images added</p>
                    </div>
                `;

                mainImage.classList.add('hidden');
                mainImage.removeAttribute('src');

                mainImagePlaceholder.classList.remove('hidden');

                imageCount.textContent = '0 / 9 Images Added';

                updateListingHealth();

                return;
            }

            selectedImages.forEach((file, index) => {

                const url = URL.createObjectURL(file);
                imageUrls.push(url);

                const wrapper = document.createElement('div');

                wrapper.className =
                    'relative aspect-square border border-gray-300 rounded-lg overflow-hidden';

                const image = document.createElement('img');

                image.src = url;
                image.alt = 'Product image ' + (index + 1);
                image.className = 'w-full h-full object-contain p-1';

                const removeButton = document.createElement('button');

                removeButton.type = 'button';
                removeButton.textContent = '×';

                removeButton.className =
                    'absolute top-1 right-1 bg-white rounded-full w-6 h-6 text-red-600 shadow';

                removeButton.addEventListener('click', function() {

                    selectedImages.splice(index, 1);

                    updateImageInput();
                    renderImages();

                });

                if (index === 0) {

                    const badge = document.createElement('span');

                    badge.textContent = 'Main Image';

                    badge.className =
                        'absolute top-1 left-1 bg-blue-600 text-white text-xs px-1.5 py-1 rounded';

                    wrapper.appendChild(badge);

                }

                wrapper.append(image, removeButton);

                imagePreviewContainer.appendChild(wrapper);

                const thumbnail = document.createElement('img');

                thumbnail.src = url;

                thumbnail.className =
                    'w-full aspect-square object-contain border border-gray-200 rounded p-1';

                thumbnailContainer.appendChild(thumbnail);

                if (index === 0) {

                    mainImage.src = url;

                    mainImage.classList.remove('hidden');
                    mainImagePlaceholder.classList.add('hidden');

                }

            });

            imageCount.textContent =
                `${selectedImages.length} / 9 Images Added`;

            updateListingHealth();

        }

        imageInput?.addEventListener('change', function() {

            const files = Array.from(this.files);

            files.forEach(file => {

                if (selectedImages.length >= 9) {
                    return;
                }

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    alert('Only JPG, PNG and WEBP images are allowed.');
                    return;
                }

                if (file.size > 10 * 1024 * 1024) {
                    alert(file.name + ' exceeds the 10 MB limit.');
                    return;
                }

                selectedImages.push(file);

            });

            updateImageInput();
            renderImages();

        });


        // ==========================================
        // 5. PRODUCT LISTING PREVIEW
        // ==========================================

        function updateProductPreview() {

            const productName = getValue('product_name');

            const brandField = getField('brand_id');

            const brandName = brandField?.selectedOptions?.[0]?.text || '';

            document.getElementById('listingProductName').textContent =
                productName || 'Your Product Name';

            document.getElementById('listingBrand').textContent =
                brandField?.value ?
                'Brand: ' + brandName :
                'Brand: Not added';

        }

        getField('product_name')?.addEventListener('input', updateProductPreview);

        getField('brand_id')?.addEventListener('change', updateProductPreview);


        // ==========================================
        // 6. KEYWORD CHARACTER COUNTER
        // ==========================================

        const searchTerms = document.getElementById('search_terms');

        searchTerms?.addEventListener('input', function() {

            document.getElementById('searchTermsCount').textContent =
                `${this.value.length} / 250`;

        });


        // ==========================================
        // 7. LISTING HEALTH CONFIGURATION
        // ==========================================

        const healthFields = {

            basic_information: [
                '[name="product_name"]',
                '[name="category_id"]',
                '[name="brand_id"]',
                '[name="sku"]'
            ],

            product_details: [
                '[name="material_detail"]',
                '[name="color"]'
            ],

            description: [
                '[name="description"]'
            ],

            images: [
                '[name="product_images[]"]'
            ],

            offer_pricing: [
                '[name="selling_price"]',
                '[name="mrp"]',
                '[name="stock_quantity"]'
            ],

            keywords: [
                '[name="search_terms"]'
            ]

        };


        // ==========================================
        // CHECK FIELD COMPLETION
        // ==========================================

        function isFieldCompleted(selector) {

            const field = document.querySelector(selector);

            if (!field) return false;

            if (field.type === 'file') {
                return selectedImages.length > 0;
            }

            if (field.type === 'checkbox' || field.type === 'radio') {
                return field.checked;
            }

            return String(field.value || '').trim() !== '';

        }


        // ==========================================
        // CKEDITOR CONTENT CHECK
        // ==========================================

        function getDescriptionValue() {

            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.description) {
                return CKEDITOR.instances.description.getData().trim();
            }

            return getValue('description');

        }


        // ==========================================
        // UPDATE LISTING HEALTH
        // ==========================================

        function updateListingHealth() {

            let completedSections = 0;

            const totalSections = Object.keys(healthFields).length;

            Object.entries(healthFields).forEach(([section, selectors]) => {

                let completed;

                if (section === 'description') {

                    completed = getDescriptionValue() !== '';

                } else if (section === 'images') {

                    completed = selectedImages.length > 0;

                } else {

                    completed = selectors.every(selector =>
                        isFieldCompleted(selector)
                    );

                }

                const item = document.querySelector(
                    `[data-health-item="${section}"]`
                );

                if (!item) return;

                const icon = item.querySelector('.health-icon');
                const check = item.querySelector('.health-check');
                const label = item.querySelector('span:last-child');

                if (completed) {

                    completedSections++;

                    icon.classList.remove('border-gray-400');
                    icon.classList.add('bg-green-600', 'border-green-600');

                    check.classList.remove('hidden');

                    label.classList.remove('text-gray-700');
                    label.classList.add('text-green-700');

                } else {

                    icon.classList.remove('bg-green-600', 'border-green-600');
                    icon.classList.add('border-gray-400');

                    check.classList.add('hidden');

                    label.classList.remove('text-green-700');
                    label.classList.add('text-gray-700');

                }

            });


            // CALCULATE PERCENTAGE

            const percentage = Math.round(
                (completedSections / totalSections) * 100
            );

            const percentageText =
                document.getElementById('healthPercentage');

            const progressCircle =
                document.getElementById('healthProgressCircle');

            const circumference = 2 * Math.PI * 43;

            const offset =
                circumference - (percentage / 100) * circumference;

            percentageText.textContent = percentage + '%';

            progressCircle.style.strokeDasharray = circumference;
            progressCircle.style.strokeDashoffset = offset;

            progressCircle.style.stroke =
                percentage === 100 ? '#16a34a' : '#16a34a';

        }


        // ==========================================
        // 8. LISTEN TO FORM CHANGES
        // ==========================================

        const productForm = document.getElementById('productWizardForm');

        if (productForm) {

            productForm.addEventListener('input', function() {
                updateListingHealth();
                updateProductPreview();
            });

            productForm.addEventListener('change', function() {
                updateListingHealth();
                updateProductPreview();
            });

        }


        // CKEDITOR SUPPORT

        if (typeof CKEDITOR !== 'undefined') {

            CKEDITOR.on('instanceReady', function(event) {

                if (event.editor.name === 'description') {

                    event.editor.on('change', updateListingHealth);

                    event.editor.on('key', updateListingHealth);

                }

            });

        }


        // ==========================================
        // INITIAL UPDATE
        // ==========================================

        renderImages();
        updatePricePreview();
        updateProductPreview();
        updateListingHealth();

        window.updateListingHealth = updateListingHealth;

    });
</script>
@endsection
