<!DOCTYPE html>
<html lang="id">
<head>
    <title>Vydera Hotel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo-hotel.png">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/css-hamburgers/hamburgers.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/select2/select2.min.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/css/util.css">
    <link rel="stylesheet" type="text/css" href="/vendor/login/css/main.css">
    <style>
        .container-login100{
            background: linear-gradient(135deg, #171717, #303030);
        }
        .wrap-login100{
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.35);
        }
        .login100-form-title{
            background-image: url('/images/hero.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .login100-form-title::before{
            background-color: rgba(0,0,0,0.48);
        }
        .login100-form-title-1{
            color: #ffffff;
            font-family: Poppins-Bold;
            font-size: 30px;
            text-transform: uppercase;
        }
        .login100-form-btn{
            background-color: #e6820f;
            color: #ffffff;
            transition: 0.3s;
        }
        .login100-form-btn:hover{
            background-color: #c96c06;
        }
        .focus-input100::before{
            background: #e6820f;
        }
        .input100:focus + .focus-input100::before{
            width: 100%;
        }
        .label-input100{
            color: #555555;
        }
        .txt1{
            color: #777777;
            transition: 0.3s;
        }
        .txt1:hover{
            color: #e6820f;
        }
        .alert{
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                @if(session('info'))
                    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                        {{ session('info') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="login100-form-title">
                    <span class="login100-form-title-1">
                        Vydera Hotel
                    </span>
                </div>
                <form class="login100-form validate-form" action="/login" method="POST">
                    @csrf
                    <div class="wrap-input100 validate-input m-b-26" data-validate="Username harus diisi">
                        <span class="label-input100">Username</span>
                        <input class="input100" type="text" id="username" name="username" placeholder="Masukkan username" value="{{ old('username') }}" required>
                        <span class="focus-input100"></span>
                    </div>
                    <div class="wrap-input100 validate-input m-b-18" data-validate="Password harus diisi">
                        <span class="label-input100">Password</span>
                        <input class="input100" type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <span class="focus-input100"></span>
                    </div>
                    <div class="container-login100-form-btn mt-3">
                        <button type="submit" class="login100-form-btn">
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
    <script src="/vendor/login/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="/vendor/login/vendor/animsition/js/animsition.min.js"></script>
    <script src="/vendor/login/vendor/bootstrap/js/popper.js"></script>
    <script src="/vendor/login/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="/vendor/login/vendor/select2/select2.min.js"></script>
    <script src="/vendor/login/vendor/daterangepicker/moment.min.js"></script>
    <script src="/vendor/login/vendor/daterangepicker/daterangepicker.js"></script>
    <script src="/vendor/login/vendor/countdowntime/countdowntime.js"></script>
    <script src="/vendor/login/js/main.js"></script>
</body>
</html>