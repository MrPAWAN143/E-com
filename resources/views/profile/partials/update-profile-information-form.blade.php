
<section class="space-y-6">

    <header class="border-b border-gray-100 pb-5">
        <h2 class="text-lg font-semibold text-[#14243A]">
            {{ __('Personal Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            {{ __("Manage your account's name and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        {{-- Name --}}
        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-[#14243A]">
                Full Name
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#F36B38] focus:ring-2 focus:ring-[#F36B38]/10"
            >

            @if ($errors->get('name'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach ($errors->get('name') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#14243A]">
                Email Address
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#F36B38] focus:ring-2 focus:ring-[#F36B38]/10"
            >

            @if ($errors->get('email'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach ($errors->get('email') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm text-amber-800">
                        Your email address is not verified yet.
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-sm font-semibold text-[#F36B38] hover:underline"
                    >
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-600">
                            A new verification link has been sent.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Save --}}
        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button
                type="submit"
                class="rounded-lg bg-[#14243A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#F36B38]"
            >
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-medium text-green-600"
                >
                    Profile updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>
