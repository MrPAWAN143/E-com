
{{-- STEP 4: SEO & SEARCH ENGINE SETTINGS --}}
<div class="step-panel grid grid-cols-1 xl:grid-cols-4 gap-6" data-step="4">

    {{-- LEFT: SEO FORM --}}
    <div class="xl:col-span-3 bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

        {{-- HEADER --}}
        <div class="flex items-center gap-3 mb-6 pb-5 border-b border-gray-300">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-400">
                <x-heroicon-o-magnifying-glass class="w-7 h-7 text-white" />
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">SEO & Search Engine Settings</h2>
                <p class="text-sm text-gray-500">Optimize your category page for search engines.</p>
            </div>
        </div>

        {{-- BASIC SEO --}}
        <div class="mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">Basic SEO Information</h3>
            <p class="text-xs text-gray-500 mb-5">Add the information search engines can use to understand your category.</p>

            {{-- META TITLE --}}
            <div class="mb-5">
                <div class="flex items-center justify-between gap-3 mb-1">
                    <label class="block text-md font-bold text-gray-900">
                        Meta Title <span class="text-red-800">*</span>
                    </label>
                    <span id="metaTitleCount" class="text-xs text-gray-500">0 / 60</span>
                </div>

                <input type="text"
                       name="meta_title"
                       id="meta_title"
                       maxlength="60"
                       placeholder="Example: Men's Fashion Online | Your Store"
                       class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                <p class="text-xs text-gray-500 mt-1">Recommended length: 50–60 characters.</p>
                <p class="err hidden mt-1 text-xs text-red-800" id="meta_title_error"></p>
            </div>

            {{-- META DESCRIPTION --}}
            <div class="mb-5">
                <div class="flex items-center justify-between gap-3 mb-1">
                    <label class="block text-md font-bold text-gray-900">
                        Meta Description <span class="text-red-800">*</span>
                    </label>
                    <span id="metaDescriptionCount" class="text-xs text-gray-500">0 / 160</span>
                </div>

                <textarea name="meta_description"
                          id="meta_description"
                          rows="4"
                          maxlength="160"
                          placeholder="Write a short description of this category..."
                          class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"></textarea>

                <p class="text-xs text-gray-500 mt-1">Recommended length: 140–160 characters.</p>
                <p class="err hidden mt-1 text-xs text-red-800" id="meta_description_error"></p>
            </div>

            {{-- FOCUS KEYWORD --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Focus Keyword
                    </label>

                    <input type="text"
                           name="focus_keyword"
                           id="focus_keyword"
                           placeholder="Example: men's fashion"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">Main keyword you want this category to target.</p>
                </div>

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Additional Keywords
                    </label>

                    <input type="text"
                           name="additional_keywords"
                           id="additional_keywords"
                           placeholder="shirts, jeans, men's clothing"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">Separate keywords with commas.</p>
                </div>
            </div>
        </div>

        {{-- URL SETTINGS --}}
        <div class="border-t border-gray-300 pt-6 mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">URL Settings</h3>
            <p class="text-xs text-gray-500 mb-5">Control the search-friendly URL of this category.</p>

            <div class="mb-5">
                <label class="block mb-1 text-md font-bold text-gray-900">
                    SEO URL / Slug
                </label>

                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text"
                           name="seo_slug"
                           id="seo_slug"
                           placeholder="mens-fashion"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <button type="button"
                            id="generateSeoSlug"
                            class="px-4 py-2.5 bg-orange-400 hover:bg-orange-500 text-white text-sm font-semibold rounded-lg whitespace-nowrap">
                        Generate Slug
                    </button>
                </div>

                <p class="text-xs text-gray-500 mt-1">Use lowercase letters, numbers and hyphens.</p>
            </div>

            <div class="mb-5">
                <label class="block mb-1 text-md font-bold text-gray-900">
                    Canonical URL
                </label>

                <input type="url"
                       name="canonical_url"
                       id="canonical_url"
                       placeholder="https://example.com/categories/mens-fashion"
                       class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                <p class="text-xs text-gray-500 mt-1">
                    Optional. Use this when another URL should be treated as the preferred version.
                </p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                <p class="text-xs font-semibold text-gray-500 mb-1">CATEGORY URL PREVIEW</p>
                <p id="seoUrlPreview" class="text-sm text-blue-700 break-all">
                    https://yourstore.com/categories/category-name
                </p>
            </div>
        </div>

        {{-- SEARCH ENGINE SETTINGS --}}
        <div class="border-t border-gray-300 pt-6 mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">Search Engine Visibility</h3>
            <p class="text-xs text-gray-500 mb-5">Choose how search engines should handle this category.</p>

            <div class="space-y-5">

                {{-- INDEX --}}
                <label class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-gray-900">Allow Search Engine Indexing</p>
                        <p class="text-xs text-gray-500">Allow Google and other search engines to show this page in results.</p>
                    </div>

                    <input type="checkbox"
                           name="allow_indexing"
                           value="1"
                           checked
                           class="sr-only peer">

                    <span class="relative w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-500
                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                 after:bg-white after:rounded-full after:h-5 after:w-5
                                 after:transition-all peer-checked:after:translate-x-5"></span>
                </label>

                {{-- FOLLOW --}}
                <label class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-gray-900">Allow Link Following</p>
                        <p class="text-xs text-gray-500">Allow search engines to follow links on this category page.</p>
                    </div>

                    <input type="checkbox"
                           name="allow_follow"
                           value="1"
                           checked
                           class="sr-only peer">

                    <span class="relative w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-500
                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                 after:bg-white after:rounded-full after:h-5 after:w-5
                                 after:transition-all peer-checked:after:translate-x-5"></span>
                </label>

            </div>
        </div>

        {{-- SOCIAL MEDIA SEO --}}
        <div class="border-t border-gray-300 pt-6">
            <h3 class="text-base font-bold text-gray-900 mb-1">Social Media Sharing</h3>
            <p class="text-xs text-gray-500 mb-5">Customize how your category looks when shared on social media.</p>

            <div class="space-y-5">

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Social Share Title
                    </label>

                    <input type="text"
                           name="og_title"
                           id="og_title"
                           maxlength="100"
                           placeholder="Title shown when sharing this category"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                </div>

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Social Share Description
                    </label>

                    <textarea name="og_description"
                              id="og_description"
                              rows="3"
                              maxlength="200"
                              placeholder="Description shown when sharing this category"
                              class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5"></textarea>
                </div>

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Social Share Image
                    </label>

                    <input type="file"
                           name="og_image"
                           id="og_image"
                           accept="image/jpeg,image/png,image/webp"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">
                        Recommended size: 1200 × 630 px. JPG, PNG or WEBP.
                    </p>
                </div>

                <div class="w-full max-w-md border border-gray-200 rounded-lg overflow-hidden">
                    <div class="h-36 bg-gray-100 flex items-center justify-center overflow-hidden">
                        <img id="ogImagePreview"
                             src=""
                             alt="Social sharing image preview"
                             class="hidden w-full h-full object-cover">

                        <span id="ogImagePlaceholder" class="text-xs text-gray-400">
                            Social image preview
                        </span>
                    </div>

                    <div class="p-3">
                        <p id="ogTitlePreview" class="text-sm font-bold text-gray-900">
                            Social share title
                        </p>
                        <p id="ogDescriptionPreview" class="text-xs text-gray-500 mt-1">
                            Your social sharing description will appear here.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- RIGHT: SEO PREVIEW --}}
    <div class="xl:col-span-1 bg-white border border-gray-400 rounded-xl p-5 sticky top-5 h-fit">

        <h3 class="text-base font-bold text-gray-900 mb-4">SEO Preview</h3>

        {{-- GOOGLE PREVIEW --}}
        <div class="border border-gray-200 rounded-lg p-3">
            <p class="text-xs text-gray-500 mb-2">GOOGLE SEARCH PREVIEW</p>

            <p class="text-xs text-green-700 break-all">
                yourstore.com › categories
            </p>

            <h4 id="googleTitlePreview"
                class="text-base text-blue-700 font-medium mt-1 leading-snug">
                Category Meta Title
            </h4>

            <p id="googleDescriptionPreview"
               class="text-xs text-gray-600 mt-2 leading-relaxed">
                Your category meta description will appear here. Add a useful description to explain this category.
            </p>
        </div>

        {{-- SEO COUNTS --}}
        <div class="mt-5 border-t border-gray-200 pt-4">
            <h4 class="text-sm font-bold text-gray-900 mb-3">SEO Length</h4>

            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-gray-600">Meta Title</span>
                <span id="sideTitleCount" class="text-xs font-semibold text-gray-800">0 / 60</span>
            </div>

            <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mb-4">
                <div id="titleProgress" class="h-full bg-orange-400 rounded-full" style="width: 0%"></div>
            </div>

            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-gray-600">Meta Description</span>
                <span id="sideDescriptionCount" class="text-xs font-semibold text-gray-800">0 / 160</span>
            </div>

            <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                <div id="descriptionProgress" class="h-full bg-orange-400 rounded-full" style="width: 0%"></div>
            </div>
        </div>

        {{-- INDEXING STATUS --}}
        <div class="mt-5 border-t border-gray-200 pt-4">
            <h4 class="text-sm font-bold text-gray-900 mb-2">Search Visibility</h4>

            <p id="indexingStatus" class="text-xs text-green-700">
                <span class="font-semibold">Index:</span> Allowed
            </p>

            <p id="followStatus" class="text-xs text-green-700 mt-1">
                <span class="font-semibold">Follow:</span> Allowed
            </p>
        </div>

    </div>

</div>

{{-- SEO PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const metaTitle = document.getElementById('meta_title');
    const metaDescription = document.getElementById('meta_description');
    const seoSlug = document.getElementById('seo_slug');

    function updateSEO() {
        const title = metaTitle.value.trim();
        const description = metaDescription.value.trim();

        document.getElementById('googleTitlePreview').textContent =
            title || 'Category Meta Title';

        document.getElementById('googleDescriptionPreview').textContent =
            description || 'Your category meta description will appear here. Add a useful description to explain this category.';

        document.getElementById('metaTitleCount').textContent = `${metaTitle.value.length} / 60`;
        document.getElementById('sideTitleCount').textContent = `${metaTitle.value.length} / 60`;

        document.getElementById('metaDescriptionCount').textContent = `${metaDescription.value.length} / 160`;
        document.getElementById('sideDescriptionCount').textContent = `${metaDescription.value.length} / 160`;

        document.getElementById('titleProgress').style.width =
            Math.min((metaTitle.value.length / 60) * 100, 100) + '%';

        document.getElementById('descriptionProgress').style.width =
            Math.min((metaDescription.value.length / 160) * 100, 100) + '%';

        document.getElementById('ogTitlePreview').textContent =
            document.getElementById('og_title').value.trim() || 'Social share title';

        document.getElementById('ogDescriptionPreview').textContent =
            document.getElementById('og_description').value.trim() ||
            'Your social sharing description will appear here.';
    }

    function updateURL() {
        const slug = seoSlug.value.trim();

        document.getElementById('seoUrlPreview').textContent =
            'https://yourstore.com/categories/' + (slug || 'category-name');
    }

    function updateIndexing() {
        const index = document.querySelector('[name="allow_indexing"]');
        const follow = document.querySelector('[name="allow_follow"]');

        document.getElementById('indexingStatus').innerHTML =
            '<span class="font-semibold">Index:</span> ' + (index.checked ? 'Allowed' : 'Blocked');

        document.getElementById('followStatus').innerHTML =
            '<span class="font-semibold">Follow:</span> ' + (follow.checked ? 'Allowed' : 'Blocked');

        document.getElementById('indexingStatus').className =
            'text-xs ' + (index.checked ? 'text-green-700' : 'text-red-700');

        document.getElementById('followStatus').className =
            'text-xs ' + (follow.checked ? 'text-green-700' : 'text-red-700');
    }

    metaTitle.addEventListener('input', updateSEO);
    metaDescription.addEventListener('input', updateSEO);

    document.getElementById('og_title').addEventListener('input', updateSEO);
    document.getElementById('og_description').addEventListener('input', updateSEO);

    seoSlug.addEventListener('input', updateURL);

    document.getElementById('generateSeoSlug').addEventListener('click', function () {
        // Uses Step 1 category name as the slug source.
        const categoryName = document.querySelector('[name="name"]')?.value || '';

        seoSlug.value = categoryName
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        updateURL();
    });

    document.querySelector('[name="allow_indexing"]').addEventListener('change', updateIndexing);
    document.querySelector('[name="allow_follow"]').addEventListener('change', updateIndexing);

    // Social image preview
    document.getElementById('og_image').addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Please upload a JPG, PNG or WEBP image.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            const preview = document.getElementById('ogImagePreview');

            preview.src = event.target.result;
            preview.classList.remove('hidden');

            document.getElementById('ogImagePlaceholder').classList.add('hidden');
        };

        reader.readAsDataURL(file);
    });

    updateSEO();
    updateURL();
    updateIndexing();

});
</script>
