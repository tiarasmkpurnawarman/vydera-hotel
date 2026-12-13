@extends('layouts.frontend')

@section('isi')
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Login Pelanggan</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="/vendor/login/images/icons/favicon.ico"/>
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
		<div class="container-login100">
			<div class="wrap-login100">
				
				@if(session('info'))
				<div class="alert alert-warning alert-dismissible fade show text-center py-4" role="alert">
					{{ session('info') }}
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					  <span aria-hidden="true">&times;</span>
					</button>
				  </div>
				@endif

				<div class="login100-form-title" style="background-image: url(/images/bgresep.avif);">
					<span class="login100-form-title-1">
						login pelanggan 
					</span>
				</div>

				<form class="login100-form validate-form" action="/loginuser" method="POST" >
                    @csrf
					<div class="wrap-input100 validate-input m-b-26" data-validate="Email Harus Diisi">
						<span class="label-input100">Email</span>
						<input class="input100 @error('email') is-invalid @enderror" type="email" name="email" placeholder="Masukan Email" id="floatingEmail">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input m-b-18" data-validate = "Password Harus Diisi">
						<span class="label-input100">Password</span>
						<input class="input100  @error('password') is-invalid @enderror" type="password" id="floatingPassword" name="password" placeholder="Masukan password">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>
					<div class="container-login100-form-btn mt-3">
                        <button type="submit" class="login100-form-btn" style="background-color: rgb(255, 136, 0) !important">
                            Login
                        </button>
                    </div>
				</form>
                <div class="container">
                    <div class="d-flex flex-row-reverse mb-4 mx-5">
                        <a href="/registeruser" class="text-decoration-none txt1">Registrasi</a>
                    </div>
                </div>
                {{-- <div class="flex-sb-m w-full p-b-30">
						<div class="contact100-form-checkbox">
							<input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
							<label class="label-checkbox100" for="ckb1">
								Remember me
							</label>
						</div>

						<div>
							<a href="/login" class="txt1">
								Login Sebagai Admin 
							</a>
						</div>
					</div> --}}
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

	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>
</html>
    
@endsection
