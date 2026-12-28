<div class="step-panel " data-step="2">

    {{-- ==========================================
        PRODUCT KEY SECTIONS
    =========================================== --}}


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

                <div id="variationContent" class="hidden">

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
                                    <th class="p-1">Color</th>
                                    <th class="p-1">Size</th>
                                    <th class="p-1">SKU</th>
                                    <th class="p-1">Price</th>
                                    <th class="p-1"></th>
                                </tr>
                            </thead>

                            <tbody id="variationRows">
                                <tr class="variation-row border-b border-gray-200">
                                    <td class="p-1">
                                        <input type="text"
                                            name="variations[0][color]"
                                            placeholder="Black"
                                            class="w-15 border border-gray-300 rounded-lg p-1">
                                    </td>
                                    <td class="p-1">
                                        <input type="text"
                                            name="variations[0][size]"
                                            placeholder="M"
                                            class="w-14 border border-gray-300 rounded-lg p-1">
                                    </td>
                                    <td class="p-1">
                                        <input type="text"
                                            name="variations[0][sku]"
                                            placeholder="SKU-M"
                                            class="w-15 border border-gray-300 rounded-lg p-1">
                                    </td>
                                    <td class="p-1">
                                        <input type="number"
                                            name="variations[0][price]"
                                            placeholder="499"
                                            min="0"
                                            step="0.01"
                                            class="w-15 border border-gray-300 rounded-lg p-1">
                                    </td>
                                    <td class="p-1">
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
                                class="border border-gray-300 text-sm rounded-lg block w-full pl-8 p-1.5 focus:outline-orange-300">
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
                                class="border border-gray-300 text-sm rounded-lg block w-full pl-8 p-1.5 focus:outline-orange-300">
                        </div>
                    </div>

                </div>

                <div>
                    <label class="block mb-1 text-sm font-bold text-gray-900">
                        Discount (Auto Calculated)
                    </label>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-1.5">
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
                        class="border border-gray-300 text-sm rounded-lg block w-full p-1.5 focus:outline-orange-300">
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
                        class="border border-gray-300 text-sm rounded-lg block w-full p-1.5 focus:outline-orange-300">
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
                    Listing health is an indicative completion score, not an zil connection score.
                </p>
            </div>

        </div>


    </div>

</div>