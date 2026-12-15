<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'id') }}" class="h-full bg-slate-50 text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Pengelola - Sistem Informasi Pencatatan Penyewaan Mini GOR Syafea</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        tosca: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                        },
                        navy: {
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#0a1128',
                        }
                    }
                }
            }
        }
    </script>
    <style> 
        body { font-family: 'Inter', sans-serif; } 
        .dot-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .dot-indicator.online {
            background-color: #14b8a6;
            box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.25);
        }
        .dot-indicator.pending {
            background-color: #f59e0b;
        }
        .dot-indicator.offline {
            background-color: #f43f5e;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between border-t-4 border-tosca-500">

    <!-- MODAL LOGIN ADMIN PENGELOLA (PENGAMAN AREA PRIVATE) -->
    <div id="adminLoginModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-md flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full border border-slate-200 shadow-2xl relative text-center">
            <div class="w-14 h-14 bg-gradient-to-tr from-tosca-50 to-cyan-100 border border-tosca-200 text-tosca-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                <i class="fa-solid fa-user-shield text-2xl"></i>
            </div>
            <h2 class="text-2xl font-black text-navy-950 mb-1">Login Admin Pengelola</h2>
            <p class="text-xs text-slate-500 mb-5">Area verifikasi pembayaran & kelola penyewaan bersifat rahasia. Masukkan kredensial pengelola GOR.</p>
            
            <form onsubmit="handleAdminLogin(event)" class="space-y-4 text-left">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Petugas Admin yang Bertugas</label>
                    <input type="text" id="adminStaffName" required placeholder="Contoh: Ariel Arendra" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                    <span class="text-[10px] text-slate-400 mt-0.5 block">*Nama ini akan terkunci sebagai verifikator resmi dan tercetak di nota.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Admin</label>
                    <input type="text" id="adminUser" required placeholder="Contoh: admin_syafea" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" id="adminPass" required placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                </div>
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-tosca-500/25 transition-all">
                    MASUK PANEL PENGELOLA
                </button>
            </form>
            
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-navy-950 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
                <a href="{{ route('owner.index') }}" class="text-xs font-bold text-tosca-700 hover:underline">Portal Pemilik &rarr;</a>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT ADMIN (WAJIB PASSWORD DEMI KEAMANAN) -->
    <div id="adminLogoutModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full border border-slate-200 shadow-2xl relative text-center space-y-4">
            <div class="w-12 h-12 bg-rose-50 border border-rose-200 text-rose-600 rounded-2xl flex items-center justify-center mx-auto shadow-xs">
                <i class="fa-solid fa-user-shield text-xl"></i>
            </div>
            <div>
                <h3 class="text-base font-black text-navy-950">Konfirmasi Keluar Petugas Admin</h3>
                <p class="text-xs text-slate-500 mt-1">Petugas: <strong id="adminLogoutStaffName" class="text-navy-950"></strong>.<br>Masukkan password admin untuk memverifikasi penutupan sesi dinas.</p>
            </div>
            <form onsubmit="handleConfirmAdminLogout(event)" class="space-y-3 text-left">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password Admin</label>
                    <input type="password" id="inputAdminLogoutPass" required placeholder="admin123" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-400/20">
                    <span class="text-[10px] text-slate-400 mt-0.5 block">*Default: <strong>admin123</strong></span>
                </div>
                <div id="errorAdminLogoutMsg" class="hidden p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                    ❌ Password admin salah! Sesi petugas tetap aktif demi audit.
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <button type="button" onclick="closeAdminLogoutModal()" class="w-1/2 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                        Batal
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:opacity-95 shadow-md shadow-rose-600/25 transition-all">
                        Tutup Sesi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LIHAT BUKTI PEMBAYARAN PELANGGAN -->
    <div id="proofModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full border border-slate-200 shadow-2xl relative space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-tosca-50 text-tosca-600 border border-tosca-200 flex items-center justify-center">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-navy-950">Bukti Pembayaran Penyewa</h3>
                        <p id="proofModalMeta" class="text-[11px] text-slate-500">ID Transaksi</p>
                    </div>
                </div>
                <button type="button" onclick="closeProofModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-3 text-xs space-y-1.5">
                <div class="flex justify-between"><span class="text-slate-500">Metode Bayar:</span><strong id="proofMethod" class="text-navy-950 uppercase">-</strong></div>
                <div class="flex justify-between"><span class="text-slate-500">No. WA / Telp:</span><strong id="proofPhone" class="text-navy-950">-</strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Nama Berkas:</span><strong id="proofFileName" class="text-tosca-700 truncate max-w-[200px]">-</strong></div>
            </div>

            <div id="proofImageWrapper" class="rounded-2xl border border-slate-200 bg-slate-50 p-3 text-center max-h-72 overflow-y-auto">
                <!-- Preview gambar diisi via JS -->
            </div>

            <button type="button" onclick="closeProofModal()" class="w-full py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-all">
                Tutup Pratinjau
            </button>
        </div>
    </div>

    <!-- MODAL EDIT DATA PEMESANAN (FITUR 2.5) -->
    <div id="editBookingModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full border border-slate-200 shadow-2xl relative space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-navy-950">Ubah Data Pemesanan</h3>
                <button type="button" onclick="closeEditBookingModal()" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form onsubmit="handleUpdateBooking(event)" class="space-y-3 text-left">
                <input type="hidden" id="editBookingId">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Penyewa</label>
                    <input type="text" id="editBookingName" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. Telepon</label>
                    <input type="text" id="editBookingPhone" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Main</label>
                        <input type="date" id="editBookingDate" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Slot / Jam Main</label>
                        <input type="text" id="editBookingTime" list="editBookingTimeOptions" required placeholder="08:00 - 11:00 (Paket 3 Jam)" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                        <datalist id="editBookingTimeOptions"></datalist>
                        <p class="text-[10px] text-slate-400 mt-1">Pilih dari daftar slot atau ketik rentang jam valid (08:00 - 22:00).</p>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="closeEditBookingModal()" class="w-1/2 py-2.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl text-xs font-bold bg-tosca-600 text-white hover:bg-tosca-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA PENYEWA / MEMBER (FITUR 1.2) -->
    <div id="editMemberModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full border border-slate-200 shadow-2xl relative space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-navy-950">Ubah Data Penyewa (Member)</h3>
                <button type="button" onclick="closeEditMemberModal()" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form onsubmit="handleUpdateMember(event)" class="space-y-3 text-left">
                <input type="hidden" id="editMemberId">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" id="editMemberName" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. WhatsApp / Telepon</label>
                    <input type="text" id="editMemberPhone" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email</label>
                    <input type="email" id="editMemberEmail" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="closeEditMemberModal()" class="w-1/2 py-2.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl text-xs font-bold bg-tosca-600 text-white hover:bg-tosca-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- KONTEN ADMIN (TERSEMBUNYI SAMPAI LOGIN BERHASIL) -->
    <div id="adminContent" style="display:none;" class="flex-grow flex flex-col justify-between">

        <!-- HEADER / NAVBAR ADMIN -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="openAdminLogoutModal('{{ route('booking.index') }}')" class="w-10 h-10 rounded-xl bg-gradient-to-tr from-tosca-500 via-cyan-600 to-blue-700 text-white flex items-center justify-center font-black text-xl shadow-md shadow-tosca-500/20 hover:opacity-95 transition-all" title="Kunci Panel & Ke Beranda">
                        <i class="fa-solid fa-volleyball"></i>
                    </button>
                    <div>
                        <span class="font-extrabold text-navy-950 tracking-tight text-base sm:text-lg block leading-none">PANEL PENGELOLA</span>
                        <span class="text-[10px] font-bold text-tosca-600 tracking-widest uppercase">MINI GOR SYAFEA</span>
                    </div>
                </div>

                <nav class="flex flex-wrap items-center gap-2">
                    <!-- Badge Petugas Admin Terkunci Sesuai Login (Anti-Kecurangan) -->
                    <div class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-cyan-900 bg-cyan-50 border border-cyan-200 flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-user-shield text-cyan-600"></i>
                        <span>Petugas: <strong id="adminNameDisplay" class="text-navy-950">Ariel Arendra</strong></span>
                    </div>
                    <button type="button" onclick="logoutAdmin()" class="px-3.5 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 hover:bg-rose-100 transition-all flex items-center gap-1.5" title="Kunci Kembali">
                        <i class="fa-solid fa-lock"></i> <span class="hidden sm:inline">Kunci Panel</span>
                    </button>
                    <button type="button" onclick="openAdminLogoutModal('{{ route('booking.index') }}')" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-all flex items-center gap-1.5" title="Kunci Sesi & Kembali ke Beranda">
                        <i class="fa-solid fa-arrow-left"></i> <span class="hidden sm:inline">Beranda</span>
                    </button>
                    <button type="button" onclick="openAdminLogoutModal('{{ route('owner.index') }}')" class="px-3.5 py-2 rounded-xl text-xs font-bold text-tosca-700 bg-tosca-50 border border-tosca-100 hover:bg-tosca-100 transition-all flex items-center gap-1.5" title="Kunci Sesi & Buka Portal Pemilik">
                        <i class="fa-solid fa-chart-line"></i> <span class="hidden sm:inline">Portal Pemilik</span>
                    </button>
                </nav>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 w-full space-y-6 flex-grow">
            
            <!-- Quick Stats Admin + Rekap Pembayaran Admin (Fitur 3.4) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-slate-500 block mb-0.5">Total Daftar Penyewaan</span>
                        <h3 id="statTotalOrders" class="text-2xl font-black text-navy-950">0</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-tosca-50 to-cyan-100 text-tosca-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-amber-600 block mb-0.5">Menunggu ACC Admin</span>
                        <div class="flex items-baseline gap-2">
                            <h3 id="statPendingOrders" class="text-2xl font-black text-amber-600">0</h3>
                            <span id="statMemberPendingSubtext" class="text-[11px] text-amber-700 font-extrabold"></span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-tosca-700 block mb-0.5">Pembayaran Terverifikasi (ACC)</span>
                        <h3 id="statVerifiedOrders" class="text-2xl font-black text-tosca-700">0</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-tosca-50 text-tosca-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-emerald-700 block mb-0.5">Rekap Pembayaran (ACC)</span>
                        <h3 id="statTotalRevenue" class="text-xl font-black text-emerald-700">Rp 0</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
            </div>

            <!-- TAB NAVIGASI MENU ADMIN -->
            <div class="flex flex-wrap gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs w-fit">
                <button type="button" id="tabBtnOrders" onclick="switchAdminTab('orders')" class="px-4 py-2 rounded-xl text-xs font-bold bg-navy-950 text-white transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-clipboard-list"></i> Penyewaan &amp; Verifikasi
                </button>
                <button type="button" id="tabBtnSchedules" onclick="switchAdminTab('schedules')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-days"></i> Kelola Jadwal Lapangan
                </button>
                <button type="button" id="tabBtnMembers" onclick="switchAdminTab('members')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-users"></i> Kelola Data Penyewa
                </button>
            </div>

            <!-- PANEL 1: TABEL DAFTAR PENYEWAAN & VERIFIKASI -->
            <div id="panelOrders" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-0.5">
                            <h1 class="text-lg sm:text-xl font-bold text-navy-950 flex items-center gap-2">
                                <i class="fa-solid fa-clipboard-list text-tosca-600"></i> Kelola Penyewaan &amp; Verifikasi
                            </h1>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                <i class="fa-solid fa-crown text-amber-500"></i> Prioritas Member
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Semua booking wajib di-ACC admin; pesanan Member otomatis tampil di urutan teratas.</p>
                    </div>
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 w-fit">
                        <i class="fa-regular fa-calendar text-tosca-600 text-xs"></i>
                        <span class="text-xs font-bold text-slate-600">{{ date('d M Y') }}</span>
                    </div>
                </div>

                <!-- TABEL ADMIN -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase font-bold tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4">Penyewa / Tipe</th>
                                <th class="py-3.5 px-4">Jadwal Main</th>
                                <th class="py-3.5 px-4">Total Biaya</th>
                                <th class="py-3.5 px-4">Bukti Pembayaran</th>
                                <th class="py-3.5 px-4">Status Pembayaran</th>
                                <th class="py-3.5 px-4 text-center">Aksi Verifikasi, Kelola &amp; Nota</th>
                            </tr>
                        </thead>
                        <tbody id="adminTableBody" class="divide-y divide-slate-100 font-medium text-slate-700">
                            <!-- Diisi via JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PANEL 2: KELOLA JADWAL LAPANGAN (FITUR 2.1, 2.2, 2.3) -->
            <div id="panelSchedules" class="hidden bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-navy-950 flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-tosca-600"></i> Kelola Slot Jadwal Lapangan
                        </h2>
                        <p class="text-xs text-slate-500">Tambah, ubah, aktif/nonaktifkan, atau hapus slot jadwal standar Mini GOR Syafea.</p>
                    </div>
                </div>

                <form onsubmit="handleSaveSchedule(event)" class="grid grid-cols-1 sm:grid-cols-12 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                    <input type="hidden" id="scheduleEditId">
                    <div class="sm:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Lapangan</label>
                        <input type="text" id="scheduleCourtName" value="Lapangan Utama Mini GOR Syafea" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Jam Mulai (08:00-21:00)</label>
                        <input type="time" id="scheduleStartTime" value="11:00" min="08:00" max="21:00" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Durasi (Jam)</label>
                        <input type="number" id="scheduleDuration" min="1" max="6" value="2" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs">
                    </div>
                    <div class="sm:col-span-3 flex items-end gap-2">
                        <button type="submit" id="scheduleSubmitBtn" class="w-full py-2 px-3 rounded-xl text-xs font-bold bg-tosca-600 hover:bg-tosca-700 text-white">+ Tambah Slot</button>
                        <button type="button" id="scheduleCancelBtn" onclick="resetScheduleForm()" class="hidden py-2 px-3 rounded-xl text-xs font-bold bg-slate-200 text-slate-700">Batal</button>
                    </div>
                </form>

                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Label Slot</th>
                                <th class="py-3 px-4">Lapangan</th>
                                <th class="py-3 px-4">Jam Operasional</th>
                                <th class="py-3 px-4">Durasi</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleAdminTableBody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <!-- PANEL 3: KELOLA DATA PENYEWA / MEMBER (FITUR 1.2, 1.3) -->
            <div id="panelMembers" class="hidden bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-navy-950 flex items-center gap-2">
                        <i class="fa-solid fa-users text-tosca-600"></i> Kelola Data Penyewa (Akun Member)
                    </h2>
                    <p class="text-xs text-slate-500">Ubah profil atau hapus akun member terdaftar pada sistem.</p>
                </div>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Nama Lengkap</th>
                                <th class="py-3 px-4">No. WhatsApp</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Total Pesanan</th>
                                <th class="py-3 px-4">Bergabung</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="memberAdminTableBody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Sistem Informasi Pencatatan Penyewaan Mini GOR Syafea. Panel Admin Pengelola.
        </footer>

    </div><!-- end #adminContent -->

    <script>
        const IS_ADMIN_LOGGED_IN = @json($isAdminLoggedIn);
        let activeAdminName = @json($adminStaffName);
        let adminOrders = @json($initialOrders);
        let adminSchedules = @json($initialSchedules);
        let adminMembers = @json($initialMembers);
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.addEventListener('DOMContentLoaded', () => {
            if (IS_ADMIN_LOGGED_IN) {
                showAdminContent();
            } else {
                document.getElementById('adminContent').style.display = 'none';
                document.getElementById('adminLoginModal').style.display = 'flex';
            }
        });

        async function apiAdminRequest(url, method, payload = null) {
            const opts = {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            };
            if (payload !== null) {
                opts.body = JSON.stringify(payload);
            }
            const resp = await fetch(url, opts);
            const data = await resp.json().catch(() => ({}));
            return { ok: resp.ok, status: resp.status, data };
        }

        async function postAdminJson(url, payload) {
            return apiAdminRequest(url, 'POST', payload);
        }

        async function handleAdminLogin(e) {
            e.preventDefault();
            const staff_name = document.getElementById('adminStaffName').value.trim();
            const username = document.getElementById('adminUser').value.trim();
            const password = document.getElementById('adminPass').value;

            const res = await postAdminJson("{{ route('auth.admin.login') }}", { staff_name, username, password });

            if (res.ok) {
                window.location.reload();
            } else {
                let errEl = document.getElementById('loginError');
                if (!errEl) {
                    errEl = document.createElement('div');
                    errEl.id = 'loginError';
                    errEl.className = 'p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold mt-2';
                    document.querySelector('#adminLoginModal form').appendChild(errEl);
                }
                errEl.textContent = '❌ ' + (res.data.message || 'Username atau password salah!');
                document.getElementById('adminPass').value = '';
                document.getElementById('adminPass').focus();
            }
        }

        function getActiveAdminName() {
            return activeAdminName || 'Ariel Arendra';
        }

        function updateAdminNameUI() {
            const el = document.getElementById('adminNameDisplay');
            if (el) el.innerText = getActiveAdminName();
        }

        function showAdminContent() {
            document.getElementById('adminLoginModal').style.display = 'none';
            document.getElementById('adminContent').style.display = 'flex';
            updateAdminNameUI();
            renderAdminOrders();
            renderAdminSchedules();
            renderAdminMembers();
        }

        function switchAdminTab(tab) {
            const tabs = {
                orders: ['tabBtnOrders', 'panelOrders'],
                schedules: ['tabBtnSchedules', 'panelSchedules'],
                members: ['tabBtnMembers', 'panelMembers'],
            };
            Object.entries(tabs).forEach(([key, [btnId, panelId]]) => {
                const btn = document.getElementById(btnId);
                const panel = document.getElementById(panelId);
                if (!btn || !panel) return;
                if (key === tab) {
                    panel.classList.remove('hidden');
                    btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-navy-950 text-white transition-all flex items-center gap-1.5';
                } else {
                    panel.classList.add('hidden');
                    btn.className = 'px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all flex items-center gap-1.5';
                }
            });
        }

        let pendingAdminRedirectUrl = null;

        function logoutAdmin() {
            openAdminLogoutModal(null);
        }

        function openAdminLogoutModal(redirectUrl = null) {
            pendingAdminRedirectUrl = redirectUrl;
            const modal = document.getElementById('adminLogoutModal');
            const passInput = document.getElementById('inputAdminLogoutPass');
            const nameEl = document.getElementById('adminLogoutStaffName');
            const errEl = document.getElementById('errorAdminLogoutMsg');
            if (nameEl) nameEl.innerText = getActiveAdminName();
            if (errEl) errEl.classList.add('hidden');
            if (passInput) passInput.value = '';
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                if (passInput) passInput.focus();
            }
        }

        function closeAdminLogoutModal() {
            pendingAdminRedirectUrl = null;
            const modal = document.getElementById('adminLogoutModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        async function handleConfirmAdminLogout(e) {
            e.preventDefault();
            const password = document.getElementById('inputAdminLogoutPass').value;
            const errEl = document.getElementById('errorAdminLogoutMsg');
            const targetUrl = pendingAdminRedirectUrl;

            const res = await postAdminJson("{{ route('auth.admin.logout') }}", { password, redirect_to: targetUrl });

            if (res.ok) {
                const staffName = res.data.staff_name || getActiveAdminName();
                pendingAdminRedirectUrl = null;
                closeAdminLogoutModal();
                await showSyafeaAlert({
                    type: 'success',
                    title: 'Sesi Dinas Ditutup',
                    message: `Petugas ${staffName} berhasil keluar dan menutup sesi dinas dengan aman.`
                });

                if (targetUrl) {
                    window.location.href = targetUrl;
                } else {
                    window.location.reload();
                }
            } else {
                if (errEl) {
                    errEl.textContent = '❌ ' + (res.data.message || 'Password admin salah!');
                    errEl.classList.remove('hidden');
                }
                document.getElementById('inputAdminLogoutPass').value = '';
                document.getElementById('inputAdminLogoutPass').focus();
            }
        }

        function renderAdminOrders() {
            const tbody = document.getElementById('adminTableBody');
            tbody.innerHTML = "";

            let pendingCount = 0;
            let memberPendingCount = 0;
            let verifiedCount = 0;
            let verifiedRevenue = 0;

            if (!adminOrders || adminOrders.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 italic">
                            Belum ada data pemesanan lapangan tercatat di database.
                        </td>
                    </tr>
                `;
            }

            adminOrders.forEach((item) => {
                const isMember = !!item.is_member;
                const isPending = !!(item.status && item.status.toLowerCase().includes('pending'));
                const isVerified = !!(item.status && item.status.includes('Terverifikasi'));
                const isRejected = !!(item.status && item.status.includes('Ditolak'));

                if (isVerified) {
                    verifiedCount++;
                    verifiedRevenue += Number(item.price_numeric || 0);
                } else if (isPending) {
                    pendingCount++;
                    if (isMember) memberPendingCount++;
                }

                let rowClass = 'hover:bg-slate-50 transition-colors';
                if (isMember && isPending) {
                    rowClass = 'bg-amber-50/40 hover:bg-amber-50/70 border-l-4 border-l-amber-500 transition-colors';
                } else if (isPending) {
                    rowClass = 'bg-slate-50/30 hover:bg-slate-50 border-l-4 border-l-cyan-500 transition-colors';
                }

                let statusBadgeHtml = '';
                if (isVerified) {
                    statusBadgeHtml = `
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-tosca-50 text-tosca-700 border border-tosca-200">
                            <span class="dot-indicator online"></span> Sudah Di-ACC
                        </span>
                        ${item.verified_by ? `<span class="block text-[10px] text-slate-400 mt-0.5">Admin: ${escHtml(item.verified_by)}</span>` : ''}
                    `;
                } else if (isRejected) {
                    statusBadgeHtml = `
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                            <span class="dot-indicator offline"></span> Ditolak
                        </span>
                        ${item.verified_by ? `<span class="block text-[10px] text-rose-400 mt-0.5">${escHtml(item.verified_by)}</span>` : ''}
                    `;
                } else {
                    statusBadgeHtml = `
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            <span class="dot-indicator pending"></span> Menunggu ACC
                        </span>
                    `;
                }

                let actionButtonsHtml = '';
                if (isPending) {
                    actionButtonsHtml = `
                        <div class="inline-flex rounded-xl shadow-xs overflow-hidden border border-slate-200" role="group">
                            <button type="button" onclick="verifyOrder(${item.id}, 'Terverifikasi')" class="px-3 py-1.5 bg-gradient-to-r from-tosca-600 to-cyan-600 hover:opacity-95 text-white font-bold text-xs flex items-center gap-1.5 transition-all shadow-sm" title="ACC & Verifikasi Pembayaran">
                                <i class="fa-solid fa-circle-check"></i> ACC / Terima
                            </button>
                            <button type="button" onclick="verifyOrder(${item.id}, 'Ditolak')" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border-l border-slate-200 font-bold text-xs flex items-center gap-1 transition-colors" title="Tolak Pesanan">
                                <i class="fa-solid fa-xmark"></i> Tolak
                            </button>
                        </div>
                    `;
                } else if (isVerified) {
                    actionButtonsHtml = `
                        <div class="inline-flex items-center gap-1.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200">
                                <i class="fa-solid fa-check-double mr-1 text-emerald-600"></i> Ter-ACC
                            </span>
                            <button type="button" onclick="verifyOrder(${item.id}, 'Ditolak')" class="text-[10px] text-slate-400 hover:text-rose-600 underline font-semibold" title="Batalkan ACC">Batal</button>
                        </div>
                    `;
                } else {
                    actionButtonsHtml = `
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200">
                            <i class="fa-solid fa-ban mr-1 text-rose-500"></i> Ditolak
                        </span>
                    `;
                }

                let printButtonHtml = '';
                if (isRejected) {
                    printButtonHtml = `
                        <button type="button" disabled class="px-3 py-1.5 bg-slate-100 text-slate-400 font-bold text-xs rounded-xl border border-slate-200 flex items-center gap-1.5 cursor-not-allowed opacity-60" title="Pesanan berstatus Ditolak tidak dapat mencetak nota">
                            <i class="fa-solid fa-ban text-rose-400"></i>
                            <span>Nota Dibatalkan</span>
                        </button>
                    `;
                } else if (!isVerified) {
                    printButtonHtml = `
                        <button type="button" disabled class="px-3 py-1.5 bg-slate-100 text-slate-400 font-bold text-xs rounded-xl border border-slate-200 flex items-center gap-1.5 cursor-not-allowed opacity-70" title="ACC pembayaran terlebih dahulu untuk mencetak nota resmi">
                            <i class="fa-solid fa-lock text-amber-500"></i>
                            <span>ACC Dulu</span>
                        </button>
                    `;
                } else {
                    printButtonHtml = `
                        <button type="button" onclick="printAdminReceipt(${item.id})" class="px-3 py-1.5 bg-gradient-to-r from-slate-100 to-cyan-50 hover:from-cyan-100 hover:to-blue-100 text-slate-800 hover:text-navy-950 font-bold text-xs rounded-xl border border-slate-300 hover:border-cyan-300 flex items-center gap-1.5 transition-all shadow-xs" title="Cetak Nota Transaksi Resmi">
                            <i class="fa-solid fa-print text-cyan-600"></i>
                            <span>Cetak Nota</span>
                        </button>
                    `;
                }

                tbody.innerHTML += `
                    <tr class="${rowClass}">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="font-bold text-navy-950">${escHtml(item.code || item.id)}</span>
                                ${isMember ? `
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow-xs uppercase tracking-wider">
                                        <i class="fa-solid fa-crown text-[9px]"></i> Prioritas Member
                                    </span>
                                ` : `
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">Tamu</span>
                                `}
                            </div>
                            <span class="text-xs font-bold ${isMember ? 'text-amber-900' : 'text-slate-800'} flex items-center gap-1">
                                <i class="${isMember ? 'fa-solid fa-user-check text-amber-500' : 'fa-regular fa-user text-slate-400'}"></i>
                                ${escHtml(item.name || item.type)}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="block text-slate-800 font-medium">${escHtml(item.schedule)}</span>
                            <span class="text-[10px] text-slate-400">Tgl Booking: ${escHtml(item.date)}</span>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-navy-950">${item.price}</td>
                        <td class="py-3.5 px-4">
                            <button type="button" class="px-2.5 py-1 text-xs font-semibold text-tosca-700 bg-tosca-50 border border-tosca-200 rounded-lg hover:bg-tosca-100 flex items-center gap-1" onclick="openProofModal(${item.id})">
                                <i class="fa-solid fa-image"></i> <span>Lihat Bukti</span>
                            </button>
                        </td>
                        <td class="py-3.5 px-4">
                            ${statusBadgeHtml}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex flex-wrap items-center justify-center gap-1.5">
                                ${actionButtonsHtml}
                                ${printButtonHtml}
                                ${isRejected ? `
                                    <button type="button" disabled class="px-2.5 py-1.5 bg-slate-100 text-slate-400 font-bold text-xs rounded-xl border border-slate-200 cursor-not-allowed opacity-50" title="Pesanan yang sudah ditolak tidak dapat diedit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                ` : `
                                    <button type="button" onclick="openEditBookingModal(${item.id})" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl border border-slate-200 transition-all" title="Ubah Data Pemesanan">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                `}
                                <button type="button" onclick="deleteBooking(${item.id})" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition-all" title="Hapus Data Penyewaan">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            document.getElementById('statTotalOrders').innerText = adminOrders.length;
            document.getElementById('statPendingOrders').innerText = pendingCount;
            const subtextEl = document.getElementById('statMemberPendingSubtext');
            if (subtextEl) {
                subtextEl.innerText = memberPendingCount > 0 ? `(${memberPendingCount} Member Prioritas)` : '';
            }
            document.getElementById('statVerifiedOrders').innerText = verifiedCount;
            const revEl = document.getElementById('statTotalRevenue');
            if (revEl) revEl.innerText = 'Rp ' + verifiedRevenue.toLocaleString('id-ID');
        }

        async function verifyOrder(bookingId, newStatus) {
            const url = `{{ url('/admin/verify') }}/${bookingId}`;
            const res = await postAdminJson(url, { status: newStatus });

            if (!res.ok) {
                await showSyafeaAlert({
                    type: 'error',
                    title: 'Verifikasi Gagal',
                    message: res.data.message || 'Gagal memperbarui status pesanan.'
                });
                if (res.status === 401) window.location.reload();
                return;
            }

            if (res.data.orders) {
                adminOrders = res.data.orders;
            }
            renderAdminOrders();
            showSyafeaAlert({
                type: newStatus === 'Terverifikasi' ? 'success' : 'warning',
                title: newStatus === 'Terverifikasi' ? 'Pesanan Di-ACC' : 'Pesanan Ditolak',
                message: res.data.message || `Status pesanan berhasil diperbarui: ${newStatus}`
            });
        }

        function openProofModal(bookingId) {
            const item = adminOrders.find(o => o.id === bookingId);
            if (!item) return;

            document.getElementById('proofModalMeta').innerText = `${item.code || item.id} • ${item.name || item.type}`;
            document.getElementById('proofMethod').innerText = (item.method || 'QRIS').toUpperCase();
            document.getElementById('proofPhone').innerText = item.phone || '-';
            document.getElementById('proofFileName').innerText = item.proof_name || 'Lampiran Transaksi';

            const wrapper = document.getElementById('proofImageWrapper');
            if (item.proof_url) {
                wrapper.innerHTML = `<img src="${item.proof_url}" alt="Bukti Pembayaran" class="mx-auto rounded-xl max-h-60 object-contain shadow-xs">`;
            } else {
                wrapper.innerHTML = `
                    <div class="py-6 text-slate-400 space-y-1.5">
                        <i class="fa-solid fa-file-circle-check text-3xl text-tosca-500"></i>
                        <p class="text-xs font-semibold text-slate-600">Bukti Pembayaran Terlampir (${(item.method || 'QRIS').toUpperCase()})</p>
                        <p class="text-[11px] text-slate-400">Data sampel bawaan / tanpa gambar pratinjau</p>
                    </div>
                `;
            }

            const modal = document.getElementById('proofModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProofModal() {
            const modal = document.getElementById('proofModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        // Fitur 3.3 Cetak Nota Pembayaran Resmi (Server-Rendered Khusus Admin)
        function printAdminReceipt(bookingId) {
            const item = adminOrders.find(o => o.id === bookingId);
            if (!item) return;

            if (item.status && item.status.includes('Ditolak')) {
                showSyafeaAlert({
                    type: 'error',
                    title: 'Nota Dibatalkan',
                    message: 'Pesanan ini telah DITOLAK oleh admin. Nota transaksi tidak dapat diterbitkan atau dicetak!'
                });
                return;
            }
            if (!item.status || !item.status.includes('Terverifikasi')) {
                showSyafeaAlert({
                    type: 'warning',
                    title: 'Belum Di-ACC Admin',
                    message: 'Pesanan ini masih Pending. Harap klik "ACC / Terima" terlebih dahulu sebelum mencetak nota resmi.'
                });
                return;
            }

            window.open(item.receipt_url, '_blank', 'width=650,height=780');
        }

        function escHtml(v) {
            return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        // === KELOLA DATA PEMESANAN (FITUR 2.5, 2.6) ===
        function populateBookingTimeOptions() {
            const dl = document.getElementById('editBookingTimeOptions');
            if (!dl) return;
            const slots = (adminSchedules || []).map(s => s.slot_label).filter(Boolean);
            dl.innerHTML = slots.map(lbl => `<option value="${escHtml(lbl)}"></option>`).join('');
        }

        function openEditBookingModal(bookingId) {
            const item = adminOrders.find(o => o.id === bookingId);
            if (!item) return;
            if (item.status && item.status.includes('Ditolak')) {
                showSyafeaAlert({
                    type: 'error',
                    title: 'Tidak Dapat Diedit',
                    message: 'Pesanan yang sudah ditolak admin terkunci dan tidak dapat diubah.'
                });
                return;
            }
            populateBookingTimeOptions();
            document.getElementById('editBookingId').value = item.id;
            document.getElementById('editBookingName').value = item.name || '';
            document.getElementById('editBookingPhone').value = item.phone || '';
            document.getElementById('editBookingDate').value = item.booking_date || '';
            document.getElementById('editBookingTime').value = item.booking_time || '';
            const modal = document.getElementById('editBookingModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditBookingModal() {
            const modal = document.getElementById('editBookingModal');
            if (modal) { modal.classList.remove('flex'); modal.classList.add('hidden'); }
        }

        async function handleUpdateBooking(e) {
            e.preventDefault();
            const id = document.getElementById('editBookingId').value;
            const res = await apiAdminRequest(`{{ url('/admin/bookings') }}/${id}`, 'PUT', {
                full_name: document.getElementById('editBookingName').value.trim(),
                phone_number: document.getElementById('editBookingPhone').value.trim(),
                booking_date: document.getElementById('editBookingDate').value,
                booking_time: document.getElementById('editBookingTime').value.trim(),
            });
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Mengubah Pesanan', message: res.data.message || 'Periksa kembali input jadwal.' });
                return;
            }
            adminOrders = res.data.orders || adminOrders;
            closeEditBookingModal();
            renderAdminOrders();
            showSyafeaAlert({ type: 'success', title: 'Pesanan Diperbarui', message: res.data.message });
        }

        async function deleteBooking(bookingId) {
            const confirmed = await showSyafeaConfirm({
                type: 'warning',
                title: 'Hapus Data Penyewaan?',
                message: 'Data penyewaan yang dihapus tidak dapat dikembalikan dan slot jadwal akan dibuka kembali.',
                okText: 'Ya, Hapus',
                cancelText: 'Batal'
            });
            if (!confirmed) return;
            const res = await apiAdminRequest(`{{ url('/admin/bookings') }}/${bookingId}`, 'DELETE');
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Menghapus', message: res.data.message || 'Terjadi kesalahan.' });
                return;
            }
            adminOrders = res.data.orders || adminOrders;
            renderAdminOrders();
            showSyafeaAlert({ type: 'success', title: 'Pesanan Dihapus', message: res.data.message });
        }

        // === KELOLA JADWAL LAPANGAN (FITUR 2.1, 2.2, 2.3) ===
        function renderAdminSchedules() {
            const tbody = document.getElementById('scheduleAdminTableBody');
            if (!tbody) return;
            if (!adminSchedules || adminSchedules.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-6 text-center text-slate-400 italic">Belum ada slot jadwal terdaftar.</td></tr>';
                return;
            }
            tbody.innerHTML = adminSchedules.map(s => `
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-bold text-navy-950">${escHtml(s.slot_label)}</td>
                    <td class="py-3 px-4 text-slate-600">${escHtml(s.court_name)}</td>
                    <td class="py-3 px-4">${escHtml(s.start_time)} - ${escHtml(s.end_time)} WIB</td>
                    <td class="py-3 px-4">${s.duration_hours} Jam</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${s.is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500'}">
                            ${s.is_active ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-center space-x-1">
                        <button type="button" onclick="editSchedule(${s.id})" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</button>
                        <button type="button" onclick="toggleScheduleStatus(${s.id})" class="px-2.5 py-1 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-700 font-bold">${s.is_active ? 'Nonaktifkan' : 'Aktifkan'}</button>
                        <button type="button" onclick="deleteSchedule(${s.id})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        function editSchedule(id) {
            const s = adminSchedules.find(x => x.id === id);
            if (!s) return;
            document.getElementById('scheduleEditId').value = s.id;
            document.getElementById('scheduleCourtName').value = s.court_name;
            document.getElementById('scheduleStartTime').value = s.start_time;
            document.getElementById('scheduleDuration').value = s.duration_hours;
            document.getElementById('scheduleSubmitBtn').innerText = 'Simpan Perubahan';
            document.getElementById('scheduleCancelBtn').classList.remove('hidden');
            const courtInput = document.getElementById('scheduleCourtName');
            if (courtInput) {
                courtInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                courtInput.focus();
            }
        }

        function resetScheduleForm() {
            document.getElementById('scheduleEditId').value = '';
            document.getElementById('scheduleCourtName').value = 'Lapangan Utama Mini GOR Syafea';
            document.getElementById('scheduleStartTime').value = '11:00';
            document.getElementById('scheduleDuration').value = '2';
            document.getElementById('scheduleSubmitBtn').innerText = '+ Tambah Slot';
            document.getElementById('scheduleCancelBtn').classList.add('hidden');
        }

        async function handleSaveSchedule(e) {
            e.preventDefault();
            const id = document.getElementById('scheduleEditId').value;
            const existing = id ? adminSchedules.find(x => String(x.id) === String(id)) : null;
            const payload = {
                court_name: document.getElementById('scheduleCourtName').value.trim(),
                start_time: document.getElementById('scheduleStartTime').value,
                duration_hours: Number(document.getElementById('scheduleDuration').value),
                is_active: existing ? !!existing.is_active : true,
            };
            const url = id ? `{{ url('/admin/schedules') }}/${id}` : `{{ url('/admin/schedules') }}`;
            const res = await apiAdminRequest(url, id ? 'PUT' : 'POST', payload);
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Menyimpan Jadwal', message: res.data.message || 'Periksa kembali jam operasional (08:00-22:00).' });
                return;
            }
            adminSchedules = res.data.schedules || adminSchedules;
            resetScheduleForm();
            renderAdminSchedules();
            showSyafeaAlert({ type: 'success', title: 'Jadwal Disimpan', message: res.data.message });
        }

        async function toggleScheduleStatus(id) {
            const s = adminSchedules.find(x => x.id === id);
            if (!s) return;
            const res = await apiAdminRequest(`{{ url('/admin/schedules') }}/${id}`, 'PUT', {
                court_name: s.court_name,
                start_time: s.start_time,
                duration_hours: s.duration_hours,
                is_active: !s.is_active,
            });
            if (!res.ok) return;
            adminSchedules = res.data.schedules || adminSchedules;
            renderAdminSchedules();
        }

        async function deleteSchedule(id) {
            const confirmed = await showSyafeaConfirm({
                type: 'warning',
                title: 'Hapus Slot Jadwal?',
                message: 'Slot jadwal yang dihapus akan hilang dari daftar jadwal beranda.',
                okText: 'Ya, Hapus',
                cancelText: 'Batal'
            });
            if (!confirmed) return;
            const res = await apiAdminRequest(`{{ url('/admin/schedules') }}/${id}`, 'DELETE');
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Menghapus', message: res.data.message || 'Terjadi kesalahan.' });
                return;
            }
            adminSchedules = res.data.schedules || adminSchedules;
            renderAdminSchedules();
            showSyafeaAlert({ type: 'success', title: 'Jadwal Dihapus', message: res.data.message });
        }

        // === KELOLA DATA PENYEWA / MEMBER (FITUR 1.2, 1.3) ===
        function renderAdminMembers() {
            const tbody = document.getElementById('memberAdminTableBody');
            if (!tbody) return;
            if (!adminMembers || adminMembers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-6 text-center text-slate-400 italic">Belum ada penyewa member terdaftar.</td></tr>';
                return;
            }
            tbody.innerHTML = adminMembers.map(m => `
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-bold text-navy-950">${escHtml(m.name)}</td>
                    <td class="py-3 px-4">${escHtml(m.phone || '-')}</td>
                    <td class="py-3 px-4 text-slate-600">${escHtml(m.email)}</td>
                    <td class="py-3 px-4 font-semibold">${m.bookings_count || 0}x</td>
                    <td class="py-3 px-4 text-slate-500">${escHtml(m.joined_at)}</td>
                    <td class="py-3 px-4 text-center space-x-1">
                        <button type="button" onclick="openEditMemberModal(${m.id})" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</button>
                        <button type="button" onclick="deleteMember(${m.id})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        function openEditMemberModal(id) {
            const m = adminMembers.find(x => x.id === id);
            if (!m) return;
            document.getElementById('editMemberId').value = m.id;
            document.getElementById('editMemberName').value = m.name || '';
            document.getElementById('editMemberPhone').value = m.phone || '';
            document.getElementById('editMemberEmail').value = m.email || '';
            const modal = document.getElementById('editMemberModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditMemberModal() {
            const modal = document.getElementById('editMemberModal');
            if (modal) { modal.classList.remove('flex'); modal.classList.add('hidden'); }
        }

        async function handleUpdateMember(e) {
            e.preventDefault();
            const id = document.getElementById('editMemberId').value;
            const res = await apiAdminRequest(`{{ url('/admin/members') }}/${id}`, 'PUT', {
                name: document.getElementById('editMemberName').value.trim(),
                phone: document.getElementById('editMemberPhone').value.trim(),
                email: document.getElementById('editMemberEmail').value.trim(),
            });
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Mengubah Penyewa', message: res.data.message || 'Periksa kembali input data.' });
                return;
            }
            adminMembers = res.data.members || adminMembers;
            closeEditMemberModal();
            renderAdminMembers();
            showSyafeaAlert({ type: 'success', title: 'Data Penyewa Diperbarui', message: res.data.message });
        }

        async function deleteMember(id) {
            const confirmed = await showSyafeaConfirm({
                type: 'warning',
                title: 'Hapus Akun Member?',
                message: 'Akun member akan dihapus permanen, namun riwayat transaksi sebelumnya tetap tercatat di sistem.',
                okText: 'Ya, Hapus',
                cancelText: 'Batal'
            });
            if (!confirmed) return;
            const res = await apiAdminRequest(`{{ url('/admin/members') }}/${id}`, 'DELETE');
            if (!res.ok) {
                showSyafeaAlert({ type: 'error', title: 'Gagal Menghapus', message: res.data.message || 'Terjadi kesalahan.' });
                return;
            }
            adminMembers = res.data.members || adminMembers;
            renderAdminMembers();
            showSyafeaAlert({ type: 'success', title: 'Data Penyewa Dihapus', message: res.data.message });
        }
    </script>
    @include('partials.ui-alert')
</body>
</html>
