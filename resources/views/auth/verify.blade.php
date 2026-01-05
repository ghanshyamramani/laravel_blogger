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
                            <p class="bold">Verify Your Email</p>
                        </div>
                        <h1>Verify Your Email</h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5 m-auto">
                    <div class="login-form">
                        <div class="text-center">
                            <div class="forgot-icon">
                               <img src="{{ asset('assets/img/icons/verify.svg') }}" alt="vexon" />
                            </div>
                            <h3 class="mt-20">Verify Your Email!</h3>
                            <p>
                                We sent you a verification link via email. Please click it to verify your email address.
                                If you don’t see it, please wait up to 5 mins or check your SPAM folder.
                            </p>
                        </div>

                        <!-- Success message if verification email resent -->
                        @if (session('message'))
                            <div class="alert alert-success mt-3">
                                {{ session('message') }}
                            </div>
                        @endif

                     
                     <form action="{{ route('auth.verify.confirm') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $user->id }}">
                        <button type="submit" class="theme-btn1">Verify Account</button>
                    </form>

                        <!-- Link to login if already verified -->
                        <div class="text-center mt-20">
                            <p>
                                Already verified? <a href="{{ route('auth.login') }}">Login Here</a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== CONTENT AREA END=======-->
@endsection