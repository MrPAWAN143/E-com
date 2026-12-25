
{{-- STEP 5: REVIEW & SAVE CATEGORY --}}
<div class="step-panel grid grid-cols-1 xl:grid-cols-4 gap-6" data-step="5">

    {{-- LEFT: REVIEW DETAILS --}}
    <div class="xl:col-span-3 space-y-6">

        {{-- HEADER --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-400">
                    <x-heroicon-o-clipboard-document-check class="w-7 h-7 text-white" />
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Review & Save Category</h2>
                    <p class="text-sm text-gray-500">Review all category information before submitting.</p>
                </div>
            </div>

            <div class="mt-5 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <x-heroicon-o-information-circle class="w-5 h-5 text-orange-600 shrink-0" />
                    <p class="text-sm text-gray-700">
                        Please check all information carefully. You can go back to any previous step and make changes before saving.
                    </p>
                </div>
            </div>
        </div>

        {{-- BASIC INFORMATION --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

            <div class="flex items-center justify-between gap-3 border-b border-gray-300 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-information-circle class="w-6 h-6 text-orange-500" />
                    <h3 class="text-base font-bold text-gray-900">Basic Information</h3>
                </div>

                <button type="button" onclick="goToStep(1)"
                        class="text-sm font-semibold text-orange-600 hover:text-orange-700">
                    Edit
                </button>
            </div>

            <div class="flex flex-col sm:flex-row gap-5">
                <div class="w-28 h-28 shrink-0 rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center">
                    <img id="reviewCategoryImage"
                         src=""
                         alt="Category"
                         class="hidden w-full h-full object-cover">
                    <span id="reviewCategoryImagePlaceholder" class="text-xs text-gray-400 text-center px-2">
                        No Image
                    </span>
                </div>

                <div class="flex-1 min-w-0">
                    <h4 id="reviewCategoryName" class="text-lg font-bold text-gray-900">
                        Category Name
                    </h4>

                    <p id="reviewDisplayName" class="text-sm text-gray-500 mt-1">
                        Display Name
                    </p>

                    <div class="flex flex-wrap gap-2 mt-3">
                        <span id="reviewCategoryType"
                              class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">
                            Physical
                        </span>

                        <span id="reviewCategoryStatus"
                              class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-50 text-green-700">
                            Active
                        </span>

                        <span id="reviewCategoryVisibility"
                              class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                            Public
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-6">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Slug</p>
                    <p id="reviewSlug" class="text-sm font-semibold text-gray-900 break-all">-</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Code</p>
                    <p id="reviewCategoryCode" class="text-sm font-semibold text-gray-900">-</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-gray-500 mb-1">Short Description</p>
                    <p id="reviewShortDescription" class="text-sm text-gray-700">-</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-gray-500 mb-1">Description</p>
                    <div id="reviewDescription" class="text-sm text-gray-700 prose max-w-none">
                        -
                    </div>
                </div>
            </div>

        </div>

        {{-- CATEGORY STRUCTURE --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

            <div class="flex items-center justify-between gap-3 border-b border-gray-300 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-rectangle-group class="w-6 h-6 text-orange-500" />
                    <h3 class="text-base font-bold text-gray-900">Category Structure & Display</h3>
                </div>

                <button type="button" onclick="goToStep(2)"
                        class="text-sm font-semibold text-orange-600 hover:text-orange-700">
                    Edit
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Parent Category</p>
                    <p id="reviewParentCategory" class="text-sm font-semibold text-gray-900">Main Category</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Group</p>
                    <p id="reviewCategoryGroup" class="text-sm font-semibold text-gray-900">General</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Display Order</p>
                    <p id="reviewSortOrder" class="text-sm font-semibold text-gray-900">0</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Template</p>
                    <p id="reviewCategoryTemplate" class="text-sm font-semibold text-gray-900">Default</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Products Per Page</p>
                    <p id="reviewProductsPerPage" class="text-sm font-semibold text-gray-900">12</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Default Sorting</p>
                    <p id="reviewDefaultSorting" class="text-sm font-semibold text-gray-900">Recommended</p>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-5 pt-4">
                <p class="text-xs text-gray-500 mb-3">DISPLAY OPTIONS</p>
                <div id="reviewStructureOptions" class="flex flex-wrap gap-2"></div>
            </div>

        </div>

        {{-- MEDIA DETAILS --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

            <div class="flex items-center justify-between gap-3 border-b border-gray-300 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-photo class="w-6 h-6 text-orange-500" />
                    <h3 class="text-base font-bold text-gray-900">Images & Media</h3>
                </div>

                <button type="button" onclick="goToStep(3)"
                        class="text-sm font-semibold text-orange-600 hover:text-orange-700">
                    Edit
                </button>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

                <div>
                    <p class="text-xs text-gray-500 mb-2">Thumbnail</p>
                    <div class="aspect-square rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center">
                        <img id="reviewThumbnail" src="" alt="Thumbnail"
                             class="hidden w-full h-full object-cover">
                        <span id="reviewThumbnailPlaceholder" class="text-xs text-gray-400">No Image</span>
                    </div>
                </div>

                <div class="col-span-1 sm:col-span-3">
                    <p class="text-xs text-gray-500 mb-2">Desktop Banner</p>
                    <div class="h-28 rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center">
                        <img id="reviewBanner" src="" alt="Category banner"
                             class="hidden w-full h-full object-cover">
                        <span id="reviewBannerPlaceholder" class="text-xs text-gray-400">No Banner</span>
                    </div>
                </div>

            </div>

            <div class="mt-5">
                <p class="text-xs text-gray-500 mb-1">Image Alt Text</p>
                <p id="reviewImageAlt" class="text-sm text-gray-800">-</p>
            </div>

            <div class="mt-3">
                <p class="text-xs text-gray-500 mb-1">Mobile Banner</p>
                <p id="reviewMobileBanner" class="text-sm text-gray-800">Not uploaded</p>
            </div>

        </div>

        {{-- SEO DETAILS --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

            <div class="flex items-center justify-between gap-3 border-b border-gray-300 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-magnifying-glass class="w-6 h-6 text-orange-500" />
                    <h3 class="text-base font-bold text-gray-900">SEO Settings</h3>
                </div>

                <button type="button" onclick="goToStep(4)"
                        class="text-sm font-semibold text-orange-600 hover:text-orange-700">
                    Edit
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Meta Title</p>
                    <p id="reviewMetaTitle" class="text-sm font-semibold text-gray-900">-</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Meta Description</p>
                    <p id="reviewMetaDescription" class="text-sm text-gray-700">-</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Focus Keyword</p>
                        <p id="reviewFocusKeyword" class="text-sm font-semibold text-gray-900">-</p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">SEO Slug</p>
                        <p id="reviewSeoSlug" class="text-sm font-semibold text-gray-900 break-all">-</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Canonical URL</p>
                    <p id="reviewCanonicalUrl" class="text-sm text-gray-700 break-all">Not set</p>
                </div>

                <div class="flex flex-wrap gap-2 pt-2">
                    <span id="reviewIndexing" class="px-2.5 py-1 text-xs rounded-full bg-green-50 text-green-700">
                        Index Allowed
                    </span>

                    <span id="reviewFollowing" class="px-2.5 py-1 text-xs rounded-full bg-green-50 text-green-700">
                        Follow Allowed
                    </span>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-5 pt-4">
                <p class="text-xs text-gray-500 mb-2">SOCIAL SHARING</p>
                <p id="reviewOgTitle" class="text-sm font-semibold text-gray-900">-</p>
                <p id="reviewOgDescription" class="text-sm text-gray-600 mt-1">-</p>
                <p id="reviewOgImage" class="text-xs text-gray-500 mt-2">No social image uploaded</p>
            </div>

        </div>

        {{-- FINAL CONFIRMATION --}}
        <div class="bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

            <h3 class="text-base font-bold text-gray-900 mb-4">Final Confirmation</h3>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox"
                       name="confirm_category_details"
                       id="confirm_category_details"
                       value="1"
                       required
                       class="w-4 h-4 mt-1 accent-orange-500">

                <span class="text-sm text-gray-700">
                    I have reviewed the category details and confirm that the information provided is correct.
                    <span class="text-red-800">*</span>
                </span>
            </label>

            <p class="err hidden mt-2 text-xs text-red-800" id="confirm_category_error">
                Please confirm the category details before saving.
            </p>

        </div>

    </div>

    {{-- RIGHT: FINAL SUMMARY --}}
    <div class="xl:col-span-1">
        <div class="bg-white border border-gray-400 rounded-xl p-5 sticky top-5">

            <h3 class="text-base font-bold text-gray-900 mb-4">Category Summary</h3>

            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-sm text-gray-500">Basic Information</span>
                <span class="text-xs font-semibold text-green-700">Added</span>
            </div>

            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-sm text-gray-500">Category Structure</span>
                <span class="text-xs font-semibold text-green-700">Added</span>
            </div>

            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-sm text-gray-500">Images & Media</span>
                <span class="text-xs font-semibold text-green-700">Reviewed</span>
            </div>

            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-sm text-gray-500">SEO Settings</span>
                <span class="text-xs font-semibold text-green-700">Added</span>
            </div>

            <div class="mt-5 bg-gray-50 rounded-lg p-3">
                <p class="text-xs text-gray-500 mb-1">CATEGORY STATUS</p>
                <p id="reviewFinalStatus" class="text-sm font-bold text-gray-900">Draft</p>
            </div>

            <div class="mt-4">
                <p class="text-xs text-gray-500 mb-1">CATEGORY NAME</p>
                <p id="reviewSideName" class="text-sm font-bold text-gray-900 break-words">Category Name</p>
            </div>

            <div class="mt-5 border-t border-gray-200 pt-4">
                <p class="text-xs text-gray-500 leading-relaxed">
                    Once you click Save Category, your category information will be submitted to the system.
                </p>
            </div>

        </div>
    </div>

</div>
