<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $setting->rental_name ?? 'Pranata Rent Car' }} — Rental Mobil</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-zinc-900 min-h-screen flex flex-col antialiased">
  <!-- Navbar -->
  <header class="sticky top-0 z-30 w-full bg-white/95 backdrop-blur border-b border-zinc-200">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-4 flex items-center justify-between gap-6">
      <a href="{{ route('rental.welcome') }}" class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-md bg-red-600 text-white font-extrabold text-sm tracking-wider">
          PRC
        </span>
        <span class="font-extrabold text-zinc-900 text-lg sm:text-xl tracking-tight">
          {{ $setting->rental_name ?? 'Pranata Rent Car' }}
        </span>
      </a>

      <nav class="flex items-center gap-5 sm:gap-7 text-xs sm:text-sm font-bold uppercase tracking-wide text-zinc-800">
        <a href="{{ route('rental.welcome') }}" class="hover:text-red-600 transition">Beranda</a>
        <a href="#armada" class="hover:text-red-600 transition">Armada Kami</a>
        <a href="{{ route('rental.index') }}" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
          Booking
        </a>
      </nav>
    </div>
  </header>

  <main class="flex-1 w-full">
    <!-- Hero Split dengan Gradasi ke Foto di Sisi Kanan -->
    <section class="relative overflow-hidden border-b border-zinc-200 bg-white">
      <div class="max-w-7xl mx-auto px-6 sm:px-10 py-14 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 relative z-10 space-y-5">
          <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-black uppercase tracking-tight text-zinc-900 leading-[1.08]">
            RENTAL MOBIL <span class="text-red-600">NYAMAN &amp; TERPERCAYA</span> –
            <span class="text-red-600">{{ $setting->rental_name ?? 'Pranata Rent Car' }}</span>
          </h1>

          <p class="text-zinc-700 text-sm sm:text-base italic font-medium max-w-xl leading-relaxed">
            Armada terawat dengan pilihan lengkap untuk harian, keluarga, atau perjalanan luar kota—proses booking cepat, praktis, dan transparan, tinggal pilih unitnya dan atur jadwal sewanya kapan saja.
          </p>

          <div class="pt-2 flex flex-wrap items-center gap-3">
            <a
              href="{{ route('rental.index') }}"
              class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-red-600 to-rose-700 text-white font-extrabold text-xs sm:text-sm uppercase tracking-wider shadow-md hover:brightness-110 transition"
            >
              <span>Pilih Mobil &amp; Booking</span>
              <span>→</span>
            </a>
            <a
              href="#armada"
              class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-zinc-100 text-zinc-900 border border-zinc-300 font-bold text-xs sm:text-sm hover:bg-zinc-200 transition"
            >
              Lihat {{ $cars->count() }} Armada
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 relative">
          <div class="relative rounded-3xl overflow-hidden border border-zinc-200 shadow-lg bg-zinc-100 aspect-[16/11]">
            <img
              src="{{ asset('cars/alphard.jpg') }}"
              alt="{{ $setting->rental_name ?? 'Pranata Rent Car' }}"
              onerror="this.src='{{ asset('cars/innova.jpg') }}'"
              class="w-full h-full object-cover"
            />
            <div class="hidden lg:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-white via-white/60 to-transparent pointer-events-none"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Katalog Armada per Kelas -->
    <section id="armada" class="max-w-7xl mx-auto px-6 sm:px-10 py-14 space-y-12">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-zinc-200 pb-4">
        <div>
          <p class="text-xs font-extrabold uppercase tracking-wider text-red-600">Pilihan Unit</p>
          <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-zinc-900">
            Armada Berdasarkan Kelas
          </h2>
        </div>
        <a href="{{ route('rental.index') }}" class="text-xs sm:text-sm font-bold text-red-600 hover:text-red-700 underline underline-offset-4">
          Ke form booking lengkap →
        </a>
      </div>

      @forelse ($carsByCategory as $category => $categoryCars)
        <div class="space-y-4">
          <div class="flex items-center justify-between">
            <h3 class="text-lg sm:text-xl font-extrabold text-zinc-900">{{ $category }}</h3>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-800">
              {{ $categoryCars->count() }} unit
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($categoryCars as $car)
              <article class="rounded-2xl bg-white border border-zinc-200 overflow-hidden flex flex-col hover:border-red-500/70 hover:shadow-md transition">
                <div class="relative h-44 bg-zinc-100 overflow-hidden">
                  <img
                    src="{{ $car->image_path ? asset(ltrim($car->image_path, '/')) : '' }}"
                    alt="{{ $car->name }}"
                    onerror="this.style.display='none'"
                    class="w-full h-full object-cover"
                  />
                  <span class="absolute top-3 left-3 text-[11px] font-bold px-2.5 py-1 rounded-md bg-zinc-900 text-white">
                    {{ $car->transmission }}
                  </span>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                  <div>
                    <div class="flex items-center justify-between gap-2 text-xs text-zinc-600 mb-1.5">
                      <span class="font-semibold text-red-600">{{ $car->category }}</span>
                      <span class="font-mono font-semibold text-zinc-800 bg-zinc-100 px-2 py-0.5 rounded">
                        {{ $car->plate_number }}
                      </span>
                    </div>
                    <h4 class="text-base font-extrabold text-zinc-900 leading-snug">{{ $car->name }}</h4>
                  </div>

                  <div class="pt-3.5 border-t border-zinc-100 flex items-end justify-between">
                    <div>
                      <p class="text-[11px] text-zinc-500">Tarif per hari</p>
                      <p class="text-base font-black text-zinc-900">
                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                      </p>
                    </div>
                    <a
                      href="{{ route('rental.index') }}"
                      class="text-xs font-bold px-3.5 py-2 rounded-lg bg-zinc-900 text-white hover:bg-red-600 transition"
                    >
                      Sewa
                    </a>
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      @empty
        <p class="text-sm text-zinc-600">Belum ada data mobil di database.</p>
      @endforelse
    </section>
  </main>

  <footer class="border-t border-zinc-200 bg-zinc-50 py-5 text-center text-xs font-medium text-zinc-600">
    {{ $setting->rental_name ?? 'Pranata Rent Car' }} • Laravel + MySQL
  </footer>
</body>
</html>