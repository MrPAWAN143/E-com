
<section class="space-y-6">

    <header class="border-b border-red-100 pb-5">
        <h2 class="text-lg font-semibold text-red-600">
            Delete Account
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Permanently delete your account and all associated information.
            This action cannot be undone.
        </p>
    </header>

    <div class="rounded-xl border border-red-100 bg-red-50/60 p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h3 class="text-sm font-semibold text-gray-800">
                    Permanently remove your account
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Please make sure you have saved any information you need before proceeding.
                </p>
            </div>

            <button
                type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="shrink-0 rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
            >
                Delete Account
            </button>

        </div>
    </div>

    {{-- Confirmation Modal --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                <i class="fa-solid fa-triangle-exclamation text-xl text-red-600"></i>
            </div>

            <h2 class="text-lg font-semibold text-[#14243A]">
                Are you sure you want to delete your account?
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-500">
                This action is permanent. Your account and associated data will be deleted.
                Enter your current password to confirm.
            </p>

            <div class="mt-6">
                <label for="delete_account_password"
                    class="mb-2 block text-sm font-medium text-[#14243A]">
                    Current Password
                </label>

                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-500/10"
                >

                @if ($errors->userDeletion->get('password'))
                    <div class="mt-2 text-sm text-red-600">
                        @foreach ($errors->userDeletion->get('password') as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-7 flex flex-wrap justify-end gap-3">

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="rounded-lg border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
                >
                    Yes, Delete My Account
                </button>

            </div>
        </form>

    </x-modal>

</section>
