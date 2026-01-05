@extends('layouts.app')

@section('title', 'Laravel Blogger')

@section('content')
    <!--===== CONTENT AREA START=======-->

	<div class="login-page sp bg-cover" style="background-image: url(assets/img/bg/login-page-bg.jpg)">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="inner-main-heading">
						<div class="page-prog">
							<a href="index.html">Home</a>
							<span><i class="fa-solid fa-angle-right"></i></span>
							<p class="bold">Login</p>
						</div>
						<h1>Login</h1>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-5 m-auto">
					<div class="login-form">
						{{-- Session error message --}}
						@if (session('error'))
							<div class="alert alert-danger">
								{{ session('error') }}
							</div>
						@endif
						@if(session('success'))
							<div class="alert alert-success">{{ session('success') }}</div>
						@endif

						@if(session('warning'))
							<div class="alert alert-warning">{{ session('warning') }}</div>
						@endif

						@if(session('info'))
							<div class="alert alert-info">{{ session('info') }}</div>
						@endif

						{{-- Validation errors --}}
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $err)
										<li>{{ $err }}</li>
									@endforeach
								</ul>
							</div>
						@endif
						<h3>Welcome Back</h3>
						<p>Please fill your email and password to sign in.</p>
						<form action="{{ route('auth.login.post') }}" method="POST">
  						  @csrf
							<div class="single-input">
								<label>Email</label>
								<input type="text" name="email" placeholder="Email address" />
							</div>
							<div class="single-input">
								<label>Password</label>
								<input type="password" name="password" placeholder="Enter your password" />
							</div>
							<div class="button mt-30">
								<button type="submit" class="theme-btn1">Sign In</button>
							</div>
							<div class="text-center">
								<p class="text">
									Don’t have an account? <a href="{{ route('auth.signup') }}">Sign Up Today.</a> <br />
									<a href="{{ route('auth.forgot') }}">Forgot Password</a>
								</p>
								<p class="or"><span>Or</span></p>
								<a href="#" class="google-btn"><img src="assets/img/icons/google.svg" alt="vexon" /> Sign Up With Google</a>
								<a href="#" class="google-btn mt-20"><img src="assets/img/icons/facebook.svg" alt="vexon" /> Sign Up With Facebook</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!--===== CONTENT AREA END=======-->
@endsection

@push('scripts')
<script>
$(document).ready(function(){

    $('form').on('submit', function(e){
        let valid = true;

        // Remove previous error messages
        $('.error-msg').remove();

        // Email validation
        const email = $('input[name="email"]').val().trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(email === ''){
            $('input[name="email"]').after('<span class="error-msg" style="color:red;">Email is required</span>');
            valid = false;
        } else if(!emailPattern.test(email)){
            $('input[name="email"]').after('<span class="error-msg" style="color:red;">Enter a valid email</span>');
            valid = false;
        }

        // Password validation
        const password = $('input[name="password"]').val().trim();
        if(password === ''){
            $('input[name="password"]').after('<span class="error-msg" style="color:red;">Password is required</span>');
            valid = false;
        } else if(password.length < 6){
            $('input[name="password"]').after('<span class="error-msg" style="color:red;">Password must be at least 6 characters</span>');
            valid = false;
        }

        // Prevent form submission if invalid
        if(!valid) e.preventDefault();
    });

});
</script>
@endpush