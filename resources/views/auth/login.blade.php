<x-guest-layout>
    <h2 class="guest-form-title">Selamat Datang</h2>
    <p class="guest-form-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

    @if(session('status'))
    <div class="alert alert-success" style="margin-bottom:1.25rem;">
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                class="form-control"
                placeholder="nama@email.com"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
            >
            @error('email')
            <div class="form-error">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="••••••••"
                required
                autocomplete="current-password"
            >
            @error('password')
            <div class="form-error">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </div>
            @enderror
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
            <div class="checkbox-wrapper">
                <input id="remember_me" type="checkbox" name="remember">
                <label class="checkbox-label" for="remember_me">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
               style="font-size:0.8125rem;color:var(--accent-hover);text-decoration:none;">
                Lupa password?
            </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Masuk
        </button>

        <p style="text-align:center;margin-top:1.25rem;font-size:0.875rem;color:var(--text-muted);">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:var(--accent-hover);text-decoration:none;font-weight:600;">
                Daftar sekarang
            </a>
        </p>
    </form>
</x-guest-layout>
