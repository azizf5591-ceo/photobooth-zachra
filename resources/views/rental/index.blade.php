<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking Sewa — {{ $setting->rental_name ?? 'Pranata Rent Car' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-50 text-zinc-900 min-h-screen flex flex-col antialiased">
  <!-- Navbar Sinkron dengan Welcome -->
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
        <a href="{{ route('rental.welcome') }}#armada" class="hidden sm:inline hover:text-red-600 transition">Armada Kami</a>
        <span class="px-4 py-2 rounded-lg bg-red-600 text-white">Booking</span>
      </nav>
    </div>
  </header>

  <main class="flex-1 max-w-7xl mx-auto px-6 sm:px-10 py-8 w-full">
    @if (session('error'))
      <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-700">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1 font-medium">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- 1. Pilih Unit Mobil -->
      <section class="lg:col-span-6 space-y-4">
        <div>
          <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Langkah 1</span>
          <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-zinc-900">Pilih Unit Mobil</h1>
          <p class="text-xs sm:text-sm text-zinc-600 mt-1">Saring berdasarkan kelas atau klik unit yang tersedia untuk mengisi form di samping.</p>
        </div>

        <!-- Filter Kategori -->
        <div class="flex flex-wrap gap-2">
          <button
            type="button"
            data-filter="all"
            onclick="filterCars('all')"
            class="filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer bg-red-600 text-white border-red-600 shadow-2xs"
          >
            Semua ({{ $cars->count() }})
          </button>

          @foreach (($categories ?? $cars->pluck('category')->unique()->values()) as $cat)
            <button
              type="button"
              data-filter="{{ $cat }}"
              onclick="filterCars('{{ $cat }}')"
              class="filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer bg-white text-zinc-700 border-zinc-300 hover:border-red-600 hover:text-red-600"
            >
              {{ $cat }}
            </button>
          @endforeach
        </div>

        <div id="carsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          @foreach ($cars as $car)
            @php $available = $car->status === 'available'; @endphp
            <div
              data-car-id="{{ $car->id }}"
              data-car-available="{{ $available ? '1' : '0' }}"
              data-category="{{ $car->category }}"
              data-car-name="{{ $car->name }}"
              data-car-plate="{{ $car->plate_number }}"
              data-car-transmission="{{ $car->transmission }}"
              data-car-price="{{ $car->price_per_day }}"
              data-car-image="{{ $car->image_path ? asset(ltrim($car->image_path, '/')) : '' }}"
              onclick="selectCar(this)"
              class="car-card rounded-2xl border overflow-hidden transition {{ $available ? 'bg-white border-zinc-200 hover:border-red-500 hover:shadow-md cursor-pointer' : 'bg-zinc-100 border-zinc-200 opacity-60 cursor-not-allowed' }}"
            >
              <div class="relative h-36 bg-zinc-100 overflow-hidden">
                <img
                  src="{{ $car->image_path ? asset(ltrim($car->image_path, '/')) : '' }}"
                  alt="{{ $car->name }}"
                  onerror="this.style.display='none'"
                  class="w-full h-full object-cover"
                />
                <span class="absolute top-2.5 left-2.5 text-[10px] font-bold px-2 py-0.5 rounded bg-zinc-900 text-white">
                  {{ $car->transmission }}
                </span>
              </div>

              <div class="p-4 space-y-2">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs font-bold text-red-600">{{ $car->category }}</span>
                  <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $available ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-zinc-200 text-zinc-600' }}">
                    {{ $available ? 'Tersedia' : ucfirst($car->status) }}
                  </span>
                </div>

                <h2 class="font-extrabold text-zinc-900 text-base leading-snug">{{ $car->name }}</h2>
                <p class="text-xs font-mono font-semibold text-zinc-600">{{ $car->plate_number }}</p>

                <div class="pt-2.5 border-t border-zinc-100 flex items-center justify-between">
                  <span class="text-xs text-zinc-500">Tarif / hari</span>
                  <span class="font-black text-sm text-zinc-900">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <p id="emptyFilterMsg" class="hidden text-xs font-medium text-zinc-600 py-6 text-center rounded-2xl border border-zinc-200 bg-white">
          Tidak ada unit pada kategori ini.
        </p>
      </section>

      <!-- 2. Form Lengkap Sewa, Jaminan, Serah Terima & Pembayaran -->
      <section class="lg:col-span-6 bg-white border border-zinc-200 rounded-3xl p-6 sm:p-7 shadow-xs space-y-5">
        <div>
          <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Langkah 2</span>
          <h2 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-zinc-900">Detail Sewa &amp; Serah Terima</h2>
        </div>

        <!-- Info Mobil & Harga yang Dipilih -->
        <div id="selectedCarCard" class="hidden rounded-2xl bg-zinc-50 border border-zinc-200 p-4 flex items-center gap-4">
          <div class="w-24 h-16 rounded-xl bg-zinc-200 overflow-hidden shrink-0">
            <img id="previewCarImg" src="" alt="" onerror="this.style.display='none'" class="w-full h-full object-cover" />
          </div>
          <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between gap-2">
              <span id="previewCarMeta" class="text-[11px] font-bold text-red-600 uppercase tracking-wide"></span>
              <span id="previewCarPlate" class="text-[11px] font-mono font-bold text-zinc-700 bg-white border border-zinc-200 px-2 py-0.5 rounded"></span>
            </div>
            <p id="previewCarName" class="font-extrabold text-zinc-900 text-sm sm:text-base truncate mt-0.5"></p>
            <p class="text-xs text-zinc-600 mt-0.5">
              Harga sewa: <span id="previewCarPrice" class="font-black text-zinc-900">Rp 0</span><span class="text-zinc-500">/hari</span>
            </p>
          </div>
        </div>

        <form action="{{ route('rental.store') }}" method="POST" class="space-y-5">
          @csrf

          <!-- Unit & Jangka Waktu -->
          <div class="space-y-3">
            <p class="text-xs font-extrabold uppercase tracking-wider text-zinc-500">Unit &amp; Jangka Waktu Sewa</p>
            <div>
              <label class="block text-xs font-bold text-zinc-700 mb-1">Unit Mobil</label>
              <select id="car_id" name="car_id" onchange="recalculate()" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required>
                <option value="">-- Pilih Mobil --</option>
                @foreach ($cars as $car)
                  <option
                    value="{{ $car->id }}"
                    data-price="{{ $car->price_per_day }}"
                    {{ old('car_id') == $car->id ? 'selected' : '' }}
                    {{ $car->status !== 'available' ? 'disabled' : '' }}
                  >
                    {{ $car->name }} ({{ $car->plate_number }}) — Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari
                  </option>
                @endforeach
              </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" onchange="recalculate()" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required />
              </div>
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Tanggal Selesai</label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date', now()->toDateString()) }}" onchange="recalculate()" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required />
              </div>
            </div>
          </div>

          <!-- Identitas Penyewa -->
          <div class="space-y-3 pt-4 border-t border-zinc-200">
            <p class="text-xs font-extrabold uppercase tracking-wider text-zinc-500">Identitas Penyewa</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Lengkap</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Contoh: Ahmad Fauzi" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required />
              </div>
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="0812xxxxxxxx" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required />
              </div>
            </div>
          </div>

          <!-- Jaminan / Deposit -->
          <div class="space-y-3 pt-4 border-t border-zinc-200">
            <p class="text-xs font-extrabold uppercase tracking-wider text-zinc-500">Jaminan / Deposit</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Jenis Jaminan</label>
                <select id="guarantee_type" name="guarantee_type" onchange="toggleDepositInput()" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required>
                  <option value="ktp" {{ old('guarantee_type') === 'ktp' ? 'selected' : '' }}>KTP Asli</option>
                  <option value="sim" {{ old('guarantee_type') === 'sim' ? 'selected' : '' }}>SIM A Asli</option>
                  <option value="deposit_cash" {{ old('guarantee_type') === 'deposit_cash' ? 'selected' : '' }}>Deposit Tunai</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">No. Identitas / Keterangan</label>
                <input type="text" name="guarantee_detail" value="{{ old('guarantee_detail') }}" placeholder="Misal: 3275xxxxxxxxxxxx / Titip KTP" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" />
              </div>
            </div>

            <div id="depositBox" class="hidden">
              <label class="block text-xs font-bold text-zinc-700 mb-1">Nominal Deposit Tunai (Rp)</label>
              <input type="number" min="0" step="10000" name="deposit_amount" value="{{ old('deposit_amount', 0) }}" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" />
            </div>
          </div>

          <!-- Serah Terima -->
          <div class="space-y-3 pt-4 border-t border-zinc-200">
            <p class="text-xs font-extrabold uppercase tracking-wider text-zinc-500">Serah Terima Unit</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Skema Serah Terima</label>
                <select name="handover_method" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required>
                  <option value="pickup" {{ old('handover_method') === 'pickup' ? 'selected' : '' }}>Ambil di Garasi / Kantor</option>
                  <option value="delivery" {{ old('handover_method') === 'delivery' ? 'selected' : '' }}>Antar ke Lokasi</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1">Lokasi Serah Terima</label>
                <input type="text" name="handover_location" value="{{ old('handover_location') }}" placeholder="Garasi / Stasiun / Hotel" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-zinc-700 mb-1">Catatan Kondisi Awal &amp; Kelengkapan</label>
              <textarea name="handover_notes" rows="2" placeholder="BBM penuh, bodi mulus, STNK & ban serep lengkap..." class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none">{{ old('handover_notes') }}</textarea>
            </div>
          </div>

          <!-- Metode Pembayaran & Ringkasan -->
          <div class="space-y-3 pt-4 border-t border-zinc-200">
            <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-500">Metode Pembayaran</label>
            <select name="payment_method" class="w-full rounded-xl bg-zinc-50 border border-zinc-300 px-3.5 py-2.5 text-sm font-medium text-zinc-900 focus:border-red-600 focus:bg-white focus:outline-none" required>
              <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS Instant</option>
              <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
              <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai / Cash</option>
            </select>

            <div class="rounded-2xl bg-zinc-900 text-white p-4 space-y-2 text-sm">
              <div class="flex justify-between text-zinc-300">
                <span>Tarif per Hari</span>
                <span id="calcRate" class="font-bold text-white">Rp 0</span>
              </div>
              <div class="flex justify-between text-zinc-300">
                <span>Jangka Waktu Sewa</span>
                <span id="calcDays" class="font-bold text-white">1 Hari</span>
              </div>
              <div class="flex justify-between pt-2.5 border-t border-zinc-700">
                <span class="font-bold text-white">Total Biaya Sewa</span>
                <span id="calcTotal" class="text-lg font-black text-red-400">Rp 0</span>
              </div>
            </div>
          </div>

          <button type="submit" class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-red-600 to-rose-700 hover:brightness-110 text-white font-extrabold text-sm uppercase tracking-wider shadow-md transition cursor-pointer">
            Konfirmasi Pembayaran &amp; Terbitkan Dokumen →
          </button>
        </form>
      </section>
    </div>
  </main>

  <footer class="border-t border-zinc-200 bg-white py-5 text-center text-xs font-medium text-zinc-600">
    {{ $setting->rental_name ?? 'Pranata Rent Car' }} • Laravel + MySQL
  </footer>

  <script>
    function rupiah(val) {
      return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function filterCars(category) {
      document.querySelectorAll('.filter-btn').forEach(btn => {
        const active = btn.dataset.filter === category;
        btn.className = 'filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer ' +
          (active
            ? 'bg-red-600 text-white border-red-600 shadow-2xs'
            : 'bg-white text-zinc-700 border-zinc-300 hover:border-red-600 hover:text-red-600');
      });

      let visibleCount = 0;
      document.querySelectorAll('.car-card').forEach(card => {
        const match = category === 'all' || card.dataset.category === category;
        card.classList.toggle('hidden', !match);
        if (match) visibleCount++;
      });

      const emptyMsg = document.getElementById('emptyFilterMsg');
      if (emptyMsg) {
        emptyMsg.classList.toggle('hidden', visibleCount > 0);
      }
    }

    function renderSelectedCarPreview(carId) {
      const box = document.getElementById('selectedCarCard');
      if (!box) return;

      if (!carId) {
        box.classList.add('hidden');
        return;
      }

      const card = document.querySelector(`.car-card[data-car-id="${carId}"]`);
      if (!card) {
        box.classList.add('hidden');
        return;
      }

      const img = document.getElementById('previewCarImg');
      if (card.dataset.carImage) {
        img.style.display = '';
        img.src = card.dataset.carImage;
        img.alt = card.dataset.carName || '';
      } else {
        img.style.display = 'none';
      }

      document.getElementById('previewCarMeta').textContent =
        `${card.dataset.category || ''} • ${card.dataset.carTransmission || ''}`;
      document.getElementById('previewCarPlate').textContent = card.dataset.carPlate || '-';
      document.getElementById('previewCarName').textContent = card.dataset.carName || '-';
      document.getElementById('previewCarPrice').textContent = rupiah(card.dataset.carPrice || 0);

      box.classList.remove('hidden');
    }

    function selectCar(card) {
      if (card.dataset.carAvailable !== '1') return;
      const carId = card.dataset.carId;
      document.getElementById('car_id').value = carId;
      document.querySelectorAll('.car-card').forEach(el => {
        el.classList.remove('ring-2', 'ring-red-600', 'border-red-600');
      });
      card.classList.add('ring-2', 'ring-red-600', 'border-red-600');
      renderSelectedCarPreview(carId);
      recalculate();
    }

    function recalculate() {
      const sel = document.getElementById('car_id');
      const carId = sel.value;
      const opt = sel.options[sel.selectedIndex];
      const rate = opt ? Number(opt.dataset.price || 0) : 0;

      document.querySelectorAll('.car-card').forEach(el => {
        const isSelected = carId && el.dataset.carId === String(carId);
        el.classList.toggle('ring-2', Boolean(isSelected));
        el.classList.toggle('ring-red-600', Boolean(isSelected));
        el.classList.toggle('border-red-600', Boolean(isSelected));
      });

      renderSelectedCarPreview(carId);

      const sVal = document.getElementById('start_date').value;
      const eVal = document.getElementById('end_date').value;
      let days = 1;

      if (sVal && eVal) {
        const sDate = new Date(sVal + 'T00:00:00');
        const eDate = new Date(eVal + 'T00:00:00');
        const diff = eDate - sDate;
        if (!isNaN(diff) && diff >= 0) {
          days = Math.floor(diff / (1000 * 60 * 60 * 24)) + 1;
        }
      }

      document.getElementById('calcRate').textContent = rupiah(rate);
      document.getElementById('calcDays').textContent = days + ' Hari';
      document.getElementById('calcTotal').textContent = rupiah(rate * days);
    }

    function toggleDepositInput() {
      const type = document.getElementById('guarantee_type').value;
      document.getElementById('depositBox').classList.toggle('hidden', type !== 'deposit_cash');
    }

    document.addEventListener('DOMContentLoaded', () => {
      recalculate();
      toggleDepositInput();
    });
  </script>
</body>
</html>