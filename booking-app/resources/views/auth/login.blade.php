@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Login to Your Account</h4>
      </div>
      <div class="card-body">
        <form id="loginForm" method="POST" action="{{ route('login') }}" novalidate>
          @csrf
          
          <div class="mb-3">
            <label class="form-label">Email Address <span class="text-danger">*</span></label>
            <input 
              type="email" 
              name="email" 
              id="email"
              value="{{ old('email') }}" 
              class="form-control @error('email') is-invalid @enderror"
              required
              placeholder="Enter your email">
            @error('email') 
              <div class="invalid-feedback d-block">
                @if(str_contains($message, 'verify'))
                  Your email is not verified. <a href="{{ route('verification.notice') }}">Verify email</a>
                @else
                  {{ $message }}
                @endif
              </div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Password <span class="text-danger">*</span></label>
            <input 
              type="password" 
              name="password" 
              id="password"
              class="form-control @error('password') is-invalid @enderror"
              required
              placeholder="Enter your password">
            @error('password') 
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3 form-check">
            <input 
              type="checkbox" 
              name="remember" 
              class="form-check-input" 
              id="remember">
            <label class="form-check-label" for="remember">
              Remember me
            </label>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
          </div>

          <div class="text-center mt-3">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#loginForm').validate({
    rules: {
      email: {
        required: true,
        email: true
      },
      password: {
        required: true,
        minlength: 6
      }
    },
    messages: {
      email: {
        required: "Email is required",
        email: "Please enter a valid email address"
      },
      password: {
        required: "Password is required",
        minlength: "Password must be at least 6 characters"
      }
    },
    errorClass: 'is-invalid',
    errorElement: 'div',
    errorPlacement: function(error, element) {
      error.addClass('invalid-feedback d-block');
      element.after(error);
    },
    highlight: function(element) {
      $(element).addClass('is-invalid').removeClass('is-valid');
    },
    unhighlight: function(element) {
      $(element).addClass('is-valid').removeClass('is-invalid');
    }
  });
});
</script>
@endsection
