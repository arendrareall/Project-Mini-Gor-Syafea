@extends('layouts.app')

@section('title', 'Formulir Pemesanan & Pembayaran - Mini GOR Syafea')

@section('content')
<div class="max-w-2xl mx-auto py-4">
    
    <!-- Form Card Container -->
    <div class="white-card rounded-3xl p-6 sm:p-8 relative overflow-hidden glow-effect-tosca">
        
        <!-- Header Decor Line Gradasi Tosca - Cyan - Navy -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-tosca-400 via-cyan-500 to-blue-700"></div>

        <!-- Tombol Kembali / Back -->
        <div class="mb-4">
            <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-all">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Jadwal Lapangan
            </a>
        </div>

        <!-- Header Title -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-tr from-tosca-50 to-cyan-100 text-tosca-600 border border-tosca-200 mb-2.5 shadow-sm">
                <i class="fa-solid fa-file-invoice-dollar text-xl"></i>
            </div>
            <h1 class="text-2xl font-black text-navy-950 tracking-tight">FORMULIR PEMESANAN & PEMBAYARAN</h1>
            <p class="text-xs font-medium text-slate-500 mt-1">Lengkapi data diri penyewa dan konfirmasi metode pembayaran sewa lapangan</p>
        </div>

        <!-- Form Elements -->
        <form id="orderForm" action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" onsubmit="handleSubmitBooking(event)" class="space-y-4">
            @csrf

            <!-- Hidden Field untuk Data Booking (Tervalidasi Backend) -->
            <input type="hidden" name="booking_date" id="inputBookingDate" value="{{ $bookingDateYmd }}">
            <input type="hidden" name="booking_time" id="inputBookingTime" value="{{ $bookingTime }}">
            <input type="hidden" name="booking_price" id="inputBookingPrice" value="{{ $bookingPriceFormatted }}">
            <input type="hidden" name="user_type" id="inputUserType" value="{{ $userType }}">

            <!-- Input: Nama Lengkap Penyewa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Lengkap Penyewa <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-user text-sm"></i>
                    </div>
                    <input type="text" name="full_name" id="fullName" required placeholder="Masukkan nama lengkap penyewa" 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20 transition-all" value="{{ old('full_name', $memberName) }}">
                </div>
                @error('full_name')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Input: No Telepon Penyewa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    No. Telepon / WhatsApp <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </div>
                    <input type="tel" name="phone_number" id="phone" required placeholder="Contoh: 081234567890" 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20 transition-all" value="{{ old('phone_number') }}">
                </div>
                @error('phone_number')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Input: Alamat Penyewa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Alamat Lengkap Penyewa <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 pt-3 pointer-events-none text-slate-400">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                    </div>
                    <textarea name="address" id="address" rows="2" required placeholder="Masukkan alamat lengkap penyewa" 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20 transition-all">{{ old('address') }}</textarea>
                </div>
                @error('address')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Total Tagihan Box Gradasi Tosca - Cyan -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-tosca-50/80 via-cyan-50/80 to-blue-50/80 border border-tosca-200 flex items-center justify-between my-2 shadow-xs">
                <div>
                    <span class="text-[11px] font-bold text-tosca-700 block mb-0.5 uppercase tracking-wide">Total Tagihan Penyewaan</span>
                    <span id="displayPrice" class="text-2xl font-black bg-gradient-to-r from-tosca-600 to-blue-700 bg-clip-text text-transparent">{{ $bookingPriceFormatted }}</span>
                    <span class="text-[11px] font-semibold text-slate-500 block mt-0.5">{{ $userType }}</span>
                </div>
                <div class="text-right">
                    <span id="displayDate" class="inline-block px-3 py-1 rounded-lg bg-white text-navy-950 border border-tosca-200 text-xs font-bold shadow-sm">
                        {{ $bookingDateFormatted }}
                    </span>
                    <small id="displayTime" class="text-slate-500 block mt-1 font-mono text-[11px]">{{ $bookingTime }}</small>
                </div>
            </div>

            <!-- Select: Metode Bayar -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Pilihan Metode Pembayaran <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-credit-card text-sm"></i>
                    </div>
                    <select name="payment_method" id="paymentMethodSelect" onchange="handlePaymentChange(this.value)" 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20 cursor-pointer font-medium">
                        <option value="bca">Transfer Bank - BCA (123-456-7890)</option>
                        <option value="mandiri">Transfer Bank - Mandiri (987-654-3210)</option>
                        <option value="qris" selected>QRIS (Semua E-Wallet & Mobile Banking)</option>
                        <option value="gopay">E-Wallet (GoPay / DANA / OVO)</option>
                    </select>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- DETAIL PEMBAYARAN INTERAKTIF -->
            <!-- ========================================== -->
            <div id="paymentDetailContainer">
                
                <!-- 1. KOTAK QRIS RESMI GEDUNG OLAHRAGA SYAFEA -->
                <div id="qrisBox" class="p-5 bg-white border-2 border-tosca-200 rounded-3xl text-center shadow-sm my-3 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-gradient-to-r from-tosca-600 to-cyan-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-xs">
                            <i class="fa-solid fa-qrcode"></i> QRIS STANDAR NASIONAL
                        </span>
                        <span class="text-[10px] text-slate-500 font-mono font-semibold">NMID: ID1026601022696</span>
                    </div>
                    
                    <div>
                        <h4 class="font-black text-navy-950 text-base">GEDUNG OLAHRAGA SYAFEA</h4>
                        <p class="text-[11px] text-slate-500">Satu QRIS untuk Semua • Scan via m-Banking &amp; E-Wallet</p>
                    </div>

                    <!-- Gambar QRIS Resmi Mini GOR Syafea -->
                    <div class="inline-block p-2.5 bg-white border-2 border-slate-200 rounded-2xl shadow-sm">
                        <img src="{{ asset('images/qris-syafea.jpg') }}" alt="QRIS Resmi Gedung Olahraga Syafea" class="w-64 sm:w-72 max-w-full h-auto rounded-xl mx-auto block">
                    </div>

                    <div>
                        <a href="{{ asset('images/qris-syafea.jpg') }}" download="QRIS-Mini-GOR-Syafea.jpg" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold text-tosca-700 bg-tosca-50 hover:bg-tosca-100 border border-tosca-200 transition-all">
                            <i class="fa-solid fa-download"></i> Unduh Gambar QRIS
                        </a>
                    </div>

                    <div class="bg-gradient-to-r from-tosca-50 to-cyan-50 p-2.5 rounded-xl border border-tosca-200">
                        <span class="text-[11px] text-slate-500 block">Nominal Tagihan:</span>
                        <span id="qrisPriceDisplay" class="text-lg font-black text-tosca-700">Rp 50.000</span>
                    </div>

                    <div class="bg-cyan-50/70 border border-cyan-200 rounded-xl p-3 text-left">
                        <div class="flex gap-2">
                            <i class="fa-solid fa-circle-info text-cyan-600 text-sm mt-0.5"></i>
                            <div class="text-xs text-slate-700 space-y-0.5">
                                <strong class="text-navy-950">Petunjuk Pembayaran QRIS:</strong>
                                <p class="text-[11px] text-slate-600">Scan QR Code di atas dengan aplikasi m-Banking atau E-Wallet, simpan bukti transfer, lalu unggah pada kolom di bawah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. KOTAK INFORMASI TRANSFER BANK -->
                <div id="bankBox" class="p-4 bg-slate-50 border border-tosca-200 rounded-2xl shadow-sm my-3 hidden space-y-2">
                    <div class="flex items-center justify-between">
                        <span id="bankNameDisplay" class="px-2.5 py-1 rounded-lg bg-gradient-to-r from-tosca-600 to-blue-600 text-white text-[10px] font-bold uppercase tracking-wider">TRANSFER BCA</span>
                        <button type="button" class="px-2.5 py-1 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 rounded-lg shadow-sm" onclick="copyRekening()">
                            <i class="fa-regular fa-copy mr-1"></i> <span id="btnCopyText">Salin Rekening</span>
                        </button>
                    </div>
                    <span class="text-xs text-slate-500 block">Nomor Rekening Tujuan:</span>
                    <h3 id="bankNumberDisplay" class="font-mono text-xl font-black text-navy-950">123-456-7890</h3>
                    <p class="text-xs text-slate-600">Atas Nama: <strong class="text-navy-950">Mini GOR Syafea</strong></p>
                </div>

                <!-- 3. KOTAK INFORMASI E-WALLET -->
                <div id="ewalletBox" class="p-4 bg-slate-50 border border-tosca-200 rounded-2xl shadow-sm my-3 hidden space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg bg-gradient-to-r from-tosca-600 to-cyan-600 text-white text-[10px] font-bold uppercase tracking-wider">E-WALLET (GOPAY / DANA / OVO)</span>
                        <button type="button" class="px-2.5 py-1 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 rounded-lg shadow-sm" onclick="copyEwallet()">
                            <i class="fa-regular fa-copy mr-1"></i> <span>Salin No. HP</span>
                        </button>
                    </div>
                    <span class="text-xs text-slate-500 block">Nomor Akun / Handphone:</span>
                    <h3 id="ewalletNumberDisplay" class="font-mono text-xl font-black text-navy-950">0812-3456-7890</h3>
                    <p class="text-xs text-slate-600">Atas Nama: <strong class="text-navy-950">Mini GOR Syafea (Official)</strong></p>
                </div>

            </div>
            <!-- ========================================== -->

            <!-- Upload Bukti Transfer -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Unggah Bukti Pembayaran <span class="text-rose-500">*</span>
                </label>
                <div id="proofUploadBox" class="border-2 border-dashed border-slate-300 hover:border-tosca-500 rounded-2xl bg-slate-50 hover:bg-tosca-50/20 p-5 text-center cursor-pointer transition-all" onclick="document.getElementById('fileInput').click()">
                    <input type="file" name="payment_proof" id="fileInput" class="hidden" accept="image/*" onchange="updateFileName(this)">
                    <div class="w-11 h-11 bg-white border border-slate-200 text-tosca-600 rounded-xl inline-flex items-center justify-center mb-2 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
                    </div>
                    <p id="fileNameText" class="text-xs text-slate-600 mb-1">
                        <span class="text-tosca-600 font-bold">Pilih Berkas...</span> atau seret bukti transfer ke sini
                    </p>
                    <span class="text-[10px] text-slate-400">Format yang didukung: JPG, PNG, WEBP (Maksimal 5MB)</span>
                </div>
                @error('payment_proof')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tombol Konfirmasi Gradasi Tosca - Cyan - Biru -->
            <button type="submit" id="submitBookingBtn" class="w-full py-3.5 bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-tosca-500/25 transition-all flex items-center justify-center gap-2 mt-4">
                <i class="fa-solid fa-circle-check text-base"></i>
                <span>KONFIRMASI &amp; PROSES PEMBAYARAN</span>
            </button>

        </form>
    </div>

</div>

<!-- Modal Success Pemesanan -->
<div id="successModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-sm w-full border border-slate-200 shadow-2xl relative text-center">
        <div class="w-14 h-14 bg-gradient-to-tr from-tosca-50 to-cyan-100 border border-tosca-200 text-tosca-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
            <i class="fa-solid fa-check text-2xl"></i>
        </div>
        <h3 class="text-lg font-bold text-navy-950 mb-1">Pembayaran Berhasil Dikirim!</h3>
        <p class="text-xs text-slate-500 mb-4 leading-relaxed">
            Kode Transaksi: <strong id="successBookingCode" class="text-navy-950">#GOR-XXXX</strong><br>
            Pemesanan Anda telah tersimpan di database dengan status <strong class="text-amber-600 font-bold">Menunggu ACC Admin</strong>.
            <span class="block mt-1.5 text-slate-500">Nota pembayaran resmi hanya diterbitkan &amp; dicetak oleh <strong>Admin Pengelola</strong> setelah pembayaran diverifikasi.</span>
        </p>

        <button type="button" onclick="finishBooking()" class="w-full py-2.5 bg-gradient-to-r from-tosca-600 to-cyan-600 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow-md shadow-tosca-500/20">
            Kembali ke Beranda
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const currentMethod = document.getElementById('paymentMethodSelect').value;
        handlePaymentChange(currentMethod);

        const qrisPrice = document.getElementById('qrisPriceDisplay');
        if (qrisPrice) qrisPrice.innerText = "{{ $bookingPriceFormatted }}";
    });

    function handlePaymentChange(method) {
        const qrisBox = document.getElementById('qrisBox');
        const bankBox = document.getElementById('bankBox');
        const ewalletBox = document.getElementById('ewalletBox');

        const bankNameDisplay = document.getElementById('bankNameDisplay');
        const bankNumberDisplay = document.getElementById('bankNumberDisplay');

        qrisBox.classList.add('hidden');
        bankBox.classList.add('hidden');
        ewalletBox.classList.add('hidden');

        if (method === 'qris') {
            qrisBox.classList.remove('hidden');
        } else if (method === 'bca') {
            bankNameDisplay.innerText = "TRANSFER BANK BCA";
            bankNumberDisplay.innerText = "123-456-7890";
            bankBox.classList.remove('hidden');
        } else if (method === 'mandiri') {
            bankNameDisplay.innerText = "TRANSFER BANK MANDIRI";
            bankNumberDisplay.innerText = "987-654-3210";
            bankBox.classList.remove('hidden');
        } else if (method === 'gopay') {
            ewalletBox.classList.remove('hidden');
        }
    }

    function copyRekening() {
        const text = document.getElementById('bankNumberDisplay').innerText;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).catch(() => {});
        }
        const btnText = document.getElementById('btnCopyText');
        btnText.innerText = "Tersalin!";
        showSyafeaToast("Nomor rekening berhasil disalin: " + text, 'success');
        setTimeout(() => { btnText.innerText = "Salin Rekening"; }, 2000);
    }

    function copyEwallet() {
        const text = document.getElementById('ewalletNumberDisplay').innerText;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).catch(() => {});
        }
        showSyafeaToast("Nomor E-Wallet berhasil disalin: " + text, 'success');
    }

    function updateFileName(input) {
        const textElement = document.getElementById('fileNameText');
        const box = document.getElementById('proofUploadBox');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            textElement.innerHTML = `<span class="text-tosca-600 font-bold"><i class="fa-solid fa-file-check mr-1"></i> ${file.name}</span>`;
            if (box) {
                box.classList.remove('border-rose-400', 'bg-rose-50/30');
                box.classList.add('border-tosca-400', 'bg-tosca-50/20');
            }
        }
    }

    async function handleSubmitBooking(e) {
        e.preventDefault();

        const fileInput = document.getElementById('fileInput');
        const box = document.getElementById('proofUploadBox');
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            if (box) {
                box.classList.add('border-rose-400', 'bg-rose-50/30');
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            showSyafeaAlert({
                type: 'warning',
                title: 'Bukti Pembayaran Wajib Diunggah',
                message: 'Silakan lampirkan foto/screenshot bukti pembayaran terlebih dahulu sebelum mengirim pesanan.'
            });
            return;
        }

        const btn = document.getElementById('submitBookingBtn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> <span>MEMPROSES PESANAN...</span>`;

        try {
            const form = document.getElementById('orderForm');
            const formData = new FormData(form);

            const resp = await fetch("{{ route('booking.store') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            });

            const data = await resp.json().catch(() => ({}));

            if (!resp.ok) {
                let errMsg = data.message || 'Gagal menyimpan pesanan.';
                if (data.errors) {
                    const firstKey = Object.keys(data.errors)[0];
                    if (firstKey && data.errors[firstKey][0]) {
                        errMsg = data.errors[firstKey][0];
                    }
                }
                showSyafeaAlert({ type: 'error', title: 'Pemesanan Gagal', message: errMsg });
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                return;
            }

            const codeEl = document.getElementById('successBookingCode');
            if (codeEl && data.booking) {
                codeEl.innerText = data.booking.code;
            }

            const successModal = document.getElementById('successModal');
            if (successModal) {
                successModal.classList.remove('hidden');
                successModal.classList.add('flex');
            }
        } catch (err) {
            showSyafeaAlert({ type: 'error', title: 'Gangguan Koneksi', message: 'Terjadi gangguan koneksi ke server. Silakan coba lagi.' });
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }

    function finishBooking() {
        window.location.href = "{{ route('booking.index') }}";
    }
</script>
@endsection
