@extends('admin.layouts.auth')

@section('content')
    <div class="auth-header">
        <h1>Masuk CMS Admin</h1>
        <p>Masukkan email dan kata sandi pengelola portal.</p>
    </div>

    <div class="auth-body">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" autocomplete="off">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@balaik3medan.go.id"
                    >
                </div>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="form-control has-toggle @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi"
                    >
                    <button type="button" class="toggle-password" data-toggle-password="password" aria-label="Tampilkan atau sembunyikan kata sandi">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-options">
                <label class="remember-checkbox">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat sesi masuk</span>
                </label>
            </div>

            <button type="submit" class="btn-submit">
                <span>Masuk</span>
            </button>
        </form>
    </div>
@endsection
