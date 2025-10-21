@extends('frontend.main-master')
@section('content')

<style>
    /* Warna utama */
    :root {
        --primary-color: #ea4c89;
    }


    .toggle-password {
        position: absolute;
        right: 15px;
        top: 38px;
        cursor: pointer;
        font-size: 18px;
        user-select: none;
    }

    .position-relative {
        position: relative;
    }


    /* Style umum */
    .body-content {
        background: #f9f9f9;
        padding: 50px 0;
    }

    .sign-in-page {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .sign-in-page:hover {
        transform: translateY(-5px);
    }

    /* Judul */
    h4.text-center,
    .checkout-subtitle {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 20px;
    }

    /* Form input */
    input.form-control {
        border: 1px solid #ddd;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    input.form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 5px var(--primary-color);
    }

    /* Tombol */
    .checkout-page-button {
        background-color: var(--primary-color);
        color: white;
        border-radius: 8px;
        border: none;
        transition: background-color 0.3s ease;
    }

    .checkout-page-button:hover {
        background-color: #c03e70;
    }

    /* Google Button */
    .btn-danger.btn-block {
        background-color: #db4437;
        border-radius: 8px;
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-danger.btn-block:hover {
        background-color: #c1351d;
    }

    /* Link lupa password */
    .forgot-password {
        color: var(--primary-color);
        font-weight: 500;
    }

    .forgot-password:hover {
        text-decoration: underline;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .sign-in-page {
            margin-top: 20px;
        }

        .col-md-6 {
            width: 100%;
        }
    }

</style>

<!--  HEADER : END  -->
<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class='active'>Masuk / Daftar</li>
            </ul>
        </div><!-- /.breadcrumb-inner -->
    </div><!-- /.container -->
</div><!-- /.breadcrumb -->

<div class="body-content">
    <div class="container">
        <div class="col-md-6">
            <div class="sign-in-page">
                <div class="row">

                    <!-- Sign-in -->
                    @if(session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                    @endif
                    <form method="post" action="{{ isset($guard) ? url($guard.'/login') : route('login') }}">
                        @csrf
                        <div class="col-md-12 col-sm-12 sign-in">
                            <h4 class="text-center">Login</h4>
                            <div class="form-group">
                                <label class="info-title" for="email">Email<span>*</span></label>
                                <input type="email" id="email" name="email" class="form-control unicase-form-control text-input">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group position-relative">
                                <label class="info-title" for="login_password">Password <span>*</span></label>
                                <input type="password" id="login_password" name="password" class="form-control unicase-form-control text-input">
                                <span class="toggle-password" onclick="toggleLoginPassword('login_password', this)">👁️</span>
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="radio outer-xs">
                                <label>
                                    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">Ingat
                                    Saya!
                                </label>
                                <a href="{{ route('password.request') }}" class="forgot-password pull-right">lupa Kata
                                    Sandi?</a>
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn-block btn btn-primary checkout-page-button">Masuk</button>
                            </div>

                            <div class="form-group text-center">
                                <h5>Atau</h5>
                            </div>


                            <div class="form-group text-center">
                                <a href="{{ url('/auth/google') }}" class="btn btn-danger btn-block">
                                    <i class="fa fa-google"></i> Masuk dengan Google
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Sign-in -->


        <div class="col-md-6" style="margin-bottom: 50px">
            <div class="sign-in-page">
                <div class="row">

                    <!-- create a new account -->
                    <div class="col-md-12 col-sm-12 create-new-account">
                        <h4 class="checkout-subtitle text-center">Daftar</h4>
                        <form method="POST" action="{{ route('register') }}" class="register-form outer-top-xs" role="form">
                            @csrf
                            <div class="form-group">
                                <label class="info-title" for="name">Nama <span>*</span></label>
                                <input type="text" id="name" name="name" class="form-control unicase-form-control text-input" id="name">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail2">Email <span>*</span></label>
                                <input type="email" id="email" name="email" class="form-control unicase-form-control text-input" id="exampleInputEmail2">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="phone">No Telepon <span>*</span></label>
                                <input type="number" id="phone" name="phone" class="form-control unicase-form-control text-input" id="phone">
                                @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-group position-relative">
                                <label class="info-title" for="reg_password">Kata Sandi <span>*</span></label>
                                <input type="password" id="reg_password" name="password" class="form-control unicase-form-control text-input">
                                <span class="toggle-password" onclick="toggleRegisterPassword('reg_password', this)">👁️</span>
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>


                            <div class="form-group position-relative">
                                <label class="info-title" for="reg_confirm">Konfirmasi Kata Sandi <span>*</span></label>
                                <input type="password" id="reg_confirm" name="password_confirmation" class="form-control unicase-form-control text-input">
                                <span class="toggle-password" onclick="toggleConfirmPassword('reg_confirm', this)">👁️</span>
                                @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>


                            <div class="form-group text-center">
                                <button type="submit" class="btn-block btn btn-primary checkout-page-button">Daftar</button>
                            </div>

                            <div class="form-group text-center">
                                <h5>Atau</h5>
                            </div>


                            <div class="form-group text-center">
                                <a href="{{ url('/auth/google') }}" class="btn btn-danger btn-block">
                                    <i class="fa fa-google"></i> Masuk dengan Google
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
                <!-- create a new account -->
            </div><!-- /.row -->
        </div><!-- /.sigin-in-->
        <!--  BRANDS CAROUSEL  -->

    </div><!-- /.logo-slider-inner -->

</div><!-- /.logo-slider -->
<!--  BRANDS CAROUSEL : END  -->
</div><!-- /.body-content -->

<script>
    function toggleLoginPassword(fieldId, el) {
        const field = document.getElementById(fieldId);
        if (field.type === "password") {
            field.type = "text";
            el.textContent = "🙈";
        } else {
            field.type = "password";
            el.textContent = "👁️";
        }
    }
</script>

<script>
    function toggleRegisterPassword(fieldId, el) {
        const field = document.getElementById(fieldId);
        if (field.type === "password") {
            field.type = "text";
            el.textContent = "🙈";
        } else {
            field.type = "password";
            el.textContent = "👁️";
        }
    }
</script>

<script>
    function toggleConfirmPassword(fieldId, el) {
        const field = document.getElementById(fieldId);
        if (field.type === "password") {
            field.type = "text";
            el.textContent = "🙈";
        } else {
            field.type = "password";
            el.textContent = "👁️";
        }
    }
</script>



@endsection
