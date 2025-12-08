<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BookingController extends Controller
{
    const FIRST_HALF_START = '00:00:00';
    const FIRST_HALF_END = '11:59:59';
    const SECOND_HALF_START = '12:00:00';
    const SECOND_HALF_END = '23:59:59';
    const FULL_START = '00:00:00';
    const FULL_END = '23:59:59';

    public function create()
    {
        return view('booking.create');
    }

    public function list()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->orderBy('booking_date', 'desc')
            ->get();
        return view('booking.list', ['bookings' => $bookings]);
    }

    public function store(Request $request)
    {
        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'booking_date' => 'required|date',
            'booking_type' => ['required', Rule::in(['full','half','custom'])],
            'booking_slot' => 'nullable|in:first_half,second_half',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ];

        $validated = $request->validate($rules);

        $date = Carbon::parse($validated['booking_date'])->format('Y-m-d');

        if ($validated['booking_type'] === 'full') {
            $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::FULL_START);
            $end   = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::FULL_END);
        } elseif ($validated['booking_type'] === 'half') {
            if (!isset($validated['booking_slot'])) {
                return back()->withErrors(['booking_slot' => 'Booking slot required for half day.'])->withInput();
            }
            if ($validated['booking_slot'] === 'first_half') {
                $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::FIRST_HALF_START);
                $end   = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::FIRST_HALF_END);
            } else {
                $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::SECOND_HALF_START);
                $end   = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . self::SECOND_HALF_END);
            }
        } else {
            if (empty($validated['start_time']) || empty($validated['end_time'])) {
                return back()->withErrors(['start_time' => 'Start and end required for custom booking'])->withInput();
            }
            $start = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$validated['start_time']);
            $end   = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$validated['end_time']);
        }

        return DB::transaction(function() use ($validated, $date, $start, $end, $request) {
            $overlap = Booking::where('booking_date', $date)
                ->where(function($q) use ($start, $end) {
                    $q->where(function($q2) use ($start, $end) {
                        $q2->where('start_datetime', '<', $end)
                           ->where('end_datetime', '>', $start);
                    });
                })
                ->lockForUpdate()
                ->exists();

            if ($overlap) {
                return back()
                    ->withErrors(['overlap' => 'Requested slot overlaps with an existing booking.'])
                    ->withInput();
            }

            $booking = Booking::create([
                'user_id' => $request->user()->id ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'booking_date' => $date,
                'booking_type' => $validated['booking_type'],
                'booking_slot' => $validated['booking_slot'] ?? null,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'start_datetime' => $start->toDateTimeString(),
                'end_datetime' => $end->toDateTimeString(),
            ]);

            return redirect()->route('booking.create')->with('success','Booking created successfully.');
        }, 5);
    }
}
