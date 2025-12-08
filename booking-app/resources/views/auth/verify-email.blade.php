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
      <div class="card mt-4">
        <div class="card-body text-center">
          <h5 class="card-title mb-4">Verify Your Email</h5>
          <form method="POST" action="{{ route('verification.auto-verify') }}">
            @csrf
            <button type="submit" class="btn btn-success btn-lg">Verify Email</button>
          </form>
          <hr class="my-4">
          <p class="text-muted mb-3">Or click this link:</p>
          <a href="{{ $verificationUrl }}" class="btn btn-outline-primary">Verify Link</a>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h5 class="card-title">Didn't receive verification email?</h5>
          <p class="text-muted">Click the button to regenerate a new verification link.</p>
          <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button class="btn btn-secondary">Regenerate Link</button>
          </form>
        </div>
      </div>
    @endif

    <div class="mt-4">
      <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-secondary">Logout</button>
      </form>
    </div>
  </div>
</div>
@endsection
