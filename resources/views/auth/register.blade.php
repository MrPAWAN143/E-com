
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light">

    <title>Create Account | ZIL Connexion</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
        }

        body {
            background: #F8F9FB;
            color: #14243A;
        }

        .auth-card {
            box-shadow: 0 20px 60px rgba(20, 36, 58, 0.08);
        }

        .auth-input:focus {
            border-color: #F36B38;
            box-shadow: 0 0 0 3px rgba(243, 107, 56, 0.12);
            outline: none;
        }

        .auth-btn {
            transition: all .3s ease;
        }

        .auth-btn:hover {
            background: #DF5728;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(243, 107, 56, 0.22);
        }

        .brand-pattern {
            background:
                radial-gradient(circle at 90% 10%, rgba(243,107,56,.16), transparent 28%),
                radial-gradient(circle at 10% 90%, rgba(243,107,56,.10), transparent 30%),
                #14243A;
        }
    </style>
</head>

<body class="min-h-screen">

    <main class="min-h-screen flex items-center justify-center px-4 py-10 lg:px-8">

        <div class="w-full max-w-6xl grid lg:grid-cols-2 bg-white rounded-3xl overflow-hidden auth-card">

            <!-- LEFT: REGISTRATION FORM -->
            <div class="px-6 py-10 sm:px-12 lg:px-14 lg:py-12">

                <!-- Logo -->
                <a href="{{ url('/') }}" class="inline-block mb-8">
                    <img
                        src="{{ asset('assets/logo/zil_connection_logo.webp') }}"
                        alt="ZIL Connexion"
                        class="w-48 h-auto"
                    >
                </a>

                <div class="mb-7">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#F36B38] mb-3">
                        <span class="w-7 h-[2px] bg-[#F36B38]"></span>
                        Join ZIL Connexion
                    </span>

                    <h1 class="text-3xl sm:text-4xl font-bold text-[#14243A] tracking-tight">
                        Create your account
                    </h1>

                    <p class="text-gray-500 text-sm mt-3 leading-6">
                        Sign up today and make your global sourcing experience simpler.
                    </p>
                </div>

                <!-- General Validation Errors -->
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-5 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Registration Form -->
                <form
                    method="POST"
                    action="{{ route('register.user') }}"
                    class="space-y-5"
                    id="registerForm"
                >
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-[#14243A] mb-2">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                            class="auth-input w-full bg-[#F8F9FB] border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm text-[#14243A] placeholder:text-gray-400 transition"
                        >

                        @error('name')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#14243A] mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            autocomplete="email"
                            required
                            class="auth-input w-full bg-[#F8F9FB] border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm text-[#14243A] placeholder:text-gray-400 transition"
                        >

                        @error('email')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-[#14243A] mb-2">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            value="{{ old('username') }}"
                            placeholder="Choose a username"
                            autocomplete="username"
                            required
                            class="auth-input w-full bg-[#F8F9FB] border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm text-[#14243A] placeholder:text-gray-400 transition"
                        >

                        <p id="usernameMsg" class="text-xs mt-2 hidden"></p>

                        @error('username')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#14243A] mb-2">
                            Password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                required
                                class="auth-input w-full bg-[#F8F9FB] border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-200' }} rounded-xl px-4 py-3 pr-16 text-sm text-[#14243A] placeholder:text-gray-400 transition"
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-500 hover:text-[#F36B38]"
                            >
                                Show
                            </button>
                        </div>

                        <p class="text-xs text-gray-400 mt-2">
                            Use a strong password to protect your account.
                        </p>

                        @error('password')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        id="submitBtn"
                        class="submitBtn auth-btn w-full bg-[#F36B38] text-white font-bold rounded-xl py-4 text-sm shadow-md shadow-orange-100"
                    >
                        Create Account
                        <span class="ml-2">→</span>
                    </button>

                </form>

                <!-- Login Link -->
                <div class="mt-7 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        Already have an account?

                        <a
                            href="{{ route('login') }}"
                            class="font-bold text-[#F36B38] hover:text-[#DF5728]"
                        >
                            Sign In
                        </a>
                    </p>
                </div>

                <!-- Homepage -->
                <div class="text-center mt-5">
                    <a href="{{ url('/') }}" class="text-xs font-medium text-gray-400 hover:text-[#14243A]">
                        ← Back to Homepage
                    </a>
                </div>

            </div>

            <!-- RIGHT: BRAND PANEL -->
            <div class="hidden lg:flex brand-pattern relative flex-col justify-between p-12 xl:p-16 text-white overflow-hidden">

                <div class="relative z-10">
                    <span class="inline-block bg-white/10 border border-white/15 rounded-full px-4 py-2 text-xs tracking-widest uppercase">
                        Your Global Sourcing Partner
                    </span>
                </div>

                <div class="relative z-10 max-w-md">

                    <div class="w-14 h-1 bg-[#F36B38] mb-7 rounded-full"></div>

                    <h2 class="text-4xl xl:text-5xl font-bold leading-tight">
                        Start Your
                        <span class="text-[#F36B38]">Journey.</span>
                    </h2>

                    <p class="text-white/70 text-base leading-8 mt-6">
                        Create your ZIL Connexion account and discover a simpler way to explore products and global sourcing opportunities.
                    </p>

                    <div class="mt-10 space-y-6">

                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center text-[#F36B38] text-lg">
                                ✓
                            </div>
                            <div>
                                <h3 class="font-semibold text-sm">Simple Registration</h3>
                                <p class="text-xs text-white/55 mt-1">Create your account in just a few steps.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center text-[#F36B38] text-lg">
                                ✓
                            </div>
                            <div>
                                <h3 class="font-semibold text-sm">Explore Opportunities</h3>
                                <p class="text-xs text-white/55 mt-1">Discover products and sourcing possibilities.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center text-[#F36B38] text-lg">
                                ✓
                            </div>
                            <div>
                                <h3 class="font-semibold text-sm">Manage Your Account</h3>
                                <p class="text-xs text-white/55 mt-1">Keep your account details organised.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="relative z-10 pt-8 border-t border-white/15">
                    <p class="text-xs text-white/45">
                        © {{ date('Y') }} ZIL Connexion. All rights reserved.
                    </p>
                </div>

                <!-- Decorative circles -->
                <div class="absolute -right-24 -top-24 w-80 h-80 border border-white/10 rounded-full"></div>
                <div class="absolute -right-12 -top-12 w-56 h-56 border border-[#F36B38]/20 rounded-full"></div>

            </div>

        </div>

    </main>

    <!-- Password Visibility + Username Availability -->
    <script>
        // Password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
                this.textContent = 'Hide';
            } else {
                password.type = 'password';
                this.textContent = 'Show';
            }
        });

        // Username availability
        const usernameInput = document.getElementById('username');
        const usernameMsg = document.getElementById('usernameMsg');
        const submitBtn = document.getElementById('submitBtn');

        let usernameTimer;
        let usernameAvailable = null;
        let lastCheckedUsername = '';

        usernameInput.addEventListener('input', function () {
            const username = this.value.trim();

            clearTimeout(usernameTimer);

            usernameAvailable = null;
            lastCheckedUsername = '';

            usernameMsg.classList.add('hidden');
            usernameInput.classList.remove('border-red-500', 'border-green-500');

            if (username.length < 2) {
                return;
            }

            usernameMsg.textContent = 'Checking username...';
            usernameMsg.className = 'text-xs mt-2 text-gray-400';

            usernameTimer = setTimeout(async function () {
                try {
                    const response = await fetch("{{ route('check.username') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ username: username })
                    });

                    if (!response.ok) {
                        throw new Error('Unable to check username');
                    }

                    const data = await response.json();

                    // Ignore outdated responses
                    if (usernameInput.value.trim() !== username) {
                        return;
                    }

                    lastCheckedUsername = username;
                    usernameAvailable = !data.exists;

                    usernameMsg.classList.remove('hidden');

                    if (data.exists) {
                        usernameInput.classList.add('border-red-500');
                        usernameMsg.textContent = 'Username is already taken.';
                        usernameMsg.className = 'text-xs mt-2 text-red-500';
                    } else {
                        usernameInput.classList.add('border-green-500');
                        usernameMsg.textContent = 'Username is available!';
                        usernameMsg.className = 'text-xs mt-2 text-green-600';
                    }

                } catch (error) {
                    usernameMsg.textContent = 'Could not check username. It will be verified during registration.';
                    usernameMsg.className = 'text-xs mt-2 text-gray-500';
                    usernameMsg.classList.remove('hidden');
                }

            }, 400);
        });

        // Prevent submission if the latest username check confirms it is taken
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            const username = usernameInput.value.trim();

            if (lastCheckedUsername === username && usernameAvailable === false) {
                e.preventDefault();

                usernameMsg.textContent = 'Please choose another username.';
                usernameMsg.className = 'text-xs mt-2 text-red-500';
                usernameMsg.classList.remove('hidden');

                usernameInput.focus();
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Creating Account...';
        });
    </script>

</body>
</html>
