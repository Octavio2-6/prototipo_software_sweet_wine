<x-layouts::auth :title="__('Entrar')">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Entrar no Sweet Wine</h2>
        <p class="text-secondary mb-0">Informe seu e-mail e sua senha para continuar.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="email" placeholder="seu@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label">Senha</label>
                @if (Route::has('password.request'))
                    <a class="small text-decoration-none" href="{{ route('password.request') }}">Esqueci minha senha</a>
                @endif
            </div>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Manter conectado</label>
        </div>

        <button type="submit" class="btn sweet-wine-primary w-100 py-2" data-test="login-button">Entrar</button>
    </form>

    <p class="text-center small text-secondary mt-4 mb-0">
        Ainda não possui conta?
        <a class="text-decoration-none" href="{{ route('register') }}">Criar conta</a>
    </p>
</x-layouts::auth>
