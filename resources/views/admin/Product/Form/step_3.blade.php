
{{-- STEP 3: OFFER & PRICING --}}
<div class="step-panel hidden" data-step="3">

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

        {{-- LEFT: MAIN FORM --}}
        <div class="xl:col-span-3 bg-white border border-gray-200 rounded-xl overflow-hidden">

            {{-- HEADER --}}
            <div class="bg-gradient-to-r from-blue-50 to-white border-b border-gray-200 p-5">
                <div class="flex items-start gap-3">
                    <div class="bg-white border border-gray-200 rounded-lg p-2">
                        <svg class="w-7 h-7 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m0-14a9 9 0 100 18 9 9 0 000-18z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Offer & Pricing</h2>
                        <p class="text-sm text-gray-600 mt-1">
                            Set your selling price, MRP, stock quantity and offer conditions.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-7">

                {{-- PRICING DETAILS --}}
                <section>
                    <div class="flex items-center gap-2 mb-5">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m0-14a9 9 0 100 18 9 9 0 000-18z"/>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-900">Pricing Details</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                        {{-- SELLING PRICE --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Selling Price <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">₹</span>
                                <input type="number" name="selling_price" id="selling_price"
                                    value="{{ old('selling_price') }}"
                                    min="0" step="0.01" required
                                    placeholder="499"
                                    class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <p class="err text-xs text-red-500 mt-1" data-for="selling_price"></p>
                        </div>

                        {{-- MRP --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                MRP (Maximum Retail Price) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">₹</span>
                                <input type="number" name="mrp" id="mrp"
                                    value="{{ old('mrp') }}"
                                    min="0" step="0.01" required
                                    placeholder="999"
                                    class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <p class="err text-xs text-red-500 mt-1" data-for="mrp"></p>
                        </div>

                        {{-- PRICE EXCLUDING GST --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Price (Excl. GST)
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">₹</span>
                                <input type="text" id="priceExcludingGst" readonly
                                    placeholder="0.00"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-lg pl-8 pr-3 py-2.5 text-sm text-gray-600">
                            </div>
                        </div>

                        {{-- GST RATE --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                GST Rate <span class="text-red-500">*</span>
                            </label>
                            <select name="gst_rate" id="gst_rate" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="0" {{ old('gst_rate') == '0' ? 'selected' : '' }}>0%</option>
                                <option value="5" {{ old('gst_rate', '18') == '5' ? 'selected' : '' }}>5%</option>
                                <option value="12" {{ old('gst_rate', '18') == '12' ? 'selected' : '' }}>12%</option>
                                <option value="18" {{ old('gst_rate', '18') == '18' ? 'selected' : '' }}>18%</option>
                                <option value="28" {{ old('gst_rate') == '28' ? 'selected' : '' }}>28%</option>
                            </select>
                        </div>
                    </div>

                    {{-- DISCOUNT AND CUSTOMER PRICE --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Discount
                            </label>
                            <div id="discountPreview"
                                class="bg-green-50 border border-green-100 rounded-lg px-4 py-2.5 text-green-700 font-bold">
                                0% Off
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Customer Price Preview (Incl. GST)
                            </label>
                            <div id="customerPricePreview"
                                class="bg-blue-50 border border-blue-100 rounded-lg px-4 py-2.5 text-blue-900 font-bold">
                                ₹0
                            </div>
                        </div>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>

                {{-- INVENTORY --}}
                <section>
                    <div class="flex items-center gap-2 mb-5">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-900">Inventory (Stock)</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                        {{-- STOCK QUANTITY --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Quantity / Stock <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock_quantity" id="stock_quantity"
                                value="{{ old('stock_quantity', 0) }}"
                                min="0" required
                                placeholder="100"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="err text-xs text-red-500 mt-1" data-for="stock_quantity"></p>
                        </div>

                        {{-- LOW STOCK ALERT --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Low Stock Alert
                            </label>
                            <select name="low_stock_alert" id="low_stock_alert"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="5" {{ old('low_stock_alert', 10) == 5 ? 'selected' : '' }}>5 Units</option>
                                <option value="10" {{ old('low_stock_alert', 10) == 10 ? 'selected' : '' }}>10 Units</option>
                                <option value="20" {{ old('low_stock_alert') == 20 ? 'selected' : '' }}>20 Units</option>
                                <option value="50" {{ old('low_stock_alert') == 50 ? 'selected' : '' }}>50 Units</option>
                                <option value="100" {{ old('low_stock_alert') == 100 ? 'selected' : '' }}>100 Units</option>
                            </select>
                        </div>

                        {{-- BACKORDERS --}}
                        <div class="flex items-center gap-3 sm:pt-7">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="allow_backorders" value="1"
                                    {{ old('allow_backorders') ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-300 rounded-full peer peer-checked:bg-blue-600
                                    after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                    after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all
                                    peer-checked:after:translate-x-5"></div>
                            </label>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Allow Backorders</p>
                                <p class="text-xs text-gray-500">Continue selling when stock is out.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="border-t border-gray-200"></div>


                <div class="border-t border-gray-200"></div>

                {{-- OFFER VALIDITY --}}
                <section>
                    <div class="flex items-center gap-2 mb-5">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-900">Offer Validity & Policy</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Offer Start Date <span class="text-gray-400 font-normal">(Optional)</span>
                            </label>
                            <input type="date" name="offer_start_date" id="offer_start_date"
                                value="{{ old('offer_start_date') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Offer End Date <span class="text-gray-400 font-normal">(Optional)</span>
                            </label>
                            <input type="date" name="offer_end_date" id="offer_end_date"
                                value="{{ old('offer_end_date') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex items-center gap-2 xl:pt-7">
                            <input type="checkbox" name="same_price_for_variations" id="same_price_for_variations"
                                value="1" {{ old('same_price_for_variations', '1') ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="same_price_for_variations" class="text-sm font-medium text-gray-800">
                                Apply same price for all variations
                            </label>
                        </div>
                    </div>
                </section>

            </div>
        </div>

        {{-- RIGHT SIDEBAR --}}
        <div class="space-y-5">

            {{-- QUICK GUIDE --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-blue-50 border-b border-gray-200 px-4 py-3">
                    <h3 class="font-bold text-gray-900">💡 Offer & Pricing - Quick Guide</h3>
                </div>

                <div class="p-4 space-y-3 text-sm text-gray-700">
                    <p>✅ Set a competitive Selling Price.</p>
                    <p>✅ Add the MRP printed on the product.</p>
                    <p>✅ Enter available stock quantity.</p>
                    <p>✅ Set the correct GST rate.</p>
                    <p>✅ Add offer dates if the price is temporary.</p>
                </div>
            </div>

            {{-- PRICE PREVIEW --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                    <h3 class="font-bold text-gray-900">Price Preview (Customer View)</h3>
                </div>

                <div class="p-4">
                    <div class="font-bold text-lg text-gray-900 mb-4">
                        Zil Connection Price Preview
                        <span class="text-orange-500">.</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <span id="listingSellingPrice" class="text-2xl font-bold text-red-700">₹0</span>
                            <span id="listingMrp" class="text-sm text-gray-500 line-through">₹0</span>
                            <span id="listingDiscount" class="text-xs font-bold text-red-600">0% Off</span>
                        </div>

                        <p class="text-xs text-gray-500">Inclusive of applicable GST</p>

                        <div class="border-t border-gray-100 pt-3 text-sm text-gray-600">
                            Available Stock:
                            <strong id="listingStock" class="text-gray-900">0</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- IMPORTANT TIPS --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-amber-50 border-b border-gray-200 px-4 py-3">
                    <h3 class="font-bold text-gray-900">⚠️ Important Tips</h3>
                </div>

                <ul class="p-4 space-y-2 text-sm text-gray-700 list-disc pl-8">
                    <li>MRP should be equal to or higher than the Selling Price.</li>
                    <li>Enter the correct stock quantity.</li>
                    <li>Choose the correct GST rate for your product.</li>
                    <li>Check offer dates before saving.</li>
                </ul>
            </div>

        </div>
    </div>
</div>
