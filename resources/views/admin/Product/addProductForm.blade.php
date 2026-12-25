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
  <div class="bg-white border border-gray-300 rounded-xl p-3 sm:p-4 mb-6">


    {{-- PRODUCT STEP HEADER --}}
    <div class="mb-6">

      <div class="flex items-center justify-between mb-5">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
          Add a New Product
        </h2>
      </div>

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

    let currentStep = 1;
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
@endsection