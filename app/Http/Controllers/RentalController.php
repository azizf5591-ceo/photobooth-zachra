<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use App\Models\RentalSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function welcome()
{
    $setting = RentalSetting::first();
    $cars = Car::orderBy('id')->get();
    $carsByCategory = $cars->groupBy('category');

    return view('rental.welcome', compact('setting', 'cars', 'carsByCategory'));
}

public function index()
{
    $setting = RentalSetting::first();
    $cars = Car::orderBy('id')->get();
    $categories = $cars->pluck('category')->unique()->values();

    return view('rental.index', compact('setting', 'cars', 'categories'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id'            => ['required', 'exists:cars,id'],
            'customer_name'     => ['required', 'string', 'max:120'],
            'customer_phone'    => ['required', 'string', 'max:30'],
            'start_date'        => ['required', 'date'],
            'end_date'          => ['required', 'date', 'after_or_equal:start_date'],
            'payment_method'    => ['required', 'in:qris,transfer,cash'],
            'guarantee_type'    => ['required', 'in:ktp,sim,deposit_cash'],
            'guarantee_detail'  => ['nullable', 'string', 'max:150'],
            'deposit_amount'    => ['nullable', 'integer', 'min:0'],
            'handover_method'   => ['required', 'in:pickup,delivery'],
            'handover_location' => ['nullable', 'string', 'max:150'],
            'handover_notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        $car = Car::findOrFail($validated['car_id']);

        if ($car->status !== 'available') {
            return back()->withInput()->with('error', 'Unit mobil sedang tidak tersedia untuk disewa.');
        }

        $start = Carbon::parse($validated['start_date'])->startOfDay();
        $end   = Carbon::parse($validated['end_date'])->startOfDay();

        $hasConflict = Rental::where('car_id', $car->id)
            ->where('payment_status', '!=', 'cancelled')
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->with('error', 'Rentang tanggal tersebut sudah terbooking untuk mobil ini.');
        }

        $totalDays  = $start->diffInDays($end) + 1;
        $totalPrice = $totalDays * (int) $car->price_per_day;
        $deposit    = $validated['guarantee_type'] === 'deposit_cash'
            ? (int) ($validated['deposit_amount'] ?? 0)
            : 0;

        $bookingCode = 'RNT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $rental = Rental::create([
            'booking_code'      => $bookingCode,
            'car_id'            => $car->id,
            'customer_name'     => $validated['customer_name'],
            'customer_phone'    => $validated['customer_phone'],
            'start_date'        => $start->toDateString(),
            'end_date'          => $end->toDateString(),
            'total_days'        => $totalDays,
            'total_price'       => $totalPrice,
            'payment_method'    => $validated['payment_method'],
            'guarantee_type'    => $validated['guarantee_type'],
            'guarantee_detail'  => $validated['guarantee_detail'] ?? null,
            'deposit_amount'    => $deposit,
            'handover_method'   => $validated['handover_method'],
            'handover_location' => $validated['handover_location'] ?? 'Kantor / Garasi Rental',
            'handover_notes'    => $validated['handover_notes'] ?? 'Kondisi unit baik, BBM sesuai kesepakatan, kelengkapan standar dicek saat serah terima.',
            'payment_status'    => 'paid',
            'rental_status'     => 'booked',
            'paid_at'           => now(),
        ]);

        return redirect()->route('rental.receipt', $rental->booking_code)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Struk pembayaran dan surat serah terima telah terbit.');
    }

    public function receipt(string $bookingCode)
    {
        $setting = RentalSetting::first();
        $rental  = Rental::with('car')->where('booking_code', $bookingCode)->firstOrFail();

        return view('rental.receipt', compact('setting', 'rental'));
    }
}