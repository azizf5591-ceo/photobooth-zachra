<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Sewa Motor — Rahmat Rental Motor</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-zinc-50 text-zinc-900 min-h-screen flex flex-col antialiased">

  <div class="w-full bg-[#FACC15] text-zinc-900 text-center py-1.5 px-4 text-xs font-medium italic">
    Rahmat Rental Motor — Make it Easy &amp; Terpercaya
  </div>

  <header class="sticky top-0 z-30 w-full bg-[#111111] text-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="{{ route('motor.welcome') }}" class="flex items-center gap-2.5">
        <span class="w-8 h-8 rounded-lg bg-[#FACC15] text-zinc-900 font-black text-base flex items-center justify-center">R</span>
        <span class="font-extrabold text-[#FACC15] text-lg">rahmatrentalmotor</span>
      </a>
      <a href="{{ route('motor.welcome') }}" class="text-xs font-semibold text-white/80 hover:text-[#FACC15] transition">
        ← Kembali ke Home
      </a>
    </div>
  </header>

  <main class="max-w-7xl mx-auto w-full px-6 py-10 flex-1">
    @if (session('error'))
      <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <div class="lg:col-span-7 space-y-5">
        <div>
          <h1 class="text-2xl font-extrabold text-zinc-900">Pilih Unit Motor</h1>
          <p class="text-xs text-zinc-600 mt-1">Klik salah satu unit di bawah untuk mengisi formulir order di sebelah kanan.</p>
        </div>

        <div class="flex flex-wrap gap-2" id="categoryFilters">
          <button type="button" data-cat="ALL" class="cat-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#111111] text-[#FACC15]">
            Semua ({{ $motors->count() }})
          </button>
          @foreach ($categories as $cat)
            <button type="button" data-cat="{{ $cat }}" class="cat-btn px-4 py-1.5 rounded-full text-xs font-bold bg-white border border-zinc-300 text-zinc-700 hover:border-zinc-900">
              {{ $cat }}
            </button>
          @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="motorGrid">
          @foreach ($motors as $motor)
            <div
              data-id="{{ $motor->id }}"
              data-name="{{ $motor->name }}"
              data-plate="{{ $motor->plate_number }}"
              data-category="{{ $motor->category }}"
              data-cc="{{ $motor->cc }}"
              data-price="{{ $motor->price_per_day }}"
              data-image="{{ asset($motor->image_path) }}"
              class="motor-card cursor-pointer rounded-xl bg-white border-2 border-zinc-200 overflow-hidden hover:border-[#FACC15] transition"
            >
              <div class="h-36 bg-zinc-100 overflow-hidden">
                <img src="{{ asset($motor->image_path) }}" alt="{{ $motor->name }}" class="w-full h-full object-cover" />
              </div>
              <div class="p-4 space-y-2.5">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-bold text-zinc-600">{{ $motor->category }} • {{ $motor->cc }}</span>
                  <span class="font-mono bg-zinc-100 px-2 py-0.5 rounded font-semibold">{{ $motor->plate_number }}</span>
                </div>
                <h3 class="font-extrabold text-base text-zinc-900">{{ $motor->name }}</h3>
                <div class="pt-2 border-t border-zinc-100 flex items-center justify-between">
                  <span class="font-extrabold text-sm text-zinc-900">Rp {{ number_format($motor->price_per_day, 0, ',', '.') }}/hari</span>
                  <span class="text-[11px] font-bold px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-700">Tersedia</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="lg:col-span-5 bg-white rounded-xl border border-zinc-200 p-6 shadow-sm sticky top-24">
        <h2 class="text-lg font-extrabold text-zinc-900 border-b border-zinc-100 pb-3 mb-4">
          Formulir Order Motor
        </h2>

        <form action="{{ route('motor.store') }}" method="POST" class="space-y-4">
          @csrf
          <input type="hidden" name="motor_id" id="motor_id" value="{{ old('motor_id', $selectedMotorId) }}" required />

          <div id="selectedPreview" class="p-3.5 rounded-lg bg-zinc-100 border border-zinc-200 text-xs flex items-center gap-3">
            <img id="previewImg" src="" alt="" class="hidden w-16 h-12 rounded object-cover border border-zinc-300" />
            <div>
              <p class="font-semibold text-zinc-500">Unit Terpilih:</p>
              <p id="previewTitle" class="font-extrabold text-sm text-zinc-900 mt-0.5">Belum ada motor dipilih</p>
              <p id="previewSub" class="text-zinc-600 mt-0.5">Klik kartu motor di samping kiri</p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold mb-1">Tanggal Mulai</label>
              <input type="date" name="start_date" id="start_date" value="{{ old('start_date', now()->toDateString()) }}" required class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
            </div>
            <div>
              <label class="block text-xs font-bold mb-1">Tanggal Selesai</label>
              <input type="date" name="end_date" id="end_date" value="{{ old('end_date', now()->toDateString()) }}" required class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold mb-1">Nama Penyewa</label>
              <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Nama lengkap" required class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
            </div>
            <div>
              <label class="block text-xs font-bold mb-1">No. WhatsApp</label>
              <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" required class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 items-center">
            <div>
              <label class="block text-xs font-bold mb-1">Jumlah Helm SNI</label>
              <select name="helm_qty" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs">
                <option value="1">1 Helm (Gratis)</option>
                <option value="2">2 Helm (Gratis)</option>
                <option value="0">Tanpa Helm</option>
              </select>
            </div>
            <div class="pt-4">
              <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer">
                <input type="checkbox" name="include_raincoat" value="1" checked class="rounded text-[#65C15C]" />
                <span>Sertakan Jas Hujan</span>
              </label>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold mb-1">Jaminan Sewa</label>
              <select name="guarantee_type" id="guarantee_type" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs">
                <option value="KTP Asli">KTP Asli</option>
                <option value="SIM C Asli">SIM C Asli</option>
                <option value="Deposit Tunai">Deposit Tunai</option>
              </select>
            </div>
            <div id="depositWrap" class="hidden">
              <label class="block text-xs font-bold mb-1">Nominal Deposit (Rp)</label>
              <input type="number" name="deposit_amount" id="deposit_amount" value="200000" min="0" step="50000" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold mb-1">Serah Terima</label>
              <select name="handover_type" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs">
                <option value="Ambil di Garasi">Ambil di Garasi</option>
                <option value="Antar ke Lokasi">Antar ke Lokasi</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold mb-1">Metode Pembayaran</label>
              <select name="payment_method" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs">
                <option value="QRIS">QRIS</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="Tunai">Tunai</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold mb-1">Lokasi / Catatan Tambahan</label>
            <input type="text" name="handover_location" value="{{ old('handover_location') }}" placeholder="Alamat antar atau catatan kondisi unit" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs" />
          </div>

          <div class="p-4 rounded-xl bg-[#111111] text-white flex items-center justify-between">
            <div>
              <p class="text-[11px] text-zinc-400">Total Biaya (<span id="totalDaysText">1</span> hari)</p>
              <p id="totalPriceText" class="text-lg font-extrabold text-[#FACC15]">Rp 0</p>
            </div>
            <span class="text-[11px] px-2.5 py-1 rounded bg-[#FACC15] text-zinc-900 font-bold">Instan</span>
          </div>

          <button type="submit" class="w-full py-3 rounded-lg bg-[#65C15C] hover:bg-[#57b04e] text-white font-bold text-xs sm:text-sm tracking-wide transition shadow-sm">
            Konfirmasi Order &amp; Cetak Struk
          </button>
        </form>
      </div>
    </div>
  </main>

  <script>
    const cards = document.querySelectorAll('.motor-card');
    const motorIdInput = document.getElementById('motor_id');
    const previewImg = document.getElementById('previewImg');
    const previewTitle = document.getElementById('previewTitle');
    const previewSub = document.getElementById('previewSub');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const guaranteeSelect = document.getElementById('guarantee_type');
    const depositWrap = document.getElementById('depositWrap');
    const depositInput = document.getElementById('deposit_amount');
    const totalDaysText = document.getElementById('totalDaysText');
    const totalPriceText = document.getElementById('totalPriceText');

    let currentPrice = 0;

    function formatRupiah(num) {
      return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function recalculate() {
      const s = new Date(startInput.value);
      const e = new Date(endInput.value);
      let days = 1;
      if (!isNaN(s) && !isNaN(e) && e >= s) {
        days = Math.floor((e - s) / (1000 * 60 * 60 * 24)) + 1;
      }
      const deposit = guaranteeSelect.value === 'Deposit Tunai' ? Number(depositInput.value || 0) : 0;
      const total = (currentPrice * days) + deposit;
      totalDaysText.textContent = days;
      totalPriceText.textContent = formatRupiah(total);
    }

    function selectCard(card) {
      cards.forEach(c => c.classList.remove('border-[#FACC15]', 'bg-yellow-50/40'));
      card.classList.add('border-[#FACC15]', 'bg-yellow-50/40');
      motorIdInput.value = card.dataset.id;
      currentPrice = Number(card.dataset.price);
      previewImg.src = card.dataset.image;
      previewImg.classList.remove('hidden');
      previewTitle.textContent = `${card.dataset.name} (${card.dataset.plate})`;
      previewSub.textContent = `${card.dataset.category} • ${card.dataset.cc} • ${formatRupiah(currentPrice)}/hari`;
      recalculate();
    }

    cards.forEach(card => {
      card.addEventListener('click', () => selectCard(card));
      if (motorIdInput.value && card.dataset.id === motorIdInput.value) {
        selectCard(card);
      }
    });

    document.querySelectorAll('.cat-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.cat-btn').forEach(b => {
          b.classList.remove('bg-[#111111]', 'text-[#FACC15]');
          b.classList.add('bg-white', 'text-zinc-700');
        });
        btn.classList.add('bg-[#111111]', 'text-[#FACC15]');
        btn.classList.remove('bg-white', 'text-zinc-700');

        const cat = btn.dataset.cat;
        cards.forEach(card => {
          card.style.display = (cat === 'ALL' || card.dataset.category === cat) ? 'block' : 'none';
        });
      });
    });

    guaranteeSelect.addEventListener('change', () => {
      depositWrap.classList.toggle('hidden', guaranteeSelect.value !== 'Deposit Tunai');
      recalculate();
    });

    [startInput, endInput, depositInput].forEach(el => el.addEventListener('change', recalculate));
  </script>
</body>
</html>