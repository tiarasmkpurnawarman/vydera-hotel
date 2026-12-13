{{-- @extends('layouts.frontend')

@section('isi') --}}
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Login V15</title>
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
<link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    {{-- <link href="/vendor/fontawesome/css/all.css" rel="stylesheet"> --}}
</head>
<body>

	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-form-title" style="background-image: url(/images/bgresep.avif);">
					<span class="login100-form-title-1">
						Registrasi akun pelanggan 
					</span>
				</div>
				<form class="login100-form validate-form" action="/registeruser" method="POST" >
                    @csrf
					<div class="wrap-input100 m-b-26" >
						<span class="label-input100">Nama</span>
						<input class="input100 @error('nama') is-invalid @enderror" type="text" id="floatingNama" name="nama" placeholder="Masukan Nama Lengkap" value="{{ old('nama')}}">
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>
					<div class="wrap-input100 m-b-26"  >
						<span class="label-input100">Email</span>
						<input class="input100  @error('email') is-invalid @enderror" type="email" id="floatingEmail" name="email" placeholder="Masukan Email" value="{{ old('email')}}">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>
					<div class="wrap-input100 m-b-26" >
						<span class="label-input100">No Hp</span>
						<input class="input100 @error('no_hp') is-invalid @enderror" type="text" name="no_hp" placeholder="Masukan Nomor Hp" id="floatingNoHp" value="{{ old('no_hp')}}">
                        @error('no_hp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>
					<div class="wrap-input100 m-b-26"  >
						<span class="label-input100">Password</span>
						<input class="input100  @error('password') is-invalid @enderror" type="password" id="floatingPassword" name="password" placeholder="Masukan password" value="{{ old('password')}}">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>
					<div class="wrap-input100 m-b-26"  >
						<span class="label-input100">Konfirmasi Password</span>
						<input class="input100  @error('password1') is-invalid @enderror" type="password" id="floatingPasswordKonfirmasi" name="password1" placeholder="Ulangi password" value="{{ old('password1')}}">
                        @error('password1')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
						<span class="focus-input100"></span>
					</div>

					<div class="container-login100-form-btn mt-3">
						<button class="login100-form-btn" style="background-color: rgb(255, 136, 0) !important">
							Registerasi
						</button>
					</div>
				</form>
                <div class="container">
                    <div class="d-flex flex-row-reverse mb-4 mx-5">
                        <a href="/loginuser" class="text-decoration-none txt1">Kembali</a>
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

	<script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="/js/jquery-3.7.1.min.js"></script>
    {{-- @yield('script') --}}
    

</body>
</html>
    
{{-- @endsection --}}
