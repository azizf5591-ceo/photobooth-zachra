<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\MotorRental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MotorRentalController extends Controller
{
    public function welcome()
    {
        $motors = Motor::orderBy('category')->orderBy('price_per_day')->get();
        $motorsByCategory = $motors->groupBy('category');

        return view('motor.welcome', compact('motors', 'motorsByCategory'));
    }

    public function index(Request $request)
    {
        $motors = Motor::orderBy('category')->orderBy('name')->get();
        $categories = $motors->pluck('category')->unique()->values();
        $selectedMotorId = $request->query('motor_id');

        return view('motor.index', compact('motors', 'categories', 'selectedMotorId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'motor_id'          => ['required', 'exists:motors,id'],
            'customer_name'     => ['required', 'string', 'max:120'],
            'customer_phone'    => ['required', 'string', 'max:30'],
            'start_date'        => ['required', 'date'],
            'end_date'          => ['required', 'date', 'after_or_equal:start_date'],
            'helm_qty'          => ['required', 'integer', 'min:0', 'max:2'],
            'include_raincoat'  => ['nullable', 'boolean'],
            'guarantee_type'    => ['required', 'string', 'max:60'],
            'deposit_amount'    => ['nullable', 'integer', 'min:0'],
            'handover_type'     => ['required', 'string', 'max:60'],
            'handover_location' => ['nullable', 'string', 'max:255'],
            'notes'             => ['nullable', 'string', 'max:500'],
            'payment_method'    => ['required', 'string', 'max:50'],
        ]);

        $motor = Motor::findOrFail($validated['motor_id']);
        $start = Carbon::parse($validated['start_date'])->startOfDay();
        $end   = Carbon::parse($validated['end_date'])->startOfDay();

        $hasConflict = MotorRental::where('motor_id', $motor->id)
            ->where('payment_status', '!=', 'cancelled')
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->with('error', 'Rentang tanggal tersebut sudah terbooking untuk motor ini.');
        }

        $totalDays = max(1, $start->diffInDays($end) + 1);
        $deposit = ($validated['guarantee_type'] === 'Deposit Tunai')
            ? (int) ($validated['deposit_amount'] ?? 0)
            : 0;
        $totalPrice = ($motor->price_per_day * $totalDays) + $deposit;

        $rental = MotorRental::create([
            'invoice_code'      => 'RRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'motor_id'          => $motor->id,
            'customer_name'     => $validated['customer_name'],
            'customer_phone'    => $validated['customer_phone'],
            'start_date'        => $start->toDateString(),
            'end_date'          => $end->toDateString(),
            'total_days'        => $totalDays,
            'helm_qty'          => $validated['helm_qty'],
            'include_raincoat'  => $request->boolean('include_raincoat'),
            'guarantee_type'    => $validated['guarantee_type'],
            'deposit_amount'    => $deposit,
            'handover_type'     => $validated['handover_type'],
            'handover_location' => $validated['handover_location'] ?? 'Garasi Rahmat Rental Motor',
            'notes'             => $validated['notes'] ?? null,
            'payment_method'    => $validated['payment_method'],
            'payment_status'    => 'paid',
            'total_price'       => $totalPrice,
            'paid_at'           => now(),
        ]);

        return redirect()->route('motor.receipt', $rental->invoice_code);
    }

    public function receipt(string $invoiceCode)
    {
        $rental = MotorRental::with('motor')->where('invoice_code', $invoiceCode)->firstOrFail();

        return view('motor.receipt', compact('rental'));
    }
}