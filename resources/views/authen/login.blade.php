@extends('authen.temp')

@section('content')
<div class="login-box">
  <div class="login-logo">
    <a href="../../index2.html"><b>Lanz Market</b></a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>

      <form action="{{ route('login.post') }}" method="post">
        {{ csrf_field() }}
        <div class="input-group mb-3">
          <input type="email" class="form-control" name="email" placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <!-- Google reCAPTCHA -->
        <div class="g-recaptcha mb-3" data-sitekey="YOUR_SITE_KEY"></div>
        <!-- Replace YOUR_SITE_KEY with your actual reCAPTCHA site key -->

        <div class="row">
          <!-- /.col -->
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <!-- Menambahkan tombol login dengan Google -->
      <div class="social-auth-links text-center">
        <a href="{{ route('login.google') }}" class="btn btn-danger btn-block">
          <i class="fab fa-google"></i> Login with Google
        </a>
      </div>
      
      <p class="mb-0">
        <a href="/register" class="text-center">Register a new membership</a>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>

@endsection

@section('scripts')
<!-- Google reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
