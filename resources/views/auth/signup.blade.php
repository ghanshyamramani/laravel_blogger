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
							<a href="#">Home</a>
							<span><i class="fa-solid fa-angle-right"></i></span>
							<p class="bold">Sign Up</p>
						</div>
						<h1>Sign Up</h1>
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
						<h4>Create Your Account</h4>
						<p>Create an account today and start using Vexon</p>
						
						<form action="{{ route('auth.signup.post') }}" method="POST">
							@csrf
							<div class="single-input">
								<label>Name</label>
								<input type="text" placeholder="Your name" name="name">
							</div>
							<div class="single-input">
								<label>Email</label>
								<input type="text" placeholder="Email address" name="email"/>
							</div>
							<div class="single-input">
								<label>Password</label>
								<input type="password" placeholder="Enter your password"  name="password"/>
							</div>
							<div class="button mt-30">
								<button type="submit" class="theme-btn1">Create An Account</button>
							</div>
							<div class="text-start">
								<p class="text"> I have read and agree to the  <input type="checkbox" name="checkbox1" id="checkbox1" /><br></p>
								<label aria-colspan="checkbox1" for="checkbox1"> <a href="#">Terms & Consitions.</a> </label>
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
        $('.error-msg').remove();

        // Name validation
        if($('input[name="name"]').val().trim() === ''){
            $('input[name="name"]').after('<span class="error-msg" style="color:red;">Name is required</span>');
            valid = false;
        }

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

        // Terms checkbox
        if(!$('#checkbox1').is(':checked')){
            $('#checkbox1').after('<span class="error-msg" style="color:red;">You must agree to the Terms & Conditions</span>');
            valid = false;
        }

        if(!valid) e.preventDefault();
    });

});
</script>
@endpush