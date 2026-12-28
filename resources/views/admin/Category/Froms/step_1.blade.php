{{-- STEP 1: BASIC INFORMATION --}}
<div class="step-panel grid grid-cols-1 xl:grid-cols-4 gap-6" data-step="1">

    {{-- LEFT: CATEGORY FORM --}}
    <div class="xl:col-span-3 bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-400 text-orange-400">
              <x-heroicon-o-information-circle class="w-7 h-7 text-white" />
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">1. Basic Information</h3>
                <p class="text-sm text-gray-500">Enter the basic details about this category.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- LEFT COLUMN --}}
            <div class="space-y-5">

                {{-- Category Name --}}
                <div>
                    <label for="name" class="block mb-1 text-md font-bold text-gray-900">
                        Category Name <span class="text-red-800">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"
                        placeholder="Enter category name" required>
                    <p class="text-xs text-gray-500 mt-1">This will be shown to customers.</p>
                    <p class="err hidden mt-1 text-xs text-red-800" data-for="name">
                        Category name is required.
                    </p>
                </div>

                {{-- Display Name --}}
                <div>
                    <label for="display_name" class="block mb-1 text-md font-bold text-gray-900">
                        Category Display Name
                    </label>
                    <input type="text" name="display_name" id="display_name"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"
                        placeholder="Enter display name">
                    <p class="text-xs text-gray-500 mt-1">A friendly name for storefront display.</p>
                </div>

                {{-- Slug --}}
                <div>
                    <label for="slug" class="block mb-1 text-md font-bold text-gray-900">
                        Slug <span class="text-red-800">*</span>
                    </label>
                    <div class="flex gap-2">
                        <input type="text" name="slug" id="slug"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"
                            placeholder="category-slug" required>
                        <button type="button" id="generateSlug"
                            class="shrink-0 px-3 py-2.5 text-sm font-medium text-orange-600 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100">
                            <i class="fas fa-sync-alt mr-1"></i> Generate
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Unique URL-friendly name.</p>
                    <p class="err hidden mt-1 text-xs text-red-800" data-for="slug">
                        Category slug is required.
                    </p>
                </div>

                {{-- Category Code --}}
                <div>
                    <label for="category_code" class="block mb-1 text-md font-bold text-gray-900">
                        Category Code
                    </label>
                    <input type="text" name="category_code" id="category_code"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"
                        placeholder="e.g. CAT001">
                    <p class="text-xs text-gray-500 mt-1">Internal identification code.</p>
                </div>

                {{-- Short Description --}}
                <div>
                    <label for="short_description" class="block mb-1 text-md font-bold text-gray-900">
                        Short Description
                    </label>
                    <textarea name="short_description" id="short_description" rows="3" maxlength="255"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5 resize-none"
                        placeholder="Write a short category description..."></textarea>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Brief description for customers.</p>
                        <span class="text-xs text-gray-400" id="shortCount">0/255</span>
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="space-y-5">

                {{-- Full Description --}}
                <div>
                    <label for="description" class="block mb-1 text-md font-bold text-gray-900">
                        Full Description
                    </label>

                    <textarea name="description" id="description" rows="9"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg  focus:outline-orange-300  block w-full p-3"
                        placeholder="Write detailed category information..."></textarea>

                    <p class="text-xs text-gray-500 mt-1">
                        Provide detailed information about this category.
                    </p>
                </div>

                {{-- Category Type --}}
                <div>
                    <label class="block mb-3 text-md font-bold text-gray-900">
                        Category Type <span class="text-red-800">*</span>
                    </label>

                    <div class="space-y-3">
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="radio" name="category_type" value="physical" checked
                                class="w-4 h-4 text-orange-600 focus:ring-orange-500">
                            Physical Products
                        </label>

                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="radio" name="category_type" value="digital"
                                class="w-4 h-4 text-orange-600 focus:ring-orange-500">
                            Digital Products
                        </label>

                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="radio" name="category_type" value="service"
                                class="w-4 h-4 text-orange-600 focus:ring-orange-500">
                            Services
                        </label>
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block mb-3 text-md font-bold text-gray-900">Status</label>
                    <div class="flex flex-wrap gap-2">
                        <label class="flex items-center gap-2 px-3 py-2 rounded-full bg-green-100 border border-green-600 text-green-700 text-sm cursor-pointer">
                            <input type="radio" name="status" value="active" checked
                                class="text-green-600 focus:ring-green-900">
                            Active
                        </label>

                        <label class="flex items-center gap-2 px-3 py-2 rounded-full bg-gray-50 border border-gray-400 text-gray-700 text-sm cursor-pointer">
                            <input type="radio" name="status" value="inactive"
                                class="text-gray-600 focus:ring-gray-500">
                            Inactive
                        </label>

                        <label class="flex items-center gap-2 px-3 py-2 rounded-full bg-gray-50 border border-gray-400 text-gray-700 text-sm cursor-pointer">
                            <input type="radio" name="status" value="draft"
                                class="text-gray-600 focus:ring-gray-500">
                            Draft
                        </label>
                    </div>
                </div>

                {{-- Visibility --}}
                <div>
                    <label class="block mb-3 text-md font-bold text-gray-900">Visibility</label>
                    <div class="flex gap-5">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="visibility" value="public" checked
                                class="text-orange-600 focus:ring-orange-500">
                            Public
                        </label>
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="visibility" value="private"
                                class="text-orange-600 focus:ring-orange-500">
                            Private
                        </label>
                    </div>
                </div>

                {{-- Toggle Settings --}}
                <div class="space-y-4">

                    @foreach([
                    'is_featured' => 'Featured Category',
                    'show_on_homepage' => 'Show on Homepage',
                    'allow_products' => 'Allow Products',
                    'allow_subcategories' => 'Allow Subcategories',
                    ] as $field => $label)

                    <div class="flex items-center justify-between gap-3">
                        <label for="{{ $field }}" class="text-md font-bold text-gray-800">
                            {{ $label }}
                        </label>

                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="{{ $field }}" id="{{ $field }}"
                                value="1" checked class="sr-only peer">

                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-orange-500
                                    after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                    after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all
                                    peer-checked:after:translate-x-5">
                            </div>
                        </label>
                    </div>

                    @endforeach

                </div>

                {{-- Internal Notes --}}
                <div>
                    <label for="admin_notes" class="block mb-1 text-md font-bold text-gray-900">
                        Internal Admin Notes
                    </label>
                    <textarea name="admin_notes" id="admin_notes" rows="2" maxlength="500"
                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5 resize-none"
                        placeholder="Add private notes for admin..."></textarea>
                    <p class="text-xs text-gray-500 mt-1">Visible only to administrators.</p>
                </div>

            </div>
        </div>
    </div>

    {{-- RIGHT: CATEGORY PREVIEW --}}
    <div class="xl:col-span-1">
        <div class="bg-white border border-gray-400 rounded-xl p-5 sticky top-5">

            <div class="flex items-center gap-2 mb-5 pb-3 border-b border-gray-100">
                <i class="fas fa-eye text-gray-600"></i>
                <h3 class="text-base font-bold text-gray-900">Category Preview</h3>
            </div>

            {{-- Preview Image --}}
            <div class="w-full h-48 bg-gray-100 rounded-lg overflow-hidden mb-4 flex items-center justify-center">
                <img id="categoryPreviewImage"
                    src="https://placehold.co/600x400/eaf2ff/334155?text=Category+Image"
                    alt="Category preview"
                    class="w-full h-full object-cover">
            </div>

            <h4 id="previewName" class="text-xl font-bold text-gray-900 mb-2">
                Category Name
            </h4>

            <p id="previewDescription" class="text-sm text-gray-600 leading-relaxed mb-4">
                Your category description will appear here.
            </p>

            <div class="mb-4">
                <span id="previewStatus"
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                    <i class="fas fa-check-circle"></i> Active
                </span>
            </div>

            <div class="pt-4 border-t border-gray-400">
                <p class="text-md font-bold text-gray-800 mb-2">
                    <i class="fas fa-link mr-2"></i>Category URL
                </p>
                <p id="previewUrl" class="text-sm text-blue-600 break-all">
                    /categories/category-name
                </p>
            </div>

        </div>
    </div>

</div>