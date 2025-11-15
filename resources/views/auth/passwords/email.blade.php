@include('auth.header')

<body class="hold-transition login-page">
    <div class="container-fluid">
        <div class="login d-flex align-items-center py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-xl-4 mx-auto">
                        <div class="content">
                            <img src="{{ asset('images/logo-transparent.png') }}" alt="logo" class="mb-4"
                            style="width:300px;" />
                            <p class="text-muted mb-4">You are only one step a way from your new password, recover your
                                password now.</p>
                        </div>
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="email" class="text-md-end">{{ __('Email Address') }}</label>
                                <input id="email" type="email" placeholder="Email Address"
                                    class="form-control shadow-sm px-4 @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-block text-uppercase mb-2 shadow-sm">
                                {{ __('Send Password Reset Link') }}
                            </button>
                            <div class="text-center">
                                <a class="btn btn-link" href="{{ route('login') }}">
                                    Login !!
                                </a>
                            </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="bottom-copyright">
            <p class="text-muted mb-4"><strong>Copyright ©
                    <a href="https://www.uest.in/">Uest</a>.
                </strong> All rights reserved. </p>
        </div>
    </div>
</body>

</html>
