@extends('admin.layouts.app')

@section('title' , "Product List" )

@section('showForm')
<section class="container bg-white">
    <div class="py-2 px-4 mx-auto lg:py-2">

        {{-- Header --}}
        <div class="flex justify-between items-center">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Add a new Category</h2>
            <p class="text-gray-500">
                {{-- NOTE: this was route('...category.create') in your code; a "list" link should point to index --}}
                <a href="{{ route('super_admin.categories.index') }}" class="inline-flex items-center font-medium text-blue-600 hover:underline">
                    Category List
                    <svg class="w-4 h-4 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                    </svg>
                </a>
            </p>
        </div>

        {{-- Stepper --}}
        <ol id="stepper" class="flex items-center w-full mb-6 text-sm font-medium text-gray-500">
            @foreach (['Basic info', 'Description', 'Image', 'SEO', 'Review'] as $i => $label)
            <li class="step-item flex items-center {{ $loop->last ? '' : 'w-full' }}" data-step="{{ $i + 1 }}">
                <button type="button" class="step-btn flex items-center gap-2 whitespace-nowrap" data-goto="{{ $i + 1 }}">
                    <span class="step-dot flex items-center justify-center w-8 h-8 rounded-full border-2 border-gray-300 text-gray-500 shrink-0">{{ $i + 1 }}</span>
                    <span class="hidden sm:inline">{{ $label }}</span>
                </button>
                @unless ($loop->last)
                <span class="step-line flex-1 h-0.5 mx-3 bg-gray-300"></span>
                @endunless
            </li>
            @endforeach
        </ol>

        <form class="addCategory" id="categoryForm" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="status" id="status" value="draft">
            <input type="hidden" name="id" id="categoryId" value=""> {{-- filled after first draft save --}}

            {{-- STEP 1: Basic info --}}
            <div class="step-panel grid gap-4 sm:grid-cols-2 sm:gap-6" data-step="1">
                <div class="w-full">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Category Name <span class="text-red-600">*</span></label>
                    <input type="text" name="name" id="name" class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Type category name" required>
                    <p class="err hidden mt-1 text-xs text-red-600" data-for="name">Category name is required.</p>
                </div>
                <div class="w-full">
                    <label for="slug" class="block mb-2 text-sm font-medium text-gray-900">Slug</label>
                    <input type="text" name="slug" id="slug" class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Slug">
                </div>
            </div>

            {{-- STEP 2: Description --}}
            <div class="step-panel hidden" data-step="2">
                <label for="ckeditor" class="block mb-2 text-sm font-medium text-gray-900">Description</label>
                <textarea id="ckeditor" name="description" rows="8" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border" placeholder="Your description here"></textarea>
            </div>

            {{-- STEP 3: Image --}}
            <div class="step-panel hidden" data-step="3">
                <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-500">PNG, JPG, WEBP</p>
                            <p id="fileName" class="mt-2 text-xs font-medium text-blue-600"></p>
                        </div>
                        <input id="dropzone-file" name="image" type="file" accept=".png,.jpg,.jpeg,.webp" class="hidden" />
                    </label>
                </div>
                <img id="imagePreview" class="hidden mt-4 h-32 rounded-lg border border-gray-200 object-cover" alt="Image preview">
            </div>

            {{-- STEP 4: SEO --}}
            <div class="step-panel hidden grid gap-4 sm:grid-cols-2 sm:gap-6" data-step="4">
                <div class="w-full">
                    <label for="meta_title" class="block mb-2 text-sm font-medium text-gray-900">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Meta Title">
                </div>
                <div class="w-full">
                    <label for="meta_keywords" class="block mb-2 text-sm font-medium text-gray-900">Meta Keyword</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Meta Keywords">
                </div>
                <div class="w-full sm:col-span-2">
                    <label for="meta_description" class="block mb-2 text-sm font-medium text-gray-900">Meta Description</label>
                    <input type="text" name="meta_description" id="meta_description" class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Meta Description">
                </div>
            </div>

            {{-- STEP 5: Review --}}
            <div class="step-panel hidden" data-step="5">
                <p class="mb-3 text-sm text-gray-500">Check the details below. Use Publish to make the category live, or Save as Draft to keep it hidden.</p>
                <dl id="reviewList" class="divide-y divide-gray-200 border border-gray-200 rounded-lg text-sm"></dl>
            </div>

            {{-- Message area --}}
            <p id="formMsg" class="hidden mt-4 text-sm rounded-lg px-3 py-2" role="status"></p>

            {{-- Actions: Save as Draft is visible on EVERY step --}}
            <div class="flex flex-wrap items-center justify-between gap-2 mt-6 pt-4 border-t border-gray-200">
                <button type="button" id="prevBtn" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                    Back
                </button>

                <div class="flex flex-wrap items-center gap-2 ms-auto">
                    <button type="button" id="draftBtn" class="text-gray-900 bg-gray-100 border border-gray-300 hover:bg-gray-200 font-medium rounded-lg text-sm px-5 py-2.5">
                        Save as Draft
                    </button>
                    <button type="button" id="nextBtn" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                        Next
                    </button>
                    <button type="button" id="publishBtn" class="hidden text-white bg-green-700 hover:bg-green-800 font-medium rounded-lg text-sm px-5 py-2.5">
                        Publish
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>


@endsection


@section('javascript')
<script type="module">
    // CKEDITOR.replace('ckeditor');

    $('.addCategory').on('submit', function(e) {
        e.preventDefault()
        $('.container').hide();
        $('.loaderBtn').show();
        let form = this

        let formData = new FormData(this)
        let description = CKEDITOR.instances.ckeditor.getData();
        formData.append('description', description)
        $.ajax({
            url: url.addCategory,
            type: 'post',
            contentType: false, // Do not set content-type
            processData: false, // Do not process data
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            success: function(response) {

                let status = response.status;
                let message = response.message
                if (status == 'Success') {
                    $('#messageTitle').text(status).addClass('text-green-600');
                    $('#messageContent').text(message);
                    $('#messageModal').removeClass('hidden');
                }
                $('.container').show();
                $('.loaderBtn').hide();
                form.reset();

                window.location = "{{ route('super_admin.category.create') }}";


            },
            error: function(err) {
                let error = err.responseJSON.errors;

                $.each(error, (field, message) => {
                    $('#messageTitle').text(field).addClass('text-red-600');
                    $('#messageContent').text(message);
                    $('#messageModal').removeClass('hidden');
                })
                $('.container').show();
                $('.loaderBtn').hide();
            }
        })
    })


    function showSteps() {
        const TOTAL = 5;
        let current = 1;

        const form = document.getElementById('categoryForm');
        const panels = document.querySelectorAll('.step-panel');
        const stepItems = document.querySelectorAll('.step-item');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const draftBtn = document.getElementById('draftBtn');
        const publishBtn = document.getElementById('publishBtn');
        const msg = document.getElementById('formMsg');
        const statusInp = document.getElementById('status');
        const idInp = document.getElementById('categoryId');

        // ---------- Step display ----------
        function show(step) {
            current = Math.min(Math.max(step, 1), TOTAL);

            panels.forEach(p => {
                const active = +p.dataset.step === current;
                p.classList.toggle('hidden', !active);
            });

            stepItems.forEach(li => {
                const n = +li.dataset.step;
                const dot = li.querySelector('.step-dot');
                const line = li.querySelector('.step-line');
                const done = n < current,
                    active = n === current;

                dot.className = 'step-dot flex items-center justify-center w-8 h-8 rounded-full border-2 shrink-0 ' +
                    (active ? 'border-blue-700 bg-blue-700 text-white' :
                        done ? 'border-blue-700 text-blue-700' :
                        'border-gray-300 text-gray-500');
                dot.textContent = done ? '✓' : n;
                li.querySelector('.step-btn').classList.toggle('text-blue-700', active || done);
                if (line) line.className = 'step-line flex-1 h-0.5 mx-3 ' + (done ? 'bg-blue-700' : 'bg-gray-300');
            });

            prevBtn.classList.toggle('invisible', current === 1);
            nextBtn.classList.toggle('hidden', current === TOTAL);
            publishBtn.classList.toggle('hidden', current !== TOTAL);

            if (current === TOTAL) buildReview();
            hideMsg();
        }

        // ---------- Validation ----------
        // Draft needs only a name. Publish also needs a name (add more rules if you need).
        function validateName() {
            const name = form.name;
            const bad = !name.value.trim();
            name.classList.toggle('border-red-500', bad);
            form.querySelector('.err[data-for="name"]').classList.toggle('hidden', !bad);
            if (bad) {
                show(1);
                name.focus();
            }
            return !bad;
        }

        // ---------- Navigation ----------
        nextBtn.addEventListener('click', () => {
            if (current === 1 && !validateName()) return;
            show(current + 1);
        });
        prevBtn.addEventListener('click', () => show(current - 1));
        document.querySelectorAll('.step-btn').forEach(b =>
            b.addEventListener('click', () => {
                const target = +b.dataset.goto;
                if (target > 1 && !validateName()) return;
                show(target);
            })
        );

        // ---------- Slug auto-fill ----------
        const slugInp = document.getElementById('slug');
        let slugTouched = false;
        slugInp.addEventListener('input', () => slugTouched = true);
        form.name.addEventListener('input', () => {
            if (slugTouched) return;
            slugInp.value = form.name.value.toLowerCase().trim()
                .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        });

        // ---------- Image preview ----------
        const fileInp = document.getElementById('dropzone-file');
        fileInp.addEventListener('change', () => {
            const f = fileInp.files[0];
            document.getElementById('fileName').textContent = f ? f.name : '';
            const img = document.getElementById('imagePreview');
            if (f) {
                img.src = URL.createObjectURL(f);
                img.classList.remove('hidden');
            } else {
                img.classList.add('hidden');
            }
        });

        // ---------- Review ----------
        function buildReview() {
            syncEditor();
            const rows = [
                ['Name', form.name.value],
                ['Slug', form.slug.value],
                ['Description', stripHtml(form.description.value)],
                ['Image', fileInp.files[0] ? fileInp.files[0].name : ''],
                ['Meta title', form.meta_title.value],
                ['Meta description', form.meta_description.value],
                ['Meta keywords', form.meta_keywords.value],
            ];
            document.getElementById('reviewList').innerHTML = rows.map(([k, v]) =>
                `<div class="flex gap-4 px-4 py-2">
                <dt class="w-40 shrink-0 font-medium text-gray-900">${k}</dt>
                <dd class="text-gray-600 break-words">${v ? escapeHtml(v) : '<span class="text-gray-400">Not set</span>'}</dd>
             </div>`).join('');
        }
        const stripHtml = s => {
            const d = document.createElement('div');
            d.innerHTML = s;
            return d.textContent.trim();
        };
        const escapeHtml = s => s.replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));

        // ---------- CKEditor sync ----------
        // If you create the editor like: ClassicEditor.create(...).then(e => window.categoryEditor = e)
        function syncEditor() {
            if (window.categoryEditor && window.categoryEditor.updateSourceElement) {
                window.categoryEditor.updateSourceElement();
            }
        }

        // ---------- Messages ----------
        function showMsg(text, ok) {
            msg.textContent = text;
            msg.className = 'mt-4 text-sm rounded-lg px-3 py-2 ' + (ok ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800');
        }

        function hideMsg() {
            msg.className = 'hidden';
        }

        // ---------- Submit (draft / publish) ----------
        async function save(status) {
            if (!validateName()) return;
            syncEditor();
            statusInp.value = status;

            const btn = status === 'draft' ? draftBtn : publishBtn;
            const original = btn.textContent;
            draftBtn.disabled = publishBtn.disabled = true;
            btn.textContent = status === 'draft' ? 'Saving…' : 'Publishing…';

            try {
                const res = await fetch("{{ route('super_admin.category.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form),
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    // Laravel validation errors come back as { errors: { field: [msg] } }
                    const first = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong.');
                    showMsg(first, false);
                    return;
                }

                // Keep the id so the next save updates the same record instead of creating a new one
                if (data.id) idInp.value = data.id;

                showMsg(status === 'draft' ? 'Draft saved.' : 'Category published.', true);
                if (status === 'published' && data.redirect) window.location.href = data.redirect;
            } catch (e) {
                showMsg('Network error. Try again.', false);
            } finally {
                draftBtn.disabled = publishBtn.disabled = false;
                btn.textContent = original;
            }
        }

        draftBtn.addEventListener('click', () => save('draft'));
        publishBtn.addEventListener('click', () => save('published'));

        // Block Enter from submitting/jumping steps
        form.addEventListener('keydown', e => {
            if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault();
        });

        show(1);
    };

    showSteps();
    const url = {
        addCategory: "{{route('super_admin.category.store')}}"
    }
</script>
@endsection