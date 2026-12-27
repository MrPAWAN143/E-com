@extends('admin.layouts.app')

@section('title' , "Product List" )


@section('showForm')

<section class="container bg-white p-4 mx-auto">

  {{-- PAGE HEADER --}}
  <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">

    <div>
      <h2 class="text-2xl font-bold text-gray-900 ">
        Add a New Product
      </h2>
      <p class="text-sm text-gray-500 mt-1">
        Create and manage your product listing.
      </p>
    </div>

    <a href="{{ route('admin.products.index') }}"
      class="inline-flex items-center text-blue-600  hover:underline font-medium">

      Product List

      <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 14 10">
        <path stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M1 5h12m0 0L9 1m4 4L9 9" />
      </svg>
    </a>

  </div>


  {{-- PRODUCT STEP HEADER --}}
  <div class="bg-white border border-gray-300 rounded-xl p-3 sm:p-4 mb-2">


    {{-- PRODUCT STEP HEADER --}}
    <div class="mb-0">


      <div class="w-full overflow-x-auto pb-2">
        <div class="flex items-center min-w-[850px] w-full"
          id="productStepHeader">

          @php
          $productSteps = [
          1 => 'Product Details',
          2 => 'Variations',
          3 => 'Offer',
          4 => 'Images',
          5 => 'Description',
          6 => 'Keywords',
          7 => 'More Details',
          ];
          @endphp

          @foreach($productSteps as $number => $label)

          <div class="flex items-center flex-1 last:flex-none">

            {{-- STEP BUTTON --}}
            <button type="button"
              data-step-target="{{ $number }}"
              class="product-step-btn relative z-10 flex items-center justify-center gap-1 px-2 py-1 rounded-full border border-gray-200 bg-white  transition-all duration-200">

              <span class="step-number w-5 h-5 rounded-full flex items-center justify-center text-xs font-semibold shrink-0 bg-gray-100 text-gray-600">
                {{ $number }}
              </span>

              <span class="text-xs font-semibold whitespace-nowrap text-gray-700">
                {{ $label }}
              </span>

            </button>
            {{-- CONNECTING LINE --}}
            @if($number !== count($productSteps))
            <div class="step-connector flex-1 h-px bg-gray-300 w-[10px]"></div>
            @endif
          </div>

          @endforeach

        </div>
      </div>

    </div>


    {{-- PROGRESS BAR --}}
    <div class="w-full bg-gray-100 h-1.5 rounded-full mt-2 overflow-hidden">
      <div id="productStepProgress"
        class="h-full bg-orange-400 rounded-full transition-all duration-300"
        style="width: 14.28%">
      </div>
    </div>

    <div class="flex justify-between mt-2">
      <p class="text-xs text-gray-500" id="productStepLabel">
        Step 1 of 7: Product Details
      </p>
      <p class="text-xs font-semibold text-orange-600" id="productStepPercentage">
        14%
      </p>
    </div>

  </div>


  {{-- PRODUCT FORM --}}
  <form action="{{ route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    id="productWizardForm">

    @csrf

    {{-- STEP 1: PRODUCT DETAILS --}}
    @include('admin.Product.Form.step_1')

    {{-- STEP 2: VARIATIONS --}}
    @include('admin.Product.Form.step_2')

    {{-- STEP 3: OFFER & PRICING --}}
    @include('admin.Product.Form.step_3')

    {{-- STEP 4: PRODUCT IMAGES --}}
    @include('admin.Product.Form.step_4')

    {{-- STEP 5: DESCRIPTION --}}
    @include('admin.Product.Form.step_5')

    {{-- STEP 6: KEYWORDS --}}
    @include('admin.Product.Form.step_6')

    {{-- STEP 7: MORE DETAILS --}}
    @include('admin.Product.Form.step_7')



    {{-- WIZARD NAVIGATION --}}
    <div class="bg-white border border-gray-300 rounded-xl p-4 mt-6">

      <div class="flex flex-col sm:flex-row justify-between gap-3">

        {{-- PREVIOUS --}}
        <button type="button"
          id="previousProductStep"
          disabled
          class="inline-flex justify-center items-center gap-2 px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed">

          <x-heroicon-o-arrow-left class="w-4 h-4" />
          Previous
        </button>

        <div class="flex flex-col sm:flex-row gap-3">

          {{-- SAVE DRAFT --}}
          <button type="button"
            id="saveProductDraft"
            class="inline-flex justify-center items-center gap-2 px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50">

            <x-heroicon-o-document-check class="w-4 h-4" />
            Save as Draft
          </button>

          {{-- NEXT --}}
          <button type="button"
            id="nextProductStep"
            class="inline-flex justify-center items-center gap-2 px-6 py-2.5 bg-orange-400 hover:bg-orange-500 text-white rounded-lg text-sm font-semibold">

            Continue
            <x-heroicon-o-arrow-right class="w-4 h-4" />
          </button>

          {{-- FINAL SUBMIT --}}
          <button type="submit"
            id="submitProduct"
            class="hidden inline-flex justify-center items-center gap-2 px-6 py-2.5 bg-orange-400 hover:bg-orange-500 text-white rounded-lg text-sm font-semibold">

            Submit Product
            <x-heroicon-o-check class="w-4 h-4" />
          </button>

        </div>

      </div>

    </div>

  </form>


</section>
@endsection



@section('javascript')
<script>
  document.addEventListener('DOMContentLoaded', function() {

    // ==========================================
    // CONFIGURATION
    // ==========================================

    let currentStep = 2;
    const totalSteps = 7;

    const stepNames = {
      1: 'Product Details',
      2: 'Variations',
      3: 'Offer & Pricing',
      4: 'Images',
      5: 'Description',
      6: 'Keywords',
      7: 'More Details'
    };

    const stepButtons = document.querySelectorAll('.product-step-btn');
    const stepPanels = document.querySelectorAll('.step-panel');

    const previousButton = document.getElementById('previousProductStep');
    const nextButton = document.getElementById('nextProductStep');
    const submitButton = document.getElementById('submitProduct');

    const progressBar = document.getElementById('productStepProgress');
    const stepLabel = document.getElementById('productStepLabel');
    const percentageLabel = document.getElementById('productStepPercentage');

    const productForm = document.getElementById('productWizardForm');

    console.log('Step Buttons:', stepButtons.length);
    console.log('Step Panels:', stepPanels.length);
    console.log('Navigation:', {
      previous: !!previousButton,
      next: !!nextButton,
      submit: !!submitButton
    });
    // ==========================================
    // CHECK REQUIRED ELEMENTS
    // ==========================================

    if (!stepPanels.length) {
      console.error('Product wizard: No .step-panel elements found.');
      return;
    }

    if (!stepButtons.length) {
      console.warn('Product wizard: No .product-step-btn elements found.');
    }


    // ==========================================
    // SYNC CKEDITOR
    // ==========================================

    function syncEditors() {

      if (typeof CKEDITOR !== 'undefined') {

        Object.values(CKEDITOR.instances).forEach(editor => {
          editor.updateElement();
        });

      }

    }


    // ==========================================
    // VALIDATE CURRENT STEP
    // ==========================================

    function validateStep(step) {
      return true;

      syncEditors();

      const panel = document.querySelector(
        `.step-panel[data-step="${step}"]`
      );

      if (!panel) return false;

      const fields = panel.querySelectorAll(
        'input[required], select[required], textarea[required]'
      );

      for (const field of fields) {

        if (field.disabled) continue;

        // Ignore unchecked radio/checkbox fields here.
        // Native validation handles required groups.
        if (!field.checkValidity()) {

          field.reportValidity();
          field.focus();

          return false;
        }

      }

      return true;
    }


    // ==========================================
    // SHOW PRODUCT STEP
    // ==========================================

    function showProductStep(step, validateBeforeMoving = true) {

      step = Number(step);

      if (step < 1 || step > totalSteps || !Number.isInteger(step)) {
        return;
      }

      // Validate all steps between current and target
      if (validateBeforeMoving && step > currentStep) {

        for (let i = currentStep; i < step; i++) {

          if (!validateStep(i)) {
            return;
          }

        }

      }

      currentStep = step;


      // SHOW ACTIVE PANEL
      stepPanels.forEach(panel => {

        const panelStep = Number(panel.dataset.step);

        panel.classList.toggle(
          'hidden',
          panelStep !== currentStep
        );

      });


      // UPDATE STEP HEADER
      stepButtons.forEach(button => {

        const buttonStep = Number(button.dataset.stepTarget);

        const number = button.querySelector('.step-number');
        const label = button.querySelector('.step-label');

        button.classList.remove(
          'bg-orange-100',
          'border-orange-300',
          'bg-green-50',
          'border-green-400',
          'bg-white',
          'border-gray-200'
        );

        number?.classList.remove(
          'bg-orange-400',
          'bg-green-500',
          'bg-gray-100',
          'text-white',
          'text-gray-600'
        );

        label?.classList.remove(
          'text-orange-700',
          'text-green-700',
          'text-gray-700'
        );

        if (buttonStep === currentStep) {

          button.classList.add(
            'bg-orange-100',
            'border-orange-300'
          );

          number?.classList.add(
            'bg-orange-400',
            'text-white'
          );

          label?.classList.add('text-orange-700');

        } else if (buttonStep < currentStep) {

          button.classList.add(
            'bg-green-50',
            'border-green-400'
          );

          number?.classList.add(
            'bg-green-500',
            'text-white'
          );

          label?.classList.add('text-green-700');

        } else {

          button.classList.add(
            'bg-white',
            'border-gray-200'
          );

          number?.classList.add(
            'bg-gray-100',
            'text-gray-600'
          );

          label?.classList.add('text-gray-700');

        }

      });


      // UPDATE CONNECTING LINES
      document.querySelectorAll('.step-connector').forEach((line, index) => {

        line.classList.toggle(
          'bg-green-500',
          index + 1 < currentStep
        );

        line.classList.toggle(
          'bg-gray-300',
          index + 1 >= currentStep
        );

      });


      // UPDATE PROGRESS
      const percentage = Math.round(
        (currentStep / totalSteps) * 100
      );

      if (progressBar) {
        progressBar.style.width = percentage + '%';
      }

      if (stepLabel) {
        stepLabel.textContent =
          `Step ${currentStep} of ${totalSteps}: ${stepNames[currentStep]}`;
      }

      if (percentageLabel) {
        percentageLabel.textContent = percentage + '%';
      }


      // UPDATE NAVIGATION BUTTONS
      if (previousButton) {

        previousButton.disabled = currentStep === 1;

        previousButton.classList.toggle(
          'opacity-50',
          currentStep === 1
        );

        previousButton.classList.toggle(
          'cursor-not-allowed',
          currentStep === 1
        );

      }

      if (nextButton) {
        nextButton.classList.toggle(
          'hidden',
          currentStep === totalSteps
        );
      }

      if (submitButton) {

        submitButton.classList.toggle(
          'hidden',
          currentStep !== totalSteps
        );

      }


      // REFRESH STEP PREVIEWS
      if (currentStep === 2) {
        window.updateProductVariations?.();
      }

      if (currentStep === 3) {
        window.updateProductPricing?.();
      }

      if (currentStep === 4) {
        window.updateProductImages?.();
      }

      if (currentStep === 7) {
        window.updateProductReview?.();
      }


      // SCROLL TO TOP
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });

    }


    // ==========================================
    // STEP HEADER CLICK
    // ==========================================

    stepButtons.forEach(button => {

      button.addEventListener('click', function() {

        const targetStep = Number(this.dataset.stepTarget);

        showProductStep(targetStep);

      });

    });


    // ==========================================
    // NEXT BUTTON
    // ==========================================

    nextButton?.addEventListener('click', function() {

      showProductStep(currentStep + 1);

    });


    // ==========================================
    // PREVIOUS BUTTON
    // ==========================================

    previousButton?.addEventListener('click', function() {

      showProductStep(currentStep - 1, false);

    });


    // ==========================================
    // FINAL FORM VALIDATION
    // ==========================================

    productForm?.addEventListener('submit', function(event) {

      syncEditors();

      for (let step = 1; step <= totalSteps; step++) {

        if (!validateStep(step)) {

          event.preventDefault();

          showProductStep(step, false);

          setTimeout(() => {

            const panel = document.querySelector(
              `.step-panel[data-step="${step}"]`
            );

            const invalidField = panel?.querySelector(
              'input:invalid, select:invalid, textarea:invalid'
            );

            invalidField?.reportValidity();
            invalidField?.focus();

          }, 150);

          return;

        }

      }

    });


    // ==========================================
    // INITIALIZE WIZARD
    // ==========================================

    showProductStep(1, false);


    // GLOBAL FUNCTIONS
    window.showProductStep = showProductStep;
    window.validateProductStep = validateStep;

  });


  // ==========================================
  // BLADE ROUTES
  // ==========================================
</script>

<!-- Step 1: Product Details -->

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

<!-- Step 2: Variations -->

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
                <td class="p-1">
                    <input type="text"
                        name="variations[${variationIndex}][color]"
                        placeholder="Black"
                        class="w-15 border border-gray-300 rounded-lg p-1">
                </td>

                <td class="p-1">
                    <input type="text"
                        name="variations[${variationIndex}][size]"
                        placeholder="M"
                        class="w-14 border border-gray-300 rounded-lg p-1">
                </td>

                <td class="p-1">
                    <input type="text"
                        name="variations[${variationIndex}][sku]"
                        placeholder="SKU-M"
                        class="w-15 border border-gray-300 rounded-lg p-1">
                </td>

                <td class="p-1">
                    <input type="number"
                        name="variations[${variationIndex}][price]"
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
        removeButton.innerHTML = ` <x-heroicon-o-trash class="w-4 h-4" />`;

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

      const percentageText = document.getElementById('healthPercentage');

      const progressCircle =
        document.getElementById('healthProgressCircle');

      const circumference = 2 * Math.PI * 43;

      const offset = circumference - (percentage / 100) * circumference;

      percentageText.textContent = percentage + '%';

      progressCircle.style.strokeDasharray = circumference;
      progressCircle.style.strokeDashoffset = offset;

      progressCircle.style.stroke = percentage === 100 ? '#16a34a' : '#16a34a';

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

