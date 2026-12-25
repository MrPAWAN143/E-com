
{{-- STEP 3: CATEGORY IMAGES & MEDIA --}}
<div class="step-panel grid grid-cols-1 xl:grid-cols-4 gap-6" data-step="3">

    {{-- LEFT: MEDIA FORM --}}
    <div class="xl:col-span-3 bg-white border border-gray-400 rounded-xl p-5 sm:p-6">

        {{-- HEADER --}}
        <div class="flex items-center gap-3 mb-6 pb-5 border-b border-gray-300">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-400">
                <x-heroicon-o-photo class="w-7 h-7 text-white" />
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Category Images & Media</h2>
                <p class="text-sm text-gray-500">Upload images and banners for your category.</p>
            </div>
        </div>

        {{-- CATEGORY IMAGE --}}
        <div class="mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">Category Image</h3>
            <p class="text-xs text-gray-500 mb-4">Main image used to represent this category.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Category Image <span class="text-red-800">*</span>
                    </label>

                    <input type="file"
                           name="category_image"
                           id="category_image"
                           accept="image/jpeg,image/png,image/webp"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">
                        JPG, PNG or WEBP. Recommended size: 600 × 600 px.
                    </p>
                    <p class="err hidden mt-1 text-xs text-red-800" id="category_image_error"></p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-28 h-28 border border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 overflow-hidden">
                        <img id="categoryImagePreview"
                             src=""
                             alt="Category image preview"
                             class="hidden w-full h-full object-cover">

                        <span id="categoryImagePlaceholder" class="text-xs text-gray-400 text-center px-2">
                            Image Preview
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Preview</p>
                        <p class="text-xs text-gray-500 mt-1">Your uploaded category image will appear here.</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- CATEGORY THUMBNAIL --}}
        <div class="border-t border-gray-300 pt-6 mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">Category Thumbnail</h3>
            <p class="text-xs text-gray-500 mb-4">Small image displayed in category cards and listings.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Thumbnail Image
                    </label>

                    <input type="file"
                           name="category_thumbnail"
                           id="category_thumbnail"
                           accept="image/jpeg,image/png,image/webp"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">
                        Recommended size: 300 × 300 px. Optional.
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-28 h-28 border border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 overflow-hidden">
                        <img id="thumbnailImagePreview"
                             src=""
                             alt="Thumbnail preview"
                             class="hidden w-full h-full object-cover">

                        <span id="thumbnailImagePlaceholder" class="text-xs text-gray-400 text-center px-2">
                            Thumbnail Preview
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- CATEGORY BANNER --}}
        <div class="border-t border-gray-300 pt-6 mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-1">Category Banner</h3>
            <p class="text-xs text-gray-500 mb-4">Large banner displayed on the category page.</p>

            <div>
                <label class="block mb-1 text-md font-bold text-gray-900">
                    Desktop Banner
                </label>

                <input type="file"
                       name="category_banner"
                       id="category_banner"
                       accept="image/jpeg,image/png,image/webp"
                       class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">

                <p class="text-xs text-gray-500 mt-1">
                    Recommended size: 1600 × 500 px. Optional.
                </p>
            </div>

            <div class="mt-4 w-full h-40 border border-dashed border-gray-300 rounded-lg bg-gray-50 flex items-center justify-center overflow-hidden">
                <img id="bannerImagePreview"
                     src=""
                     alt="Banner preview"
                     class="hidden w-full h-full object-cover">

                <span id="bannerImagePlaceholder" class="text-sm text-gray-400">
                    Desktop Banner Preview
                </span>
            </div>

            <div class="mt-5">
                <label class="block mb-1 text-md font-bold text-gray-900">
                    Mobile Banner
                </label>

                <input type="file"
                       name="mobile_category_banner"
                       id="mobile_category_banner"
                       accept="image/jpeg,image/png,image/webp"
                       class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">

                <p class="text-xs text-gray-500 mt-1">
                    Recommended size: 768 × 500 px. Optional.
                </p>
            </div>
        </div>

        {{-- IMAGE SEO SETTINGS --}}
        <div class="border-t border-gray-300 pt-6">
            <h3 class="text-base font-bold text-gray-900 mb-4">Image SEO & Display Settings</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Image Alt Text
                    </label>

                    <input type="text"
                           name="image_alt_text"
                           id="image_alt_text"
                           maxlength="255"
                           placeholder="Example: Men's Fashion Category"
                           class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">

                    <p class="text-xs text-gray-500 mt-1">
                        Describe the category image for search engines and accessibility.
                    </p>
                </div>

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Image Position
                    </label>

                    <select name="image_position"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                        <option value="center">Center</option>
                        <option value="top">Top</option>
                        <option value="bottom">Bottom</option>
                        <option value="left">Left</option>
                        <option value="right">Right</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 text-md font-bold text-gray-900">
                        Image Fit
                    </label>

                    <select name="image_fit"
                            class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-orange-300 block w-full p-2.5">
                        <option value="cover">Cover</option>
                        <option value="contain">Contain</option>
                        <option value="fill">Fill</option>
                    </select>
                </div>

            </div>

            {{-- TOGGLES --}}
            <div class="mt-6 space-y-4">

                <label class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-gray-900">Show Category Image</p>
                        <p class="text-xs text-gray-500">Display the main image on the category page.</p>
                    </div>

                    <input type="checkbox" name="show_category_image" value="1" checked class="sr-only peer">
                    <span class="relative w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-500
                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                 after:bg-white after:rounded-full after:h-5 after:w-5
                                 after:transition-all peer-checked:after:translate-x-5"></span>
                </label>

                <label class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-gray-900">Show Category Banner</p>
                        <p class="text-xs text-gray-500">Display the banner on the category page.</p>
                    </div>

                    <input type="checkbox" name="show_category_banner" value="1" checked class="sr-only peer">
                    <span class="relative w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-orange-500
                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                 after:bg-white after:rounded-full after:h-5 after:w-5
                                 after:transition-all peer-checked:after:translate-x-5"></span>
                </label>

            </div>
        </div>

    </div>

    {{-- RIGHT: MEDIA PREVIEW --}}
    <div class="xl:col-span-1 bg-white border border-gray-400 rounded-xl p-5 sticky top-5 h-fit">

        <h3 class="text-base font-bold text-gray-900 mb-4">Media Preview</h3>

        <div class="mb-5">
            <p class="text-xs font-semibold text-gray-500 mb-2">CATEGORY IMAGE</p>

            <div class="w-full aspect-square rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden">
                <img id="sideCategoryImage"
                     src=""
                     alt="Category preview"
                     class="hidden w-full h-full object-cover">

                <span id="sideCategoryPlaceholder" class="text-xs text-gray-400">
                    No image uploaded
                </span>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold text-gray-500 mb-2">CATEGORY BANNER</p>

            <div class="w-full h-24 rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden">
                <img id="sideCategoryBanner"
                     src=""
                     alt="Banner preview"
                     class="hidden w-full h-full object-cover">

                <span id="sideBannerPlaceholder" class="text-xs text-gray-400">
                    No banner uploaded
                </span>
            </div>
        </div>

        <div class="mt-5 border-t border-gray-200 pt-4">
            <p class="text-xs text-gray-500 mb-1">SUPPORTED FORMATS</p>
            <p class="text-sm font-semibold text-gray-800">JPG, PNG, WEBP</p>

            <p class="text-xs text-gray-500 mt-3 mb-1">IMAGE ALT TEXT</p>
            <p id="sideImageAlt" class="text-sm text-gray-700 break-words">Not added</p>
        </div>

    </div>

</div>

{{-- IMAGE PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    function previewImage(inputId, previewId, placeholderId, sidePreviewId = null, sidePlaceholderId = null) {
        const input = document.getElementById(inputId);

        if (!input) return;

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                alert('Please upload a JPG, PNG or WEBP image.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                const image = document.getElementById(previewId);

                image.src = event.target.result;
                image.classList.remove('hidden');

                if (placeholderId) {
                    document.getElementById(placeholderId)?.classList.add('hidden');
                }

                if (sidePreviewId) {
                    const sideImage = document.getElementById(sidePreviewId);
                    sideImage.src = event.target.result;
                    sideImage.classList.remove('hidden');
                }

                if (sidePlaceholderId) {
                    document.getElementById(sidePlaceholderId)?.classList.add('hidden');
                }
            };

            reader.readAsDataURL(file);
        });
    }

    previewImage(
        'category_image',
        'categoryImagePreview',
        'categoryImagePlaceholder',
        'sideCategoryImage',
        'sideCategoryPlaceholder'
    );

    previewImage(
        'category_thumbnail',
        'thumbnailImagePreview',
        'thumbnailImagePlaceholder'
    );

    previewImage(
        'category_banner',
        'bannerImagePreview',
        'bannerImagePlaceholder',
        'sideCategoryBanner',
        'sideBannerPlaceholder'
    );

    previewImage(
        'mobile_category_banner',
        'bannerImagePreview',
        'bannerImagePlaceholder'
    );

    document.getElementById('image_alt_text')?.addEventListener('input', function () {
        document.getElementById('sideImageAlt').textContent = this.value || 'Not added';
    });

});
</script>
