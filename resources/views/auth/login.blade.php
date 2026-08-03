@extends('layouts.auth')

@section('title','Login')

@section('content')

<div class="auth-page">

    <!-- Background -->

    <div class="auth-background">

        <div class="gradient"></div>

        <div class="floating-egg egg1">🥚</div>
        <div class="floating-egg egg2">🥚</div>
        <div class="floating-egg egg3">🥚</div>
        <div class="floating-egg egg4">🥚</div>

    </div>

    <div class="auth-container">

        <!--==================================
            LEFT PANEL
        ===================================-->

        <div class="auth-left">

            <img
                src="{{ asset('images/homelogo.png') }}"
                class="logo">

            <span class="badge">

                🌱 Grow Your Wealth Daily

            </span>

            <h1>

                Welcome Back
                to Your
                Digital Farm

            </h1>

            <p>

                Your hens are waiting to produce today's eggs.

                Log in to manage your flock, complete trays,
                and grow your investment.

            </p>

            <div class="hero-hen">

                <img
                    src="{{ asset('images/xl-hen.png') }}"
                    alt="Large Hen">

            </div>

            <!-- Farm Preview -->

            <div class="farm-preview">

                <div class="preview-card">

                    <span>

                        🥚 Today's Eggs

                    </span>

                    <strong>

                        18

                    </strong>

                </div>

                <div class="preview-card">

                    <span>

                        🐔 Active Hens

                    </span>

                    <strong>

                        7

                    </strong>

                </div>

                <div class="preview-card">

                    <span>

                        🧺 Tray Progress

                    </span>

                    <strong>

                        8 / 12

                    </strong>

                </div>

            </div>

        </div>

        <!--==================================
            LOGIN CARD
        ===================================-->

        <div class="auth-right">

            <div class="login-card">

                <div class="card-header">

                    <h2>

                        Sign Into
                        My Farm

                    </h2>

                    <p>

                        Continue growing your digital wealth.

                    </p>

                </div>

                <form
                    method="POST"
                    action="/login">

                    @csrf

                    <div class="form-group">

                        <label>

                            Email Address

                        </label>

                        <div class="input-group">

                            <i class="fa fa-envelope"></i>

                            <input

                                type="email"

                                name="email"

                                value="{{ old('email') }}"

                                placeholder="Enter your email"

                                required

                                autofocus>

                        </div>

                        @error('email')

                            <small>

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                    <div class="form-group">

                        <label>

                            Password

                        </label>

                        <div class="input-group">

                            <i class="fa fa-lock"></i>

                            <input

                                id="password"

                                type="password"

                                name="password"

                                placeholder="Password"

                                required>

                            <button

                                type="button"

                                id="togglePassword"

                                class="toggle-password">

                                <i class="fa fa-eye"></i>

                            </button>

                        </div>

                        @error('password')

                            <small>

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                    <div class="login-options">

                        <label>

                            <input
                                type="checkbox"
                                name="remember">

                            Remember Me

                        </label>

                        @if (Route::has('password.request'))

                        <a href="{{ route('password.request') }}">

                            Forgot Password?

                        </a>

                        @endif

                    </div>

                    <button
                        class="btn-login">

                        <i class="fa fa-right-to-bracket"></i>

                        Sign Into My Farm

                    </button>

                </form>

                <div class="divider">

                    <span>

                        OR

                    </span>

                </div>

                <a
                    href="/register"
                    class="btn-register">

                    🌱 Start Your Digital Farm

                </a>

                <div class="secure-footer">

                    <div>

                        🔒 SSL Protected

                    </div>

                    <div>

                        🛡 Secure Investment Platform

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection