
{{-- STEP 2: CATEGORY STRUCTURE --}}
<div class="step-panel hidden grid grid-cols-1 xl:grid-cols-4 gap-6" data-step="2">

    {{-- LEFT: CATEGORY STRUCTURE FORM --}}
    <div class="xl:col-span-3 bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-400">
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">2. Category Structure</h3>
                <p class="text-sm text-gray-500">Select the parent category and organize your category hierarchy.</p>
            </div>
        </div>

        <div class="space-y-5">

            {{-- Parent Category --}}
            <div>
                <label for="parent_category_id" class="block mb-1 text-md font-bold text-gray-900">
                    Parent Category
                </label>

                <select name="parent_category_id" id="parent_category_id"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <option value="">None (Create Main Category)</option>
                    {{-- Load existing main categories from database --}}
                    <option value="1">Fashion</option>
                    <option value="2">Electronics</option>
                    <option value="3">Home & Living</option>
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    Leave empty if you are creating a main category.
                </p>
            </div>

            {{-- Category Level --}}
            <div>
                <label for="category_level" class="block mb-1 text-md font-bold text-gray-900">
                    Category Level
                </label>

                <select name="category_level" id="category_level"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <option value="1">Level 1 - Main Category</option>
                    <option value="2">Level 2 - Subcategory</option>
                    <option value="3">Level 3 - Child Category</option>
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    Select the category hierarchy level.
                </p>
            </div>

            {{-- Display Order --}}
            <div>
                <label for="sort_order" class="block mb-1 text-md font-bold text-gray-900">
                    Display Order
                </label>

                <input type="number" name="sort_order" id="sort_order" value="0" min="0"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"
                    placeholder="Enter display order">

                <p class="text-xs text-gray-500 mt-1">
                    Lower numbers appear first in category listings.
                </p>
            </div>

            {{-- Allow Subcategories --}}
            <div class="flex items-center justify-between gap-3 border border-gray-300 rounded-lg p-4">
                <div>
                    <label for="allow_subcategories" class="text-md font-bold text-gray-800">
                        Allow Subcategories
                    </label>
                    <p class="text-xs text-gray-500 mt-1">
                        Allow child categories under this category.
                    </p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="allow_subcategories" id="allow_subcategories"
                        value="1" checked class="sr-only peer">

                    <div class="w-10 h-5 bg-gray-300 rounded-full peer peer-checked:bg-orange-500
                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                        after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all
                        peer-checked:after:translate-x-5">
                    </div>
                </label>
            </div>

        </div>
    </div>

    {{-- RIGHT: CATEGORY PREVIEW --}}
    <div class="xl:col-span-1">
        <div class="bg-white border border-gray-400 rounded-xl p-5 sticky top-5">

            <div class="flex items-center gap-2 mb-5 pb-3 border-b border-gray-100">
                <x-heroicon-o-eye class="w-6 h-6 text-gray-600" />
                <h3 class="text-base font-bold text-gray-900">Category Structure Preview</h3>
            </div>

            <div class="space-y-4">

                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Name</p>
                    <p id="structureCategoryName" class="text-sm font-bold text-gray-900">New Category</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Parent Category</p>
                    <p id="structureParentName" class="text-sm font-semibold text-gray-800">None</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Category Level</p>
                    <p id="structureLevel" class="text-sm font-semibold text-gray-800">Level 1</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Display Order</p>
                    <p id="structureSortOrder" class="text-sm font-semibold text-gray-800">0</p>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <p class="text-xs text-gray-500 mb-2">Category Hierarchy</p>
                    <div id="structurePath" class="text-sm text-gray-700 break-words">
                        Home / New Category
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