<!-- Step 3: Product Images -->

<script>
  // ==========================================
  // STEP 3: OFFER & PRICING
  // ==========================================

  document.addEventListener('DOMContentLoaded', function() {

    // ------------------------------------------
    // GET ELEMENTS
    // ------------------------------------------

    const sellingPriceInput = document.getElementById('selling_price');
    const mrpInput = document.getElementById('mrp');
    const gstRateInput = document.getElementById('gst_rate');

    const stockInput = document.getElementById('stock_quantity');
    const lowStockInput = document.getElementById('low_stock_alert');

    const discountPreview = document.getElementById('discountPreview');
    const customerPricePreview = document.getElementById('customerPricePreview');
    const priceExcludingGst = document.getElementById('priceExcludingGst');

    const listingSellingPrice = document.getElementById('listingSellingPrice');
    const listingMrp = document.getElementById('listingMrp');
    const listingDiscount = document.getElementById('listingDiscount');
    const listingStock = document.getElementById('listingStock');

    const conditionNote = document.getElementById('condition_note');
    const conditionNoteCount = document.getElementById('conditionNoteCount');

    const offerStartDate = document.getElementById('offer_start_date');
    const offerEndDate = document.getElementById('offer_end_date');

    const samePriceCheckbox = document.getElementById('same_price_for_variations');

    // ------------------------------------------
    // PRICE FORMAT
    // ------------------------------------------

    function formatPrice(value) {
      return '₹' + Number(value || 0).toLocaleString('en-IN', {
        maximumFractionDigits: 2
      });
    }

    // ------------------------------------------
    // PRICE, MRP AND DISCOUNT PREVIEW
    // ------------------------------------------

    function updatePricePreview() {

      const sellingPrice = Number(sellingPriceInput?.value) || 0;
      const mrp = Number(mrpInput?.value) || 0;
      const gstRate = Number(gstRateInput?.value) || 0;

      let discount = 0;

      if (mrp > 0 && sellingPrice >= 0 && sellingPrice <= mrp) {
        discount = ((mrp - sellingPrice) / mrp) * 100;
      }

      // Discount preview
      if (discountPreview) {
        discountPreview.textContent = Math.round(discount) + '% Off';
      }

      // Customer price including GST
      if (customerPricePreview) {
        customerPricePreview.textContent = formatPrice(sellingPrice);
      }

      // Price excluding GST
      const priceWithoutGst = sellingPrice / (1 + gstRate / 100);

      if (priceExcludingGst) {
        priceExcludingGst.value = priceWithoutGst.toFixed(2);
      }

      // Listing preview
      if (listingSellingPrice) {
        listingSellingPrice.textContent = formatPrice(sellingPrice);
      }

      if (listingMrp) {
        listingMrp.textContent = formatPrice(mrp);
      }

      if (listingDiscount) {
        listingDiscount.textContent = Math.round(discount) + '% Off';
      }

      // MRP validation
      if (mrpInput) {
        if (mrp > 0 && sellingPrice > mrp) {
          mrpInput.setCustomValidity(
            'MRP must be equal to or greater than the selling price.'
          );
        } else {
          mrpInput.setCustomValidity('');
        }
      }

      // Update listing health if available
      if (typeof window.updateListingHealth === 'function') {
        window.updateListingHealth();
      }
    }

    sellingPriceInput?.addEventListener('input', updatePricePreview);
    mrpInput?.addEventListener('input', updatePricePreview);
    gstRateInput?.addEventListener('change', updatePricePreview);

    // ------------------------------------------
    // STOCK PREVIEW
    // ------------------------------------------

    function updateStockPreview() {

      const stock = Number(stockInput?.value) || 0;

      if (listingStock) {
        listingStock.textContent = stock.toLocaleString('en-IN');
      }

      if (typeof window.updateListingHealth === 'function') {
        window.updateListingHealth();
      }
    }

    stockInput?.addEventListener('input', updateStockPreview);

    // ------------------------------------------
    // LOW STOCK ALERT
    // ------------------------------------------

    function checkLowStock() {

      if (!stockInput || !lowStockInput) return;

      const stock = Number(stockInput.value) || 0;
      const alertQuantity = Number(lowStockInput.value) || 0;

      if (stock <= alertQuantity) {
        stockInput.classList.add('border-amber-500');
      } else {
        stockInput.classList.remove('border-amber-500');
      }
    }

    stockInput?.addEventListener('input', checkLowStock);
    lowStockInput?.addEventListener('change', checkLowStock);

    // ------------------------------------------
    // CONDITION NOTE CHARACTER COUNTER
    // ------------------------------------------

    function updateConditionNoteCount() {

      if (!conditionNote || !conditionNoteCount) return;

      conditionNoteCount.textContent = conditionNote.value.length;
    }

    conditionNote?.addEventListener('input', updateConditionNoteCount);

    // ------------------------------------------
    // OFFER DATE VALIDATION
    // ------------------------------------------

    function validateOfferDates() {

      if (!offerStartDate || !offerEndDate) return;

      const startDate = offerStartDate.value;
      const endDate = offerEndDate.value;

      offerEndDate.setCustomValidity('');

      if (startDate && endDate && endDate < startDate) {
        offerEndDate.setCustomValidity(
          'Offer end date cannot be earlier than the start date.'
        );
      }

      offerEndDate.reportValidity();
    }

    offerStartDate?.addEventListener('change', validateOfferDates);
    offerEndDate?.addEventListener('change', validateOfferDates);

    // ------------------------------------------
    // SAME PRICE FOR ALL VARIATIONS
    // ------------------------------------------

    function updateVariationPricing() {

      if (!samePriceCheckbox) return;

      const variationPriceInputs = document.querySelectorAll(
        '[name^="variations"][name$="[price]"]'
      );

      variationPriceInputs.forEach(function(input) {

        if (samePriceCheckbox.checked) {
          input.disabled = true;
          input.value = sellingPriceInput?.value || '';
          input.classList.add('bg-gray-100', 'cursor-not-allowed');
        } else {
          input.disabled = false;
          input.classList.remove('bg-gray-100', 'cursor-not-allowed');
        }

      });
    }

    samePriceCheckbox?.addEventListener('change', updateVariationPricing);

    sellingPriceInput?.addEventListener('input', function() {
      if (samePriceCheckbox?.checked) {
        updateVariationPricing();
      }
    });

    // ------------------------------------------
    // UPDATE WHEN A NEW VARIATION IS ADDED
    // ------------------------------------------

    const variationRows = document.getElementById('variationRows');

    if (variationRows) {

      const observer = new MutationObserver(function() {
        updateVariationPricing();
      });

      observer.observe(variationRows, {
        childList: true
      });
    }

    // ------------------------------------------
    // INITIAL LOAD
    // ------------------------------------------

    updatePricePreview();
    updateStockPreview();
    checkLowStock();
    updateConditionNoteCount();
    validateOfferDates();
    updateVariationPricing();

  });
</script>
@endsection