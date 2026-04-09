<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                value="{{ old('name') }}" required autofocus autocomplete="name">

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" required autocomplete="username">

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 position-relative">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="new-password">
            <i class="bi bi-eye-slash fs-5 position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword"
                style="cursor: pointer;"></i>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 position-relative">
            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" type="password"
                class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                required autocomplete="new-password">
            <i class="bi bi-eye-slash fs-5 position-absolute top-50 end-0 translate-middle-y me-3" id="passToggle"
                style="cursor: pointer;"></i>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <a class="text-decoration-underline text-sm text-gray-600 hover-text-dark" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn btn-primary ms-3">
                {{ __('Register') }}
            </button>
        </div>

    </form>
    <script>
        // password
        const togglePass = document.querySelector("#togglePassword");
        const pass = document.querySelector("#password");
        // confirm-password
        const passToggle = document.querySelector("#passToggle");
        const password = document.querySelector("#password_confirmation");
        togglePass.addEventListener("click", function() {
            const take = pass.getAttribute("type") === "password" ? "text" : "password";
            pass.setAttribute("type", take);
            this.classList.toggle("bi-eye");
            this.classList.toggle("bi bi-eye-slash");
        });

        passToggle.addEventListener("click", function() {
            const takes = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", takes);
            this.classList.toggle("bi-eye");
            this.classList.toggle("bi bi-eye-slash");
        });
    </script>
</x-guest-layout>
