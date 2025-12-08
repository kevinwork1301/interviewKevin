@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Bookings</h2>
            <a href="{{ route('booking.create') }}" class="btn btn-primary">+ New Booking</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @forelse($bookings as $booking)
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="mb-0">{{ $booking->customer_name }}</h6>
                            <small class="text-muted">{{ $booking->customer_email }}</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-primary">
                                @if($booking->booking_type == 'full')
                                    Full Day
                                @elseif($booking->booking_type == 'half')
                                    Half Day ({{ ucfirst(str_replace('_', ' ', $booking->booking_slot)) }})
                                @else
                                    Custom
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Date:</strong><br>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                        </div>
                        <div class="col-md-4">
                            <strong>Time:</strong><br>
                            {{ $booking->start_time }} - {{ $booking->end_time }}
                        </div>
                        <div class="col-md-4">
                            <strong>Booked On:</strong><br>
                            {{ $booking->created_at->format('M d, Y H:i') }}
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">ID: #{{ $booking->id }}</small>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                <p>No bookings yet. <a href="{{ route('booking.create') }}">Create your first booking</a>.</p>
            </div>
        @endforelse

        <div class="mt-4">
            <a href="{{ route('booking.create') }}" class="btn btn-primary">+ New Booking</a>
        </div>
    </div>
</div>
@endsection
