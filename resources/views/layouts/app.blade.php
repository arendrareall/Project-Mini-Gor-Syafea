<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'id') }}" class="h-full bg-slate-50 text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Informasi Pencatatan Penyewaan Mini GOR Syafea')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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
        .figma-grid {
            background-color: #f8fafc;
            background-size: 24px 24px;
            background-image: linear-gradient(to right, rgba(13, 148, 136, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(13, 148, 136, 0.04) 1px, transparent 1px);
        }
        .white-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.03);
            border-radius: 1.25rem;
        }
        .glow-effect-tosca {
            box-shadow: 0 0 35px -5px rgba(20, 184, 166, 0.18);
        }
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
        .dot-indicator.busy {
            background-color: #94a3b8;
        }
        html {
            scroll-behavior: smooth;
        }
        /* Custom sleek scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #14b8a6;
        }
    </style>

    @yield('styles')
</head>
<body class="h-full font-sans figma-grid antialiased flex flex-col justify-between selection:bg-tosca-500 selection:text-white">

    <!-- Header / Navbar Utama Gradasi Tosca - Biru - Navy -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 py-3 shadow-sm">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            
            <!-- Logo & Brand Name -->
            <a href="{{ route('booking.index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-tosca-500 via-cyan-600 to-blue-700 flex items-center justify-center text-white shadow-md shadow-tosca-500/25 group-hover:scale-105 transition-transform duration-200">
                    <i class="fa-solid fa-volleyball text-xl"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-widest text-tosca-600 font-extrabold block leading-none">Pencatatan Penyewaan</span>
                    <span class="text-xl font-black bg-gradient-to-r from-navy-950 via-blue-900 to-tosca-700 bg-clip-text text-transparent tracking-tight">MINI GOR SYAFEA</span>
                </div>
            </a>

            <!-- Navigation Bar Terpadu -->
            <nav class="flex flex-wrap items-center gap-2 bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200">
                <a href="{{ route('booking.index') }}" class="px-3.5 py-2 text-xs font-bold text-slate-700 hover:text-navy-950 hover:bg-slate-200/80 rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-house text-xs text-tosca-600"></i> Beranda
                </a>
                
                <a href="{{ route('booking.index') }}#jadwal" class="px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-navy-950 rounded-xl hover:bg-slate-200/80 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-xs text-tosca-600"></i> Jadwal
                </a>

                <button type="button" onclick="openHistoryModal()" class="px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-navy-950 rounded-xl hover:bg-slate-200/80 transition-all flex items-center gap-2" title="Cek Status & Riwayat Penyewaan">
                    <i class="fa-solid fa-receipt text-xs text-tosca-600"></i> Riwayat
                </button>
                
                <!-- Dynamic Member Auth / Nav Container -->
                <div id="authNavContainer" class="flex items-center gap-2 pl-2 border-l border-slate-300">
                    
                    <!-- Satu Tombol Utama: Portal Masuk / Login Terpadu -->
                    <button type="button" onclick="openUnifiedLoginModal()" id="btnUnifiedLogin" class="px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 rounded-xl shadow-md shadow-tosca-500/25 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i> Masuk Sistem GOR
                    </button>
                    
                    <!-- Badge Jika Sudah Login Member -->
                    <div id="memberProfileBadge" class="hidden items-center gap-2 bg-gradient-to-r from-tosca-50 to-cyan-50 border border-tosca-200 px-3 py-1.5 rounded-xl">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-tosca-500 to-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-xs">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div class="text-left">
                            <span class="text-[9px] text-tosca-700 font-bold block uppercase leading-none">Member Aktif</span>
                            <span id="memberNameDisplay" class="text-xs font-extrabold text-navy-950">Member</span>
                        </div>
                        <button type="button" onclick="logoutMember()" class="ml-1 text-slate-400 hover:text-rose-600 text-xs" title="Keluar Member">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </div>

                </div>
            </nav>
        </div>
    </header>

    <!-- Flash Alert Messages -->
    <div class="max-w-6xl w-full mx-auto px-4 mt-4">
        @if(session('success'))
            <div class="bg-tosca-50 border border-tosca-200 text-tosca-900 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <i class="fa-solid fa-circle-check text-tosca-600 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-tosca-500 hover:text-tosca-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="max-w-6xl w-full mx-auto px-4 py-6 flex-grow">
        @yield('content')
    </main>

    <!-- ======================================================= -->
    <!-- MODAL LOGIN TERPADU MULTI-ROLE (PORTAL MASUK SISTEM)   -->
    <!-- ======================================================= -->
    <div id="unifiedLoginModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full border border-slate-200 shadow-2xl relative text-center">
            
            <!-- Tombol Tutup -->
            <button type="button" onclick="closeUnifiedLoginModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- TAHAP 1: PILIHAN MASUK SEBAGAI ROLE APA -->
            <div id="loginStepSelectRole">
                <div class="w-14 h-14 bg-gradient-to-tr from-tosca-50 to-cyan-100 border border-tosca-200 text-tosca-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                    <i class="fa-solid fa-id-badge text-2xl"></i>
                </div>
                <h3 class="text-2xl font-black text-navy-950 mb-1">Masuk Sistem GOR</h3>
                <p class="text-xs text-slate-500 mb-6">Silakan pilih jenis hak akses pengguna Anda untuk melanjutkan</p>

                <!-- 3 Pilihan Card Role -->
                <div class="grid grid-cols-1 gap-3 text-left">
                    
                    <!-- 1. Pilihan Role: Pelanggan / Member -->
                    <button type="button" onclick="showLoginForm('member')" class="group p-4 rounded-2xl border-2 border-slate-200 hover:border-tosca-500 hover:bg-tosca-50/40 transition-all flex items-center gap-4 text-left">
                        <div class="w-12 h-12 rounded-xl bg-tosca-50 group-hover:bg-tosca-500 text-tosca-600 group-hover:text-white border border-tosca-200 flex items-center justify-center text-xl transition-all shadow-xs">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-bold text-navy-950 group-hover:text-tosca-700">Pelanggan / Member GOR</h4>
                                <span class="text-xs text-tosca-600 group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Akses khusus sewa custom jadwal & diskon tarif member</p>
                        </div>
                    </button>

                    <!-- 2. Pilihan Role: Admin Pengelola -->
                    <button type="button" onclick="showLoginForm('admin')" class="group p-4 rounded-2xl border-2 border-slate-200 hover:border-cyan-500 hover:bg-cyan-50/40 transition-all flex items-center gap-4 text-left">
                        <div class="w-12 h-12 rounded-xl bg-cyan-50 group-hover:bg-cyan-600 text-cyan-600 group-hover:text-white border border-cyan-200 flex items-center justify-center text-xl transition-all shadow-xs">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-bold text-navy-950 group-hover:text-cyan-700">Admin Pengelola</h4>
                                <span class="text-xs text-cyan-600 group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Kelola penyewaan, verifikasi pembayaran, & cek bukti bayar</p>
                        </div>
                    </button>

                    <!-- 3. Pilihan Role: Pemilik GOR -->
                    <button type="button" onclick="showLoginForm('owner')" class="group p-4 rounded-2xl border-2 border-slate-200 hover:border-blue-700 hover:bg-blue-50/40 transition-all flex items-center gap-4 text-left">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 group-hover:bg-blue-800 text-blue-700 group-hover:text-white border border-blue-200 flex items-center justify-center text-xl transition-all shadow-xs">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-bold text-navy-950 group-hover:text-blue-900">Pemilik (Owner GOR)</h4>
                                <span class="text-xs text-blue-600 group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Laporan rekap keuangan, omzet penyewaan, & grafik laba</p>
                        </div>
                    </button>

                </div>
            </div>

            <!-- TAHAP 2A: FORM LOGIN & DAFTAR MEMBER -->
            <div id="loginFormMember" class="hidden text-left space-y-4">
                <button type="button" onclick="backToRoleSelect()" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-navy-950 mb-1">
                    <i class="fa-solid fa-arrow-left"></i> Ganti Pilihan Role
                </button>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-tosca-50 text-tosca-600 border border-tosca-200 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <h4 id="memberAuthHeading" class="text-base font-bold text-navy-950">Member Mini GOR Syafea</h4>
                        <p id="memberAuthSubheading" class="text-xs text-slate-500">Masuk atau daftar akun untuk nikmati benefit member</p>
                    </div>
                </div>

                <!-- Tab Switcher: Masuk Member vs Daftar Baru -->
                <div class="grid grid-cols-2 gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                    <button type="button" id="tabBtnMemberLogin" onclick="switchMemberAuthMode('login')" class="py-2 rounded-lg text-xs font-bold transition-all bg-white text-navy-950 shadow-xs">
                        Masuk Member
                    </button>
                    <button type="button" id="tabBtnMemberRegister" onclick="switchMemberAuthMode('register')" class="py-2 rounded-lg text-xs font-bold transition-all text-slate-500 hover:text-navy-950">
                        Daftar Baru
                    </button>
                </div>

                <!-- Form Login Member -->
                <form id="memberLoginFormEl" onsubmit="handleUnifiedMemberSubmit(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama / WhatsApp / Email Member</label>
                        <input type="text" id="inputMemberName" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password Member</label>
                            <span class="text-[10px] text-tosca-600 font-semibold">*Akun contoh: member123</span>
                        </div>
                        <input type="password" id="inputMemberPass" required placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                    </div>
                    <div id="errorMemberMsg" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        ❌ Username atau password member salah!
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-tosca-500/25 transition-all">
                        MASUK SEBAGAI MEMBER
                    </button>
                </form>

                <!-- Form Daftar Member Baru -->
                <form id="memberRegisterFormEl" onsubmit="handleUnifiedMemberRegisterSubmit(event)" class="hidden space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                        <input type="text" id="regMemberName" required placeholder="Masukkan nama lengkap Anda" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. WhatsApp</label>
                            <input type="tel" id="regMemberPhone" required placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                            <input type="email" id="regMemberEmail" required placeholder="nama@email.com" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                            <input type="password" id="regMemberPass" required minlength="6" placeholder="Min. 6 karakter" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ulangi Password</label>
                            <input type="password" id="regMemberPassConfirm" required minlength="6" placeholder="Ulangi password" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                        </div>
                    </div>
                    <div id="errorMemberRegisterMsg" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    </div>
                    <button type="submit" id="btnRegisterMember" class="w-full py-3 bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-tosca-500/25 transition-all">
                        DAFTAR &amp; AKTIFKAN MEMBER
                    </button>
                </form>
            </div>

            <!-- TAHAP 2B: FORM LOGIN ADMIN -->
            <div id="loginFormAdmin" class="hidden text-left space-y-4">
                <button type="button" onclick="backToRoleSelect()" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-navy-950 mb-1">
                    <i class="fa-solid fa-arrow-left"></i> Ganti Pilihan Role
                </button>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-200 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-navy-950">Login Admin Pengelola</h4>
                        <p class="text-xs text-slate-500">Kredensial khusus staf pengelola GOR Syafea</p>
                    </div>
                </div>

                <form onsubmit="handleUnifiedAdminSubmit(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Petugas Admin yang Bertugas</label>
                        <input type="text" id="inputAdminStaffName" required placeholder="Contoh: Ariel Arendra" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-400/20">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">*Nama ini akan terkunci sebagai verifikator resmi dan tercetak di nota.</span>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Admin</label>
                        <input type="text" id="inputAdminUser" required placeholder="admin_syafea" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-400/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                        <input type="password" id="inputAdminPass" required placeholder="admin123" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-400/20">
                    </div>
                    <div id="errorAdminMsg" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        ❌ Username atau password admin salah!
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-cyan-600 to-blue-700 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/25 transition-all">
                        MASUK PANEL PENGELOLA
                    </button>
                </form>
            </div>

            <!-- TAHAP 2C: FORM LOGIN PEMILIK -->
            <div id="loginFormOwner" class="hidden text-left space-y-4">
                <button type="button" onclick="backToRoleSelect()" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-navy-950 mb-1">
                    <i class="fa-solid fa-arrow-left"></i> Ganti Pilihan Role
                </button>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-800 border border-blue-200 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-navy-950">Login Pemilik GOR</h4>
                        <p class="text-xs text-slate-500">Kredensial rahasia laporan rekap keuangan</p>
                    </div>
                </div>

                <form onsubmit="handleUnifiedOwnerSubmit(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Pemilik</label>
                        <input type="text" id="inputOwnerUser" required placeholder="pemilik_syafea" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-600/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password Rahasia</label>
                        <input type="password" id="inputOwnerPass" required placeholder="owner123" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-600/20">
                    </div>
                    <div id="errorOwnerMsg" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        ❌ Username atau password pemilik salah!
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-700 via-indigo-700 to-navy-900 hover:opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-700/25 transition-all">
                        BUKA LAPORAN KEUANGAN
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Modal Riwayat Pemesanan (History Modal) -->
    <div id="historyModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full border border-slate-200 shadow-2xl relative text-left">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-tosca-50 to-cyan-100 border border-tosca-200 text-tosca-700 flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-navy-950">Riwayat Penyewaan Lapangan</h3>
                        <p id="historySubtitle" class="text-xs text-slate-500">Daftar transaksi sewa lapangan Anda</p>
                    </div>
                </div>
                <button type="button" onclick="closeHistoryModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Bar Pencarian Riwayat (Cek Kode Transaksi / Nama / No. WA) -->
            <form onsubmit="handleHistorySearch(event)" class="flex items-center gap-2 mb-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" id="historySearchInput" placeholder="Cari Kode (#GOR-...), Nama, atau No. WA..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-tosca-500 focus:bg-white">
                </div>
                <button type="submit" class="px-4 py-2 bg-tosca-600 hover:bg-tosca-700 text-white text-xs font-bold rounded-xl transition-all">
                    Cari
                </button>
                <button type="button" onclick="resetHistorySearch()" id="btnResetHistorySearch" class="hidden px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all">
                    Reset
                </button>
            </form>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 max-h-80 overflow-y-auto mb-4">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase font-bold tracking-wider border-b border-slate-200 sticky top-0">
                        <tr>
                            <th class="py-3 px-3.5">ID / Tgl</th>
                            <th class="py-3 px-3.5">Jadwal Main</th>
                            <th class="py-3 px-3.5">Tipe Akun</th>
                            <th class="py-3 px-3.5">Total</th>
                            <th class="py-3 px-3.5">Status</th>
                            <th class="py-3 px-3.5 text-center">Nota Resmi</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody" class="divide-y divide-slate-100 font-medium text-slate-700">
                        <!-- Diisi via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT MEMBER (WAJIB PASSWORD DEMI KEAMANAN) -->
    <div id="memberLogoutModal" class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full border border-slate-200 shadow-2xl relative text-center space-y-4">
            <div class="w-12 h-12 bg-amber-50 border border-amber-200 text-amber-600 rounded-2xl flex items-center justify-center mx-auto shadow-xs">
                <i class="fa-solid fa-lock text-xl"></i>
            </div>
            <div>
                <h3 class="text-base font-black text-navy-950">Konfirmasi Keluar Akun Member</h3>
                <p class="text-xs text-slate-500 mt-1">Demi keamanan akun, silakan masukkan password akun member untuk mengakhiri sesi.</p>
            </div>
            <form onsubmit="handleConfirmMemberLogout(event)" class="space-y-3 text-left">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password Member</label>
                    <input type="password" id="inputMemberLogoutPass" required placeholder="Masukkan password akun Anda" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-tosca-500 focus:bg-white focus:ring-2 focus:ring-tosca-400/20">
                </div>
                <div id="errorMemberLogoutMsg" class="hidden p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                    ❌ Password salah! Sesi member tetap aktif demi keamanan.
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <button type="button" onclick="closeMemberLogoutModal()" class="w-1/2 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                        Batal
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:opacity-95 shadow-md shadow-rose-600/25 transition-all">
                        Konfirmasi Keluar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer Gradasi Navy -->
    <footer class="bg-gradient-to-r from-navy-950 via-slate-900 to-navy-900 text-slate-400 py-6 border-t border-slate-800 mt-12">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-tosca-500 to-cyan-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                    <i class="fa-solid fa-volleyball"></i>
                </div>
                <div>
                    <span class="text-white font-bold text-sm tracking-tight block leading-none">Mini GOR Syafea</span>
                    <span class="text-[10px] text-slate-400">Sistem Pencatatan Penyewaan Lapangan</span>
                </div>
            </div>
            <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Mini GOR Syafea • Kelompok 404 Founders.</p>
        </div>
    </footer>

    <!-- Client-Side Scripting (Terhubung ke Backend Laravel Session & Database) -->
    <script>
        window.APP_AUTH = {
            memberName: @json(session('member_name')),
            csrfToken: "{{ csrf_token() }}"
        };

        document.addEventListener('DOMContentLoaded', () => {
            if (window.APP_AUTH.memberName) {
                activateMemberUI(window.APP_AUTH.memberName);
            }
        });

        async function postJson(url, payload) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.APP_AUTH.csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json().catch(() => ({}));
            return { ok: response.ok, status: response.status, data };
        }

        // Kontrol Modal Terpadu
        function openUnifiedLoginModal() {
            backToRoleSelect();
            const modal = document.getElementById('unifiedLoginModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeUnifiedLoginModal() {
            const modal = document.getElementById('unifiedLoginModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        function showLoginForm(role) {
            document.getElementById('loginStepSelectRole').classList.add('hidden');
            document.getElementById('loginFormMember').classList.add('hidden');
            document.getElementById('loginFormAdmin').classList.add('hidden');
            document.getElementById('loginFormOwner').classList.add('hidden');

            if (role === 'member') {
                document.getElementById('loginFormMember').classList.remove('hidden');
                switchMemberAuthMode('login');
            } else if (role === 'admin') {
                document.getElementById('loginFormAdmin').classList.remove('hidden');
                document.getElementById('errorAdminMsg').classList.add('hidden');
            } else if (role === 'owner') {
                document.getElementById('loginFormOwner').classList.remove('hidden');
                document.getElementById('errorOwnerMsg').classList.add('hidden');
            }
        }

        function switchMemberAuthMode(mode) {
            const loginForm = document.getElementById('memberLoginFormEl');
            const regForm = document.getElementById('memberRegisterFormEl');
            const tabLogin = document.getElementById('tabBtnMemberLogin');
            const tabReg = document.getElementById('tabBtnMemberRegister');
            const errLogin = document.getElementById('errorMemberMsg');
            const errReg = document.getElementById('errorMemberRegisterMsg');

            if (errLogin) errLogin.classList.add('hidden');
            if (errReg) errReg.classList.add('hidden');

            if (mode === 'register') {
                loginForm.classList.add('hidden');
                regForm.classList.remove('hidden');
                tabReg.className = "py-2 rounded-lg text-xs font-bold transition-all bg-white text-navy-950 shadow-xs";
                tabLogin.className = "py-2 rounded-lg text-xs font-bold transition-all text-slate-500 hover:text-navy-950";
            } else {
                regForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                tabLogin.className = "py-2 rounded-lg text-xs font-bold transition-all bg-white text-navy-950 shadow-xs";
                tabReg.className = "py-2 rounded-lg text-xs font-bold transition-all text-slate-500 hover:text-navy-950";
            }
        }

        // Handle Daftar Member Baru (Simpan ke Tabel Users MySQL)
        async function handleUnifiedMemberRegisterSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('regMemberName').value.trim();
            const phone = document.getElementById('regMemberPhone').value.trim();
            const email = document.getElementById('regMemberEmail').value.trim();
            const password = document.getElementById('regMemberPass').value;
            const password_confirmation = document.getElementById('regMemberPassConfirm').value;
            const errEl = document.getElementById('errorMemberRegisterMsg');
            const btn = document.getElementById('btnRegisterMember');

            if (password !== password_confirmation) {
                if (errEl) {
                    errEl.textContent = '❌ Konfirmasi password tidak cocok!';
                    errEl.classList.remove('hidden');
                }
                return;
            }

            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-1"></i> MENDAFTARKAN...`;

            const res = await postJson("{{ route('auth.member.register') }}", {
                name, phone, email, password, password_confirmation
            });

            btn.disabled = false;
            btn.innerHTML = origHtml;

            if (!res.ok) {
                let errMsg = res.data.message || 'Gagal mendaftarkan member.';
                if (res.data.errors) {
                    const firstKey = Object.keys(res.data.errors)[0];
                    if (firstKey && res.data.errors[firstKey][0]) {
                        errMsg = res.data.errors[firstKey][0];
                    }
                }
                if (errEl) {
                    errEl.textContent = '❌ ' + errMsg;
                    errEl.classList.remove('hidden');
                }
                return;
            }

            if (errEl) errEl.classList.add('hidden');
            window.APP_AUTH.memberName = res.data.member_name;
            activateMemberUI(res.data.member_name);
            if (typeof renderDateStrip === "function") renderDateStrip();
            if (typeof renderScheduleTable === "function") renderScheduleTable();
            closeUnifiedLoginModal();
            await showSyafeaAlert({
                type: 'success',
                title: 'Pendaftaran Member Berhasil',
                message: res.data.message || 'Akun Member Syafea Anda sudah aktif!'
            });
            if (window.location.pathname.includes('pemesanan')) {
                window.location.reload();
            }
        }

        function backToRoleSelect() {
            document.getElementById('loginStepSelectRole').classList.remove('hidden');
            document.getElementById('loginFormMember').classList.add('hidden');
            document.getElementById('loginFormAdmin').classList.add('hidden');
            document.getElementById('loginFormOwner').classList.add('hidden');
        }

        // Handle Login Member (Validasi Backend Laravel)
        async function handleUnifiedMemberSubmit(e) {
            e.preventDefault();
            const identity = document.getElementById('inputMemberName').value.trim();
            const password = document.getElementById('inputMemberPass').value;
            const errEl = document.getElementById('errorMemberMsg');

            const res = await postJson("{{ route('auth.member.login') }}", { identity, password });
            if (!res.ok) {
                if (errEl) {
                    errEl.textContent = '❌ ' + (res.data.message || 'Password member salah!');
                    errEl.classList.remove('hidden');
                }
                document.getElementById('inputMemberPass').value = '';
                document.getElementById('inputMemberPass').focus();
                return;
            }

            if (errEl) errEl.classList.add('hidden');
            window.APP_AUTH.memberName = res.data.member_name;
            activateMemberUI(res.data.member_name);
            if (typeof renderDateStrip === "function") {
                renderDateStrip();
            }
            if (typeof renderScheduleTable === "function") {
                renderScheduleTable();
            }
            closeUnifiedLoginModal();
            if (window.location.pathname.includes('pemesanan')) {
                window.location.reload();
            }
        }

        // Handle Login Admin (Validasi Backend Laravel)
        async function handleUnifiedAdminSubmit(e) {
            e.preventDefault();
            const staff_name = document.getElementById('inputAdminStaffName').value.trim();
            const username = document.getElementById('inputAdminUser').value.trim();
            const password = document.getElementById('inputAdminPass').value;
            const errEl = document.getElementById('errorAdminMsg');

            const res = await postJson("{{ route('auth.admin.login') }}", { staff_name, username, password });
            if (res.ok && res.data.redirect) {
                window.location.href = res.data.redirect;
            } else {
                if (errEl) {
                    errEl.textContent = '❌ ' + (res.data.message || 'Username atau password admin salah!');
                    errEl.classList.remove('hidden');
                }
                document.getElementById('inputAdminPass').value = '';
                document.getElementById('inputAdminPass').focus();
            }
        }

        // Handle Login Pemilik (Validasi Backend Laravel)
        async function handleUnifiedOwnerSubmit(e) {
            e.preventDefault();
            const username = document.getElementById('inputOwnerUser').value.trim();
            const password = document.getElementById('inputOwnerPass').value;
            const errEl = document.getElementById('errorOwnerMsg');

            const res = await postJson("{{ route('auth.owner.login') }}", { username, password });
            if (res.ok && res.data.redirect) {
                window.location.href = res.data.redirect;
            } else {
                if (errEl) {
                    errEl.textContent = '❌ ' + (res.data.message || 'Username atau password pemilik salah!');
                    errEl.classList.remove('hidden');
                }
                document.getElementById('inputOwnerPass').value = '';
                document.getElementById('inputOwnerPass').focus();
            }
        }

        function activateMemberUI(name) {
            const btnLogin = document.getElementById('btnUnifiedLogin');
            const badge = document.getElementById('memberProfileBadge');
            const nameDisplay = document.getElementById('memberNameDisplay');
            if (btnLogin) {
                btnLogin.style.display = 'none';
            }
            if (badge) {
                badge.classList.remove('hidden');
                badge.classList.add('flex');
            }
            if (nameDisplay) nameDisplay.innerText = name;

            const memberBanner = document.getElementById('memberWelcomeBanner');
            if (memberBanner) {
                memberBanner.classList.remove('hidden');
                memberBanner.classList.add('flex');
                const title = document.getElementById('memberWelcomeTitle');
                if (title) title.innerText = "Halo, " + name + " (Member Aktif)";
            }

            const scheduleCtrl = document.getElementById('memberScheduleControl');
            if (scheduleCtrl) scheduleCtrl.classList.remove('hidden');
        }

        function logoutMember() {
            openMemberLogoutModal();
        }

        function openMemberLogoutModal() {
            const modal = document.getElementById('memberLogoutModal');
            const passInput = document.getElementById('inputMemberLogoutPass');
            const errEl = document.getElementById('errorMemberLogoutMsg');
            if (errEl) errEl.classList.add('hidden');
            if (passInput) passInput.value = '';
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                if (passInput) passInput.focus();
            }
        }

        function closeMemberLogoutModal() {
            const modal = document.getElementById('memberLogoutModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        async function handleConfirmMemberLogout(e) {
            e.preventDefault();
            const password = document.getElementById('inputMemberLogoutPass').value;
            const errEl = document.getElementById('errorMemberLogoutMsg');

            const res = await postJson("{{ route('auth.member.logout') }}", { password });
            if (res.ok) {
                closeMemberLogoutModal();
                await showSyafeaAlert({
                    type: 'success',
                    title: 'Sesi Member Ditutup',
                    message: res.data.message || 'Berhasil keluar dari akun Member Syafea dengan aman.'
                });
                location.reload();
            } else {
                if (errEl) {
                    errEl.textContent = '❌ ' + (res.data.message || 'Password salah!');
                    errEl.classList.remove('hidden');
                }
                document.getElementById('inputMemberLogoutPass').value = '';
                document.getElementById('inputMemberLogoutPass').focus();
            }
        }

        function openHistoryModal() {
            const modal = document.getElementById('historyModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
            const inputEl = document.getElementById('historySearchInput');
            renderHistoryModal(inputEl ? inputEl.value.trim() : '');
        }
        function closeHistoryModal() {
            const modal = document.getElementById('historyModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
        function handleHistorySearch(e) {
            e.preventDefault();
            const q = document.getElementById('historySearchInput').value.trim();
            const resetBtn = document.getElementById('btnResetHistorySearch');
            if (resetBtn) resetBtn.classList.toggle('hidden', q === '');
            renderHistoryModal(q);
        }
        function resetHistorySearch() {
            const inputEl = document.getElementById('historySearchInput');
            const resetBtn = document.getElementById('btnResetHistorySearch');
            if (inputEl) inputEl.value = '';
            if (resetBtn) resetBtn.classList.add('hidden');
            renderHistoryModal('');
        }
        function openMemberLoginFromHistory() {
            closeHistoryModal();
            openUnifiedLoginModal();
            showLoginForm('member');
        }

        async function renderHistoryModal(searchQuery = '') {
            const tbody = document.getElementById('historyTableBody');
            const subtitle = document.getElementById('historySubtitle');

            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-6 text-center text-slate-400">
                        <i class="fa-solid fa-spinner fa-spin mr-1 text-tosca-600"></i> Memuat data riwayat dari database...
                    </td>
                </tr>
            `;

            try {
                const url = searchQuery
                    ? `{{ route('booking.history') }}?q=${encodeURIComponent(searchQuery)}`
                    : `{{ route('booking.history') }}`;
                const resp = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });
                const payload = await resp.json();
                const isMember = payload.member_name;
                const userHistory = payload.history || [];

                if (subtitle) {
                    if (searchQuery) {
                        subtitle.innerText = `Hasil pencarian untuk "${searchQuery}" • Cetak nota resmi hanya melalui Admin`;
                    } else {
                        subtitle.innerText = isMember 
                            ? `Daftar transaksi penyewaan milik: ${isMember} (Member) • Cetak nota resmi tersedia melalui Admin` 
                            : "Daftar transaksi Tamu • Login Member atau cari Kode (#GOR-...) untuk cek pesanan Member";
                    }
                }

                if (userHistory.length === 0) {
                    const emptyHtml = isMember || searchQuery
                        ? `Belum ada transaksi yang cocok ditemukan.`
                        : `Belum ada transaksi Tamu tercatat.<br><span class="text-[11px] not-italic text-slate-500 mt-1 block">Pemesanan Member hanya tampil setelah login Member atau dicari lewat kolom Kode/Nama/No. WA di atas.</span>
                           <button type="button" onclick="openMemberLoginFromHistory()" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-tosca-600 hover:bg-tosca-700 text-white text-[11px] font-bold not-italic transition-all">
                               <i class="fa-solid fa-user-check"></i> Login Member Sekarang
                           </button>`;
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="py-7 px-4 text-center text-slate-400 italic">
                                ${emptyHtml}
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = "";
                userHistory.forEach((item) => {
                    const isRejected = item.status && item.status.includes('Ditolak');
                    const isVerified = item.status && item.status.includes('Terverifikasi');
                    const statusClass = isRejected 
                        ? "bg-rose-50 text-rose-700 border border-rose-200" 
                        : (isVerified ? "bg-tosca-50 text-tosca-700 border border-tosca-200" : "bg-amber-50 text-amber-700 border border-amber-200");

                    const notaInfoHtml = isRejected ? `
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-[10px] font-semibold">
                            <i class="fa-solid fa-ban"></i> Dibatalkan
                        </span>
                    ` : (isVerified ? `
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-[10px] font-semibold" title="Nota resmi hanya dicetak oleh petugas admin">
                            <i class="fa-solid fa-user-shield text-cyan-600"></i> Via Admin (${item.verified_by || 'Petugas'})
                        </span>
                    ` : `
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-semibold">
                            <i class="fa-solid fa-clock"></i> Menunggu ACC
                        </span>
                    `);

                    tbody.innerHTML += `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-3.5">
                                <span class="font-bold text-navy-950">${item.code || item.id}</span>
                                <br><span class="text-[10px] text-slate-400">${item.date}</span>
                            </td>
                            <td class="py-3 px-3.5 text-slate-800 font-medium">${item.schedule}</td>
                            <td class="py-3 px-3.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-tosca-50 text-tosca-700 border border-tosca-200">${item.name || item.type}</span>
                            </td>
                            <td class="py-3 px-3.5 font-bold text-navy-950">${item.price}</td>
                            <td class="py-3 px-3.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold ${statusClass}">${item.status}</span>
                            </td>
                            <td class="py-3 px-3.5 text-center">
                                ${notaInfoHtml}
                            </td>
                        </tr>
                    `;
                });
            } catch (err) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-6 text-center text-rose-500">
                            Gagal memuat riwayat dari server. Silakan muat ulang halaman.
                        </td>
                    </tr>
                `;
            }
        }
    </script>

    @include('partials.ui-alert')
    @yield('scripts')
</body>
</html>
