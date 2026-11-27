<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Struk Order {{ $rental->invoice_code }} — Pranata MotoRent</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-zinc-100 text-zinc-900 min-h-screen py-10 px-4 antialiased">
  <div class="max-w-2xl mx-auto bg-white rounded-xl border border-zinc-200 shadow-sm overflow-hidden">
    <div class="h-1.5 w-full bg-[#FACC15]"></div>
    <div class="bg-[#111111] text-white px-6 py-5 flex items-center justify-between">
      <div>
        <span class="text-xs font-bold uppercase tracking-wider text-[#FACC15]">Bukti Order &amp; Serah Terima</span>
        <h1 class="text-xl font-extrabold mt-0.5">Pranata MotoRent</h1>
      </div>
      <div class="text-right">
        <p class="text-[11px] text-zinc-400">Kode Invoice</p>
        <p class="font-mono font-bold text-sm text-[#FACC15]">{{ $rental->invoice_code }}</p>
      </div>
    </div>

    <div class="p-6 space-y-5 text-sm">
      <div class="grid grid-cols-2 gap-4 pb-4 border-b border-zinc-200">
        <div>
          <p class="text-xs text-zinc-500">Nama Penyewa</p>
          <p class="font-bold">{{ $rental->customer_name }}</p>
          <p class="text-xs text-zinc-600">{{ $rental->customer_phone }}</p>
        </div>
        <div class="text-right">
          <p class="text-xs text-zinc-500">Status Pembayaran</p>
          <span class="inline-block mt-1 px-3 py-0.5 rounded-full text-xs font-bold bg-[#65C15C]/20 text-emerald-800 uppercase">
            LUNAS ({{ $rental->payment_method }})
          </span>
        </div>
      </div>

      <div class="space-y-2.5 pb-4 border-b border-zinc-200">
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Unit Motor</span>
          <span class="font-bold">{{ $rental->motor->name }} ({{ $rental->motor->plate_number }})</span>
        </div>
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Durasi Sewa</span>
          <span class="font-semibold">
            {{ $rental->start_date->format('d/m/Y') }} - {{ $rental->end_date->format('d/m/Y') }} ({{ $rental->total_days }} hari)
          </span>
        </div>
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Kelengkapan</span>
          <span class="font-semibold">{{ $rental->helm_qty }} Helm SNI • {{ $rental->include_raincoat ? 'Dengan Jas Hujan' : 'Tanpa Jas Hujan' }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Jaminan</span>
          <span class="font-semibold">
            {{ $rental->guarantee_type }}
            @if ($rental->deposit_amount > 0)
              (Rp {{ number_format($rental->deposit_amount, 0, ',', '.') }})
            @endif
          </span>
        </div>
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Serah Terima</span>
          <span class="font-semibold">{{ $rental->handover_type }} — {{ $rental->handover_location }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-xs text-zinc-500">Waktu Konfirmasi</span>
          <span>{{ optional($rental->paid_at)->format('d/m/Y H:i') ?? '-' }}</span>
        </div>
      </div>

      <div class="flex items-center justify-between pt-1">
        <span class="font-extrabold text-base">Total Dibayar</span>
        <span class="font-extrabold text-xl text-zinc-900 bg-[#FACC15]/40 px-3 py-1 rounded">
          Rp {{ number_format($rental->total_price, 0, ',', '.') }}
        </span>
      </div>

      <div class="pt-4 flex flex-wrap gap-3 justify-between items-center print:hidden">
        <a href="{{ route('motor.welcome') }}" class="text-xs font-bold text-zinc-600 hover:text-zinc-900">
          ← Kembali ke Home
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-lg bg-[#65C15C] hover:bg-[#57b04e] text-white font-bold text-xs transition">
          Cetak Struk
        </button>
      </div>
    </div>
  </div>
</body>
</html>