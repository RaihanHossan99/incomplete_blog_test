<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required autofocus autocomplete="username">

            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 position-relative">
            <label for="password" class="form-label">{{ __('Password') }}</label>

            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">

            <i class="bi bi-eye-slash fs-5 position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword"
                style="cursor: pointer;"></i>

            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">

            <label class="form-check-label" for="remember_me">
                {{ __('Remember me') }}
            </label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="text-decoration-underline small text-muted" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="btn btn-primary">
                {{ __('Log in') }}
            </button>
        </div>

        <div class="mt-3">
            <a href="{{ route('register') }}" class="text-decoration-none bg-black text-white rounded-2 px-3 py-2">Create an account!</a>
        </div>
    </form>

    <script>
        const togglePass = document.querySelector("#togglePassword");
        const pass = document.querySelector("#password");
        togglePass.addEventListener("click", function() {
            const take = pass.getAttribute("type") === "password" ? "text" : "password";
            pass.setAttribute("type", take);
            this.classList.toggle("bi-eye");
            this.classList.toggle("bi bi-eye-slash");
        });
    </script>
</x-guest-layout>
