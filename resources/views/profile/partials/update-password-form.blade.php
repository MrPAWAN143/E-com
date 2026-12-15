
<section class="space-y-6">

    <header class="border-b border-gray-100 pb-5">
        <h2 class="text-lg font-semibold text-[#14243A]">
            Update Password
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Keep your account secure by using a strong, unique password.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        {{-- Current Password --}}
        <div>
            <label for="update_password_current_password"
                class="mb-2 block text-sm font-medium text-[#14243A]">
                Current Password
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#F36B38] focus:ring-2 focus:ring-[#F36B38]/10"
            >

            @if ($errors->updatePassword->get('current_password'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach ($errors->updatePassword->get('current_password') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- New Password --}}
        <div>
            <label for="update_password_password"
                class="mb-2 block text-sm font-medium text-[#14243A]">
                New Password
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#F36B38] focus:ring-2 focus:ring-[#F36B38]/10"
            >

            @if ($errors->updatePassword->get('password'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach ($errors->updatePassword->get('password') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="update_password_password_confirmation"
                class="mb-2 block text-sm font-medium text-[#14243A]">
                Confirm New Password
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#F36B38] focus:ring-2 focus:ring-[#F36B38]/10"
            >

            @if ($errors->updatePassword->get('password_confirmation'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Save --}}
        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button
                type="submit"
                class="rounded-lg bg-[#14243A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#F36B38]"
            >
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-medium text-green-600"
                >
                    Password updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>
