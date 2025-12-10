@extends('auth.partials.app')

@section('title', 'نموذج تسجيل دخول')

@section('contect')
    <div class="login-card">
        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=400&q=80"
            alt="gym trainer" class="profile-img" />
        <h3> GymZone تسجيل الدخول في </h3>
        <p>أهلاً بك الرجاء إدخال بياناتك للمتابعة</p>

        <form id="signupForm" autocomplete="off" novalidate method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" id="email" class="form-control  @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                {{-- <div class="invalid-feedback">يرجى إدخال بريد إلكتروني صحيح.</div> --}}

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">كلمة المرور</label>
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="كلمة المرور" required minlength="6">
                <span toggle="#password" class="fa fa-fw fa-eye toggle-pass"></span>
                {{-- <div class="invalid-feedback">كلمة المرور مطلوبة (6 أحرف أو أكثر).</div> --}}

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
                <div class="form-check mb-1 mb-md-0">
                    <input class="form-check-input" id="remember" type="checkbox" name="remember" id="remember"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">تذكرني</label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-muted">نسيت
                        كلمة المرور؟</a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
        </form>
        <hr class="my-4">
        <p class="text-center mb-0">ليس لديك حساب؟ <a href="https://support.google.com/mail/answer/56256?hl=ar"
                class="create-account-link">إنشاء حساب</a></p>
    </div>
@endsection

{{-- @section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
