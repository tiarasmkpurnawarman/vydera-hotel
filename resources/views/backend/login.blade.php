<!DOCTYPE html>
<html lang="en">

<head>
    <title>Vydera Hotel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="/images/	logo-hotel.png" />
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/vendor/login/css/util.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/css/main.css">
    <!--===============================================================================================-->
</head>

<body>
    <div class="limiter">
        <div class="container-login100" style="background-image: url(/images/gadang.jpg);">
            <div class="wrap-login100">

                @if (session('info'))
                    <div class="alert alert-warning alert-dismissible fade show text-center py-4" role="alert">
                        {{ session('info') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="login100-form-title" style="background-image: url(/images/bghero.png);">
                    <span class="login100-form-title-1">
                        Vydera Hotel
                    </span>
                </div>

                <form class="login100-form validate-form" action="/login" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <div class="wrap-input100 validate-input m-b-26" data-validate="Username Harus Diisi">
                        <span class="label-input100">Username</span>
                        <input class="input100" type="text" id="username" name="username"
                            placeholder="Enter username">
                        <span class="focus-input100"></span>
                    </div>

                    <div class="wrap-input100 validate-input m-b-18" data-validate = "Password Harus Diisi">
                        <span class="label-input100">Password</span>
                        <input class="input100" type="password" id="password" name="password"
                            placeholder="Enter password">
                        <span class="focus-input100"></span>
                    </div>

                    {{-- <div class="flex-sb-m w-full p-b-30">
						<div class="contact100-form-checkbox">
							<input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
							<label class="label-checkbox100" for="ckb1">
								Remember me
							</label>
						</div>

						<div>
							<a href="/vendor/login/#" class="txt1">
								Forgot Password?
							</a>
						</div>
					</div> --}}

                    <div class="container-login100-form-btn mt-3">
                        <button type="submit" class="login100-form-btn ">
                            Login
                        </button>
                    </div>
                </form>
                <div class="container">
                    <div class="d-flex justify-content-between mb-4 mx-5">
                        <a href="/" class="text-decoration-none txt1">Home</a>
                        <a href="/loginuser" class="text-decoration-none txt1">Login Sebagai Pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/jquery/jquery-3.2.1.min.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/animsition/js/animsition.min.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/bootstrap/js/popper.js"></script>
    <script src="/vendor/login/vendor/bootstrap/js/bootstrap.min.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/select2/select2.min.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/daterangepicker/moment.min.js"></script>
    <script src="/vendor/login/vendor/daterangepicker/daterangepicker.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/vendor/countdowntime/countdowntime.js"></script>
    <!--===============================================================================================-->
    <script src="/vendor/login/js/main.js"></script>

</body>

</html>
