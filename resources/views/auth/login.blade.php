<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="color-scheme" content="light dark">
  <style>
    @media (max-width: 1024px) {
      .hero-hide { display: none; }
    }
  </style>
  <!-- Keep Laravel backend hooks intact (routes, csrf, validation) -->
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-fuchsia-600 to-cyan-500 py-12 px-4">
  <div class="mx-auto max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
    <!-- Left: Hero -->
    <div class="hidden lg:block relative">
      <div class="absolute -inset-6 rounded-3xl bg-white/10 blur-2xl"></div>
      <div class="relative overflow-hidden rounded-3xl ring-1 ring-white/20">
        <img src="https://images.unsplash.com/photo-1529333166437-7750a6dd5a70?auto=format&fit=crop&w=1600&q=80" alt="Login" class="h-[560px] w-full object-cover brightness-75"/>
      </div>
    </div>

    <!-- Right: Card/Form -->
    <div class="mx-auto w-full max-w-md">
      <div class="rounded-3xl bg-white/90 backdrop-blur p-8 shadow-2xl ring-1 ring-black/5">
        <!-- App logo / title -->
        <div class="text-center mb-6">
          <div class="mx-auto mb-3 h-12 w-12 grid place-items-center rounded-2xl bg-indigo-600/10">
            <svg class="h-7 w-7 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2a5 5 0 00-5 5v2H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2v-9a2 2 0 00-2-2h-1V7a5 5 0 00-5-5zm-3 7V7a3 3 0 116 0v2H9z"/>
            </svg>
          </div>
          <h1 class="text-2xl font-bold tracking-tight">Welcome back</h1>
          <p class="text-sm text-gray-600 mt-1">Sign in to continue</p>
        </div>

        <!-- Session status -->
        @if (session('status'))
          <div class="mb-4 rounded-xl bg-emerald-50 text-emerald-700 px-4 py-3 ring-1 ring-emerald-200">
            {{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
          @csrf

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
            <div class="relative mt-2">
              <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M20 4H4a2 2 0 00-2 2v.4l10 6.25L22 6.4V6a2 2 0 00-2-2z"/>
                  <path d="M22 8.15l-10 6.25L2 8.15V18a2 2 0 002 2h16a2 2 0 002-2V8.15z"/>
                </svg>
              </span>
              <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                     class="block w-full rounded-2xl border-gray-200 bg-white/80 px-11 py-3 text-gray-800 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100" />
            </div>
            @error('email')
              <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Password -->
          <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
            <div class="relative mt-2">
              <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 1a5 5 0 00-5 5v3H6a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2v-8a2 2 0 00-2-2h-1V6a5 5 0 00-5-5zm-3 8V6a3 3 0 116 0v3H9z"/>
                </svg>
              </span>
              <input id="password" type="password" name="password" required autocomplete="current-password"
                     class="block w-full rounded-2xl border-gray-200 bg-white/80 px-11 pr-12 py-3 text-gray-800 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100" />
              <button type="button" id="togglePwd" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full p-2 text-gray-500 hover:bg-gray-100" aria-label="Show password">
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 115-5 5.006 5.006 0 01-5 5z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            @error('password')
              <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Remember + Forgot -->
          <div class="mt-4 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 select-none">
              <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
              <span class="text-sm text-gray-700">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
              <a class="text-sm font-medium text-indigo-600 hover:text-indigo-700 hover:underline" href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
              </a>
            @endif
          </div>

          <!-- Submit -->
          <button type="submit" class="mt-6 w-full rounded-2xl bg-indigo-600 px-5 py-3 text-base font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-300">
            {{ __('Log in') }}
          </button>

          <!-- Divider / Social (optional) -->
          <div class="my-6 flex items-center gap-4">
            <span class="h-px w-full bg-gray-200"></span>
            <span class="text-xs uppercase tracking-wider text-gray-400">or</span>
            <span class="h-px w-full bg-gray-200"></span>
          </div>
          <a href="#" class="block w-full rounded-2xl border border-gray-300 bg-white px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Continue with Google
          </a>

          <!-- Register link -->
          @if (Route::has('register'))
            <p class="mt-6 text-center text-sm text-gray-600">
              {{ __("Don’t have an account?") }}
              <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">{{ __('Create one') }}</a>
            </p>
          @endif
        </form>
      </div>

      <p class="mt-6 text-center text-xs text-white/80">© {{ date('Y') }} EventSphere. All rights reserved.</p>
    </div>
  </div>

  <!-- Tiny script to toggle password visibility (no extra libs) -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const pwd = document.getElementById('password');
      const btn = document.getElementById('togglePwd');
      const icon = document.getElementById('eyeIcon');
      if (!pwd || !btn || !icon) return;
      btn.addEventListener('click', () => {
        const hidden = pwd.type === 'password';
        pwd.type = hidden ? 'text' : 'password';
        btn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
        icon.innerHTML = hidden
          ? '<path d="M1 1l22 22M11 5c-7 0-11 7-11 7a18.3 18.3 0 004.2 5.1M21.8 15.3A18.7 18.7 0 0023 12s-4-7-11-7a10 10 0 00-3.9.7M9.9 9.9A3 3 0 0012 15a3 3 0 002.1-.9" stroke="currentColor" stroke-width="2" fill="none"/>'
          : '<path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 115-5 5.006 5.006 0 01-5 5z"/><circle cx="12" cy="12" r="3"/>';
      });
    });
  </script>
</body>
</html>
