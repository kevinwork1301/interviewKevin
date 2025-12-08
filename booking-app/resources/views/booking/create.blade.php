@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create New Booking</h4>
            </div>
            <div class="card-body">
                <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" novalidate>
                    @csrf

                    <div class="card mb-4 border-light">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Customer Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input 
                                  type="text" 
                                  name="customer_name" 
                                  id="customer_name"
                                  class="form-control @error('customer_name') is-invalid @enderror" 
                                  value="{{ old('customer_name') }}" 
                                  required
                                  minlength="2"
                                  maxlength="255"
                                  placeholder="Enter customer name">
                                @error('customer_name') 
                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Customer Email <span class="text-danger">*</span></label>
                                <input 
                                  type="email" 
                                  name="customer_email" 
                                  id="customer_email"
                                  class="form-control @error('customer_email') is-invalid @enderror" 
                                  value="{{ old('customer_email') }}" 
                                  required
                                  placeholder="Enter customer email">
                                @error('customer_email') 
                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4 border-light">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Booking Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Booking Date <span class="text-danger">*</span></label>
                                <input 
                                  type="date" 
                                  name="booking_date" 
                                  id="booking_date"
                                  class="form-control @error('booking_date') is-invalid @enderror" 
                                  value="{{ old('booking_date') ?? date('Y-m-d') }}" 
                                  required
                                  min="{{ date('Y-m-d') }}">
                                @error('booking_date') 
                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Booking Type <span class="text-danger">*</span></label>
                                <select 
                                  name="booking_type" 
                                  id="booking_type" 
                                  class="form-select @error('booking_type') is-invalid @enderror" 
                                  required>
                                    <option value="">-- Select Booking Type --</option>
                                    <option value="full" {{ old('booking_type') == 'full' ? 'selected' : '' }}>Full Day (00:00 - 23:59)</option>
                                    <option value="half" {{ old('booking_type') == 'half' ? 'selected' : '' }}>Half Day</option>
                                    <option value="custom" {{ old('booking_type') == 'custom' ? 'selected' : '' }}>Custom Time</option>
                                </select>
                                @error('booking_type') 
                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3" id="slot_wrapper" style="display:none;">
                                <label class="form-label">Booking Slot <span class="text-danger">*</span></label>
                                <select 
                                  name="booking_slot" 
                                  id="booking_slot" 
                                  class="form-select @error('booking_slot') is-invalid @enderror">
                                    <option value="">-- Select Slot --</option>
                                    <option value="first_half" {{ old('booking_slot') == 'first_half' ? 'selected' : '' }}>First Half (00:00 - 11:59)</option>
                                    <option value="second_half" {{ old('booking_slot') == 'second_half' ? 'selected' : '' }}>Second Half (12:00 - 23:59)</option>
                                </select>
                                @error('booking_slot') 
                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="time_wrapper" style="display:none;">
                                <div class="mb-3">
                                    <label class="form-label">Booking From <span class="text-danger">*</span></label>
                                    <input 
                                      type="time" 
                                      name="start_time" 
                                      id="start_time"
                                      class="form-control @error('start_time') is-invalid @enderror" 
                                      value="{{ old('start_time') }}">
                                    @error('start_time') 
                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Booking To <span class="text-danger">*</span></label>
                                    <input 
                                      type="time" 
                                      name="end_time" 
                                      id="end_time"
                                      class="form-control @error('end_time') is-invalid @enderror" 
                                      value="{{ old('end_time') }}">
                                    @error('end_time') 
                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @error('overlap')
                              <div class="alert alert-danger" role="alert">
                                <strong>Booking Conflict:</strong> {{ $message }}
                              </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">Create Booking</button>
                        <a href="{{ route('booking.list') }}" class="btn btn-secondary btn-lg">View My Bookings</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h5 class="mb-0">Booking Rules</h5>
            </div>
            <div class="card-body small">
                <p><strong>No Overlapping Bookings:</strong></p>
                <ul>
                    <li><strong>Full Day:</strong> Blocks entire day (00:00-23:59)</li>
                    <li><strong>Half Day:</strong> 
                        <ul>
                            <li>First Half: 00:00-11:59</li>
                            <li>Second Half: 12:00-23:59</li>
                        </ul>
                    </li>
                    <li><strong>Custom:</strong> Specific time range</li>
                </ul>
                <hr>
                <p class="mb-0"><strong>Conflicts Prevented:</strong></p>
                <ul>
                    <li>Full Day prevents all other bookings</li>
                    <li>Half Day prevents overlapping times and Full Day</li>
                    <li>Custom prevents any time overlap</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
  // Toggle fields based on booking type
  function toggleFields() {
    var type = $('#booking_type').val();
    $('#slot_wrapper').toggle(type === 'half');
    $('#time_wrapper').toggle(type === 'custom');
    
    // Update validation rules
    if (type === 'half') {
      $('#booking_slot').prop('required', true);
      $('#start_time').prop('required', false);
      $('#end_time').prop('required', false);
    } else if (type === 'custom') {
      $('#booking_slot').prop('required', false);
      $('#start_time').prop('required', true);
      $('#end_time').prop('required', true);
    } else {
      $('#booking_slot').prop('required', false);
      $('#start_time').prop('required', false);
      $('#end_time').prop('required', false);
    }
    
    $('#bookingForm').validate().form();
  }
  
  $('#booking_type').on('change', toggleFields);
  toggleFields();

  // Booking form validation
  $('#bookingForm').validate({
    rules: {
      customer_name: {
        required: true,
        minlength: 2,
        maxlength: 255
      },
      customer_email: {
        required: true,
        email: true
      },
      booking_date: {
        required: true,
        date: true
      },
      booking_type: {
        required: true
      },
      booking_slot: {
        required: function() {
          return $('#booking_type').val() === 'half';
        }
      },
      start_time: {
        required: function() {
          return $('#booking_type').val() === 'custom';
        }
      },
      end_time: {
        required: function() {
          return $('#booking_type').val() === 'custom';
        },
        time_after_start: function() {
          if ($('#booking_type').val() === 'custom') {
            var start = $('#start_time').val();
            var end = $('#end_time').val();
            if (start && end) {
              return end > start;
            }
          }
          return true;
        }
      }
    },
    messages: {
      customer_name: {
        required: "Customer name is required",
        minlength: "Name must be at least 2 characters",
        maxlength: "Name cannot exceed 255 characters"
      },
      customer_email: {
        required: "Customer email is required",
        email: "Please enter a valid email"
      },
      booking_date: {
        required: "Booking date is required",
        date: "Please enter a valid date"
      },
      booking_type: {
        required: "Please select a booking type"
      },
      booking_slot: {
        required: "Please select a booking slot"
      },
      start_time: {
        required: "Start time is required"
      },
      end_time: {
        required: "End time is required",
        time_after_start: "End time must be after start time"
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

  // Custom validation method for time comparison
  $.validator.addMethod('time_after_start', function(value, element) {
    var start = $('#start_time').val();
    var end = value;
    if (!start || !end) return true;
    return end > start;
  }, 'End time must be after start time');
});
</script>
@endsection
