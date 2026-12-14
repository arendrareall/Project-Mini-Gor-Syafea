<!-- CUSTOM MODERN NOTIFICATION & CONFIRMATION MODALS (PENGGANTI BROWSER ALERT/CONFIRM) -->
<div id="syafeaAlertModal" class="fixed inset-0 bg-navy-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-[9999] transition-opacity">
    <div id="syafeaAlertCard" class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full border border-slate-200 shadow-2xl relative text-center space-y-4 transform transition-all">
        <div id="syafeaAlertIconWrap" class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto shadow-sm border">
            <i id="syafeaAlertIcon" class="fa-solid fa-circle-check text-2xl"></i>
        </div>
        <div class="space-y-1.5">
            <h3 id="syafeaAlertTitle" class="text-base sm:text-lg font-black text-navy-950 tracking-tight">Berhasil</h3>
            <p id="syafeaAlertMessage" class="text-xs sm:text-[13px] text-slate-600 leading-relaxed whitespace-pre-line"></p>
        </div>
        <div id="syafeaAlertActions" class="flex items-center gap-2.5 pt-1">
            <button type="button" id="syafeaAlertCancelBtn" class="hidden w-1/2 py-2.5 px-4 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                Batal
            </button>
            <button type="button" id="syafeaAlertOkBtn" class="w-full py-2.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider text-white bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 hover:opacity-95 shadow-md shadow-tosca-500/25 transition-all">
                Oke, Mengerti
            </button>
        </div>
    </div>
</div>

<!-- FLOATING TOAST NOTIFICATION -->
<div id="syafeaToastContainer" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none max-w-xs w-full px-3 sm:px-0"></div>

<script>
    (function () {
        const themes = {
            success: {
                iconWrap: 'bg-gradient-to-tr from-tosca-50 to-emerald-100 border-tosca-200 text-tosca-600',
                icon: 'fa-solid fa-circle-check text-2xl',
                btn: 'bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 shadow-tosca-500/25',
                defaultTitle: 'Berhasil!'
            },
            error: {
                iconWrap: 'bg-gradient-to-tr from-rose-50 to-red-100 border-rose-200 text-rose-600',
                icon: 'fa-solid fa-circle-xmark text-2xl',
                btn: 'bg-gradient-to-r from-rose-600 to-red-600 shadow-rose-500/25',
                defaultTitle: 'Gagal / Ditolak'
            },
            warning: {
                iconWrap: 'bg-gradient-to-tr from-amber-50 to-orange-100 border-amber-200 text-amber-600',
                icon: 'fa-solid fa-triangle-exclamation text-2xl',
                btn: 'bg-gradient-to-r from-amber-500 to-orange-600 shadow-amber-500/25',
                defaultTitle: 'Perhatian'
            },
            lock: {
                iconWrap: 'bg-gradient-to-tr from-cyan-50 to-blue-100 border-cyan-200 text-cyan-600',
                icon: 'fa-solid fa-shield-halved text-2xl',
                btn: 'bg-gradient-to-r from-tosca-500 via-cyan-600 to-blue-600 shadow-cyan-500/25',
                defaultTitle: 'Konfirmasi Keamanan'
            }
        };

        window.showSyafeaAlert = function ({ type = 'success', title = null, message = '', okText = 'Oke, Mengerti' } = {}) {
            return new Promise((resolve) => {
                const modal = document.getElementById('syafeaAlertModal');
                const iconWrap = document.getElementById('syafeaAlertIconWrap');
                const iconEl = document.getElementById('syafeaAlertIcon');
                const titleEl = document.getElementById('syafeaAlertTitle');
                const msgEl = document.getElementById('syafeaAlertMessage');
                const okBtn = document.getElementById('syafeaAlertOkBtn');
                const cancelBtn = document.getElementById('syafeaAlertCancelBtn');

                const t = themes[type] || themes.success;
                iconWrap.className = `w-14 h-14 rounded-2xl flex items-center justify-center mx-auto shadow-sm border ${t.iconWrap}`;
                iconEl.className = t.icon;
                titleEl.textContent = title || t.defaultTitle;
                msgEl.textContent = message;

                cancelBtn.classList.add('hidden');
                okBtn.textContent = okText;
                okBtn.className = `w-full py-2.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-95 shadow-md transition-all ${t.btn}`;

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                const cleanup = () => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                    okBtn.removeEventListener('click', onOk);
                    resolve(true);
                };
                const onOk = () => cleanup();
                okBtn.addEventListener('click', onOk);
                okBtn.focus();
            });
        };

        window.showSyafeaConfirm = function ({ type = 'lock', title = 'Konfirmasi', message = '', okText = 'Ya, Lanjutkan', cancelText = 'Batal' } = {}) {
            return new Promise((resolve) => {
                const modal = document.getElementById('syafeaAlertModal');
                const iconWrap = document.getElementById('syafeaAlertIconWrap');
                const iconEl = document.getElementById('syafeaAlertIcon');
                const titleEl = document.getElementById('syafeaAlertTitle');
                const msgEl = document.getElementById('syafeaAlertMessage');
                const okBtn = document.getElementById('syafeaAlertOkBtn');
                const cancelBtn = document.getElementById('syafeaAlertCancelBtn');

                const t = themes[type] || themes.lock;
                iconWrap.className = `w-14 h-14 rounded-2xl flex items-center justify-center mx-auto shadow-sm border ${t.iconWrap}`;
                iconEl.className = t.icon;
                titleEl.textContent = title;
                msgEl.textContent = message;

                cancelBtn.classList.remove('hidden');
                cancelBtn.textContent = cancelText;
                okBtn.textContent = okText;
                okBtn.className = `w-1/2 py-2.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-95 shadow-md transition-all ${t.btn}`;

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                const cleanup = (result) => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                    okBtn.removeEventListener('click', onOk);
                    cancelBtn.removeEventListener('click', onCancel);
                    resolve(result);
                };
                const onOk = () => cleanup(true);
                const onCancel = () => cleanup(false);

                okBtn.addEventListener('click', onOk);
                cancelBtn.addEventListener('click', onCancel);
                okBtn.focus();
            });
        };

        window.showSyafeaToast = function (message, type = 'success') {
            const container = document.getElementById('syafeaToastContainer');
            if (!container) return;

            const colors = {
                success: 'bg-navy-950 text-white border-tosca-500/40',
                error: 'bg-rose-950 text-white border-rose-500/40',
                warning: 'bg-amber-950 text-white border-amber-500/40'
            };
            const icons = {
                success: 'fa-solid fa-circle-check text-tosca-400',
                error: 'fa-solid fa-circle-xmark text-rose-400',
                warning: 'fa-solid fa-triangle-exclamation text-amber-400'
            };

            const toast = document.createElement('div');
            toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-2xl border shadow-xl text-xs font-semibold transition-all duration-300 ${colors[type] || colors.success}`;
            toast.innerHTML = `<i class="${icons[type] || icons.success} text-sm"></i><span>${message}</span>`;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-6px)';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        };
    })();
</script>
