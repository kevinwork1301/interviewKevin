@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Create Account</h4>
      </div>
      <div class="card-body">
        <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
          @csrf
          
          <div class="mb-3">
            <label class="form-label">First Name <span class="text-danger">*</span></label>
            <input 
              type="text" 
              name="first_name" 
              id="first_name"
              value="{{ old('first_name') }}" 
              class="form-control @error('first_name') is-invalid @enderror"
              required
              minlength="2"
              maxlength="255"
              placeholder="Enter first name">
            @error('first_name') 
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Last Name <span class="text-danger">*</span></label>
            <input 
              type="text" 
              name="last_name" 
              id="last_name"
              value="{{ old('last_name') }}" 
              class="form-control @error('last_name') is-invalid @enderror"
              required
              minlength="2"
              maxlength="255"
              placeholder="Enter last name">
            @error('last_name') 
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address <span class="text-danger">*</span></label>
            <input 
              type="email" 
              name="email" 
              id="email"
              value="{{ old('email') }}" 
              class="form-control @error('email') is-invalid @enderror"
              required
              placeholder="Enter valid email">
            @error('email') 
              <div class="invalid-feedback d-block">
                @if(str_contains($message, 'unique'))
                  This email is already registered. <a href="{{ route('login') }}">Login here</a>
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
              minlength="8"
              placeholder="Min. 8 characters">
            @error('password') 
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">At least 8 characters</small>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
            <input 
              type="password" 
              name="password_confirmation" 
              id="password_confirmation"
              class="form-control @error('password_confirmation') is-invalid @enderror"
              required
              minlength="8"
              placeholder="Confirm password">
            @error('password_confirmation') 
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">Register</button>
          </div>

          <div class="text-center mt-3">
            Already have an account? <a href="{{ route('login') }}">Login here</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#registerForm').validate({
    rules: {
      first_name: {
        required: true,
        minlength: 2,
        maxlength: 255,
        pattern: /^[a-zA-Z\s'-]+$/
      },
      last_name: {
        required: true,
        minlength: 2,
        maxlength: 255,
        pattern: /^[a-zA-Z\s'-]+$/
      },
      email: {
        required: true,
        email: true
      },
      password: {
        required: true,
        minlength: 8
      },
      password_confirmation: {
        required: true,
        minlength: 8,
        equalTo: "#password"
      }
    },
    messages: {
      first_name: {
        required: "First name is required",
        minlength: "First name must be at least 2 characters",
        maxlength: "First name cannot exceed 255 characters",
        pattern: "First name can only contain letters, spaces, hyphens, and apostrophes"
      },
      last_name: {
        required: "Last name is required",
        minlength: "Last name must be at least 2 characters",
        maxlength: "Last name cannot exceed 255 characters",
        pattern: "Last name can only contain letters, spaces, hyphens, and apostrophes"
      },
      email: {
        required: "Email is required",
        email: "Please enter a valid email address"
      },
      password: {
        required: "Password is required",
        minlength: "Password must be at least 8 characters"
      },
      password_confirmation: {
        required: "Password confirmation is required",
        minlength: "Password must be at least 8 characters",
        equalTo: "Passwords do not match"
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
