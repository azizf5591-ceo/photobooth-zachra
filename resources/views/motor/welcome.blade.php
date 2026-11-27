<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sewa Motor Terpercaya — Pranata MotoRent</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-white text-zinc-900 min-h-screen flex flex-col antialiased">

  <!-- Top Announcement Bar (Kuning) -->
  <div class="w-full bg-[#FACC15] text-zinc-900 text-center py-1.5 px-4 text-xs font-medium italic tracking-wide">
    Pranata MotoRent — Make it Easy &amp; Terpercaya
  </div>

  <!-- Navbar Hitam -->
  <header class="sticky top-0 z-30 w-full bg-[#111111] text-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-4 flex items-center justify-between gap-6">
      <a href="{{ route('motor.welcome') }}" class="flex items-center gap-2.5">
        <span class="w-8 h-8 rounded-lg bg-[#FACC15] text-zinc-900 font-black text-base flex items-center justify-center">
          P
        </span>
        <span class="font-extrabold text-[#FACC15] text-lg sm:text-xl tracking-tight">
          pranatamotorent
        </span>
      </a>

      <nav class="hidden md:flex items-center gap-8 text-xs sm:text-sm font-semibold text-white/90">
        <a href="{{ route('motor.welcome') }}" class="text-[#FACC15] transition">Home</a>
        <a href="#armada" class="hover:text-[#FACC15] transition">Armada Motor</a>
        <a href="#keunggulan" class="hover:text-[#FACC15] transition">Tentang Kami</a>
        <a href="{{ route('motor.index') }}" class="hover:text-[#FACC15] transition">Cek Tarif</a>
      </nav>

      <a href="{{ route('motor.index') }}" class="px-6 py-2 rounded-full bg-[#FACC15] hover:bg-yellow-300 text-zinc-900 font-bold text-xs sm:text-sm transition shadow-sm">
        Order
      </a>
    </div>
  </header>

  <main class="flex-1 w-full">
    <!-- Hero Section (Sesuai Referensi: Judul Tengah + Foto Kiri + Konten Kanan + Tombol Hijau) -->
    <section class="max-w-6xl mx-auto px-6 sm:px-10 pt-14 pb-20">
      <h1 class="text-center text-2xl sm:text-4xl lg:text-[38px] font-extrabold uppercase tracking-wide text-zinc-900 leading-snug max-w-3xl mx-auto mb-14">
        SEWA MOTOR TERPERCAYA |<br />
        PRANATA MOTORENT
      </h1>

      <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-14 items-center">
        <!-- Kolom Kiri: Foto Vertikal -->
        <div class="md:col-span-5 flex justify-center">
          <div class="w-full max-w-[360px] aspect-[3/4] rounded-md overflow-hidden bg-zinc-100 shadow-sm border border-zinc-200">
            <img
              src="{{ asset('motors/adv.jpg') }}"
              alt="Pranata MotoRent"
              class="w-full h-full object-cover"
            />
          </div>
        </div>

        <!-- Kolom Kanan: Subjudul, 2 Paragraf Deskripsi & Tombol Hijau -->
        <div class="md:col-span-7 space-y-5">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 leading-tight">
            Solusi Transportasi Praktis &amp; Gesit
          </h2>

          <p class="text-zinc-600 text-sm sm:text-[15px] leading-relaxed">
            Pranata MotoRent hadir sebagai solusi transportasi yang praktis dan terpercaya untuk kebutuhan mobilitas harian, kerja, maupun aktivitas personal Anda dengan proses pemesanan yang mudah dan cepat.
          </p>

          <p class="text-zinc-600 text-sm sm:text-[15px] leading-relaxed">
            Dengan sistem booking online, kelengkapan helm SNI &amp; jas hujan, serta armada motor matic terawat, kami menjadi pilihan tepat bagi siapa saja yang membutuhkan motor sewaan tanpa proses yang rumit.
          </p>

          <div class="pt-3">
            <a
              href="{{ route('motor.index') }}"
              class="inline-block px-7 py-3 rounded-md bg-[#65C15C] hover:bg-[#57b04e] text-white font-bold text-xs sm:text-sm tracking-wide shadow-sm transition"
            >
              Order Langsung Disini
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Katalog Armada Motor -->
    <section id="armada" class="bg-zinc-50 border-t border-zinc-200 py-16">
      <div class="max-w-6xl mx-auto px-6 sm:px-10 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
          <span class="inline-block px-3 py-1 rounded-full bg-[#FACC15]/30 text-zinc-900 text-xs font-bold uppercase tracking-wider">
            Daftar Armada
          </span>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-900">
            Pilihan Unit Motor Siap Pakai
          </h2>
          <p class="text-xs sm:text-sm text-zinc-600">
            Pilih tipe motor sesuai kebutuhan perjalanan Anda. Semua unit sudah termasuk gratis helm SNI.
          </p>
        </div>

        @forelse ($motorsByCategory as $category => $categoryMotors)
          <div class="space-y-4">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-2.5">
              <h3 class="text-lg font-extrabold text-zinc-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#FACC15]"></span>
                {{ $category }}
              </h3>
              <span class="text-xs font-semibold text-zinc-500">
                {{ $categoryMotors->count() }} unit tersedia
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
              @foreach ($categoryMotors as $motor)
                <article class="rounded-xl bg-white border border-zinc-200 overflow-hidden flex flex-col hover:border-[#FACC15] hover:shadow-md transition">
                  <div class="relative h-48 bg-zinc-100 overflow-hidden">
                    <img
                      src="{{ asset($motor->image_path) }}"
                      alt="{{ $motor->name }}"
                      class="w-full h-full object-cover"
                    />
                    <span class="absolute top-3 left-3 text-[11px] font-bold px-2.5 py-1 rounded bg-[#111111] text-[#FACC15]">
                      {{ $motor->transmission }} • {{ $motor->cc }}
                    </span>
                  </div>

                  <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                      <div class="flex items-center justify-between gap-2 text-xs mb-1">
                        <span class="font-semibold text-zinc-500">{{ $motor->category }}</span>
                        <span class="font-mono font-bold text-zinc-800 bg-zinc-100 px-2 py-0.5 rounded">
                          {{ $motor->plate_number }}
                        </span>
                      </div>
                      <h4 class="text-base font-extrabold text-zinc-900">{{ $motor->name }}</h4>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 flex items-center justify-between">
                      <div>
                        <p class="text-[11px] text-zinc-500">Harga Sewa / Hari</p>
                        <p class="text-base font-extrabold text-zinc-900">
                          Rp {{ number_format($motor->price_per_day, 0, ',', '.') }}
                        </p>
                      </div>
                      <a
                        href="{{ route('motor.index', ['motor_id' => $motor->id]) }}"
                        class="text-xs font-bold px-4 py-2 rounded-md bg-[#65C15C] hover:bg-[#57b04e] text-white transition"
                      >
                        Order Unit
                      </a>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        @empty
          <p class="text-center text-sm text-zinc-600">Belum ada data motor di database.</p>
        @endforelse
      </div>
    </section>
  </main>

  <!-- Floating Brand Badge Kanan Bawah (Seperti di Referensi) -->
  <a
    href="{{ route('motor.index') }}"
    title="Order Sekarang"
    class="fixed bottom-5 right-5 z-40 w-12 h-12 rounded-xl bg-white border border-zinc-200 shadow-lg flex items-center justify-center hover:scale-105 transition"
  >
    <span class="font-black text-xl text-[#FACC15]">P</span>
  </a>

  <!-- Footer Hitam -->
  <footer class="bg-[#111111] text-zinc-400 py-6 text-center text-xs">
    <span class="text-[#FACC15] font-bold">Pranata MotoRent</span> • Sewa Motor Praktis &amp; Terpercaya
  </footer>
</body>
</html>