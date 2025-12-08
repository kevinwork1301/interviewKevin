@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <h2>Verify Your Email</h2>
    <p class="text-muted">Please verify your email address to access the booking system.</p>

    @if(session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($verificationUrl)
      <div class="alert alert-info">
        <p><strong>Manual Verification Link (valid for 24 hours):</strong></p>
        <p style="word-break: break-all;">
          <a href="{{ $verificationUrl }}" class="btn btn-sm btn-primary">Click here to verify email</a>
        </p>
        <p class="text-muted small mt-2">Or copy this URL:</p>
        <code style="word-break: break-all;">{{ $verificationUrl }}</code>
      </div>
    @endif

    <div class="card mt-4">
      <div class="card-body">
        <h5 class="card-title">Didn't receive verification email?</h5>
        <form method="POST" action="{{ route('verification.resend') }}">
          @csrf
          <button class="btn btn-secondary">Resend Verification Email</button>
        </form>
      </div>
    </div>

    <div class="mt-4">
      <a href="{{ route('logout') }}" class="btn btn-outline-secondary">Back to Home</a>
    </div>
  </div>
</div>
@endsection
