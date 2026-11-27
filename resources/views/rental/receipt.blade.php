<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Struk & Serah Terima — {{ $rental->booking_code }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #ffffff !important; }
      .sheet { box-shadow: none !important; border-color: #cbd5e1 !important; }
    }
  </style>
</head>
<body class="bg-zinc-950 text-zinc-900 min-h-screen py-8 px-4">
  <div class="max-w-3xl mx-auto space-y-5">
    @if (session('success'))
      <div class="no-print rounded-2xl bg-emerald-950/80 border border-emerald-800 px-4 py-3 text-sm text-emerald-200">
        {{ session('success') }}
      </div>
    @endif

    <div class="no-print flex flex-wrap items-center justify-between gap-3">
      <a href="{{ route('rental.index') }}" class="text-xs font-semibold text-zinc-400 hover:text-white">
        ← Buat Sewa Baru
      </a>
      <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-white text-zinc-950 hover:bg-zinc-200 font-bold text-xs sm:text-sm transition cursor-pointer">
        🖨️ Cetak Struk & Surat Serah Terima
      </button>
    </div>

    <div class="sheet bg-white rounded-3xl p-6 sm:p-9 shadow-2xl border border-zinc-200 space-y-8">
      <!-- Bagian 1: Struk Pembayaran -->
      <section class="space-y-5">
        <div class="flex items-start justify-between border-b border-dashed border-zinc-300 pb-5">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-zinc-500">Bukti Transaksi Resmi</p>
            <h1 class="text-2xl font-extrabold text-zinc-900">{{ $setting->rental_name ?? 'Zachra Rent Car' }}</h1>
            <p class="text-xs font-mono text-zinc-600 mt-1">Kode Booking: <strong>{{ $rental->booking_code }}</strong></p>
          </div>
          <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-emerald-100 text-emerald-800">
            {{ strtoupper($rental->payment_status) }}
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">Penyewa</span>
            <span class="font-bold text-zinc-900">{{ $rental->customer_name }}</span>
          </div>
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">No. HP / WA</span>
            <span class="font-semibold text-zinc-900">{{ $rental->customer_phone }}</span>
          </div>
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">Unit & Plat Nomor</span>
            <span class="font-bold text-zinc-900">{{ $rental->car->name ?? '-' }} <span class="font-mono text-xs text-zinc-600">({{ $rental->car->plate_number ?? '-' }})</span></span>
          </div>
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">Jangka Waktu Sewa</span>
            <span class="font-semibold text-zinc-900">
              {{ $rental->start_date->format('d/m/Y') }} – {{ $rental->end_date->format('d/m/Y') }} ({{ $rental->total_days }} hari)
            </span>
          </div>
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">Metode Pembayaran</span>
            <span class="font-bold uppercase text-zinc-900">{{ $rental->payment_method }}</span>
          </div>
          <div class="flex justify-between sm:block">
            <span class="text-xs text-zinc-500 block">Waktu Konfirmasi</span>
            <span class="text-zinc-700">{{ optional($rental->paid_at)->format('d/m/Y H:i') ?? '-' }}</span>
          </div>
        </div>

        <div class="rounded-2xl bg-zinc-50 border border-zinc-200 p-4 flex items-center justify-between">
          <div>
            <span class="text-xs text-zinc-500 block">Total Pembayaran Sewa</span>
            <span class="text-xs text-zinc-600">Tarif Rp {{ number_format($rental->car->price_per_day ?? 0, 0, ',', '.') }} × {{ $rental->total_days }} hari</span>
          </div>
          <span class="text-2xl font-extrabold text-zinc-950">
            Rp {{ number_format($rental->total_price, 0, ',', '.') }}
          </span>
        </div>
      </section>

      <!-- Bagian 2: Surat Serah Terima Unit & Jaminan -->
      <section class="pt-7 border-t-2 border-dashed border-zinc-300 space-y-5">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-widest text-zinc-500">Berita Acara Unit & Jaminan</p>
          <h2 class="text-xl font-extrabold text-zinc-900">Surat Serah Terima Kendaraan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm bg-zinc-50 rounded-2xl p-4 border border-zinc-200">
          <div>
            <span class="text-xs text-zinc-500 block">Jenis Jaminan</span>
            <span class="font-bold text-zinc-900 uppercase">{{ str_replace('_', ' ', $rental->guarantee_type) }}</span>
            @if ($rental->guarantee_detail)
              <span class="block text-xs text-zinc-600 mt-0.5">Detail: {{ $rental->guarantee_detail }}</span>
            @endif
          </div>
          <div>
            <span class="text-xs text-zinc-500 block">Nominal Deposit Tunai</span>
            <span class="font-bold text-zinc-900">Rp {{ number_format($rental->deposit_amount, 0, ',', '.') }}</span>
          </div>
          <div>
            <span class="text-xs text-zinc-500 block">Skema Serah Terima</span>
            <span class="font-bold text-zinc-900">{{ $rental->handover_method === 'delivery' ? 'Antar ke Lokasi' : 'Ambil di Garasi / Kantor' }}</span>
          </div>
          <div>
            <span class="text-xs text-zinc-500 block">Lokasi Serah Terima</span>
            <span class="font-semibold text-zinc-900">{{ $rental->handover_location ?? '-' }}</span>
          </div>
        </div>

        <div class="text-sm">
          <span class="text-xs font-bold uppercase tracking-wider text-zinc-500 block mb-1">Catatan Kondisi Awal & Kelengkapan</span>
          <p class="p-3.5 rounded-xl border border-zinc-200 text-zinc-700 bg-white">
            {{ $rental->handover_notes ?? '-' }}
          </p>
        </div>

        <div class="grid grid-cols-2 gap-8 pt-6 text-center text-xs text-zinc-600">
          <div>
            <p class="mb-14 font-semibold text-zinc-800">Pihak Penyewa</p>
            <p class="border-t border-zinc-400 pt-1 font-bold text-zinc-900">{{ $rental->customer_name }}</p>
          </div>
          <div>
            <p class="mb-14 font-semibold text-zinc-800">Petugas / Rental</p>
            <p class="border-t border-zinc-400 pt-1 font-bold text-zinc-900">{{ $setting->rental_name ?? 'Zachra Rent Car' }}</p>
          </div>
        </div>
      </section>
    </div>
  </div>
</body>
</html>