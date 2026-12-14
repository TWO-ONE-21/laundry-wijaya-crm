function syncCsrfTokens(newHash) {
    if (!newHash) return;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) meta.setAttribute('content', newHash);
    const csrfName = document.querySelector('meta[name="csrf-name"]')?.getAttribute('content');
    if (csrfName) {
        document.querySelectorAll('input[name="' + csrfName + '"]').forEach((el) => {
            el.value = newHash;
        });
    }
}

function getCsrfPair() {
    return {
        name: document.querySelector('meta[name="csrf-name"]')?.getAttribute('content') || 'csrf_test_name',
        hash: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
    };
}

function formatRupiah(num) {
    return 'Rp ' + Math.round(Number(num || 0)).toLocaleString('id-ID');
}

function formatQty(num, unit) {
    const val = Number(num || 0);
    const formatted = Number.isInteger(val) ? val.toString() : val.toFixed(2).replace(/\.?0+$/, '').replace('.', ',');
    return formatted + ' ' + (unit || 'kg');
}

function laundryApp(cfg) {
    return {
        darkMode: document.documentElement.classList.contains('dark'),
        sidebarOpen: false,
        cartOpen: false,
        notifOpen: false,
        isLoggedIn: Boolean(cfg.isLoggedIn),
        canUseCart: Boolean(cfg.canUseCart),
        baseUrl: (cfg.baseUrl || '').replace(/\/+$/, ''),
        cartItems: Array.isArray(cfg.cartItems) ? cfg.cartItems : [],
        cartCount: Number(cfg.cartCount || 0),
        cartSubtotal: Number(cfg.cartSubtotal || 0),
        unreadNotif: 0,
        notifItems: [],
        toast: { show: false, message: '', type: 'success', timer: null },
        lightbox: { open: false, imgUrl: '', title: '', subtitle: '', detailUrl: '' },

        init() {
            window.$laundry = this;
            if (this.isLoggedIn) {
                this.pollNotif();
                setInterval(() => this.pollNotif(), 15000);
            }

            document.addEventListener('click', (e) => {
                const copyBtn = e.target.closest('[data-copy-code]');
                if (copyBtn) {
                    this.copyText(copyBtn.getAttribute('data-copy-code') || '', copyBtn);
                    return;
                }

                const lbTrigger = e.target.closest('[data-lightbox-src]');
                if (lbTrigger) {
                    e.preventDefault();
                    this.openLightbox(
                        lbTrigger.getAttribute('data-lightbox-src') || '',
                        lbTrigger.getAttribute('data-lightbox-title') || 'Pratinjau Gambar',
                        lbTrigger.getAttribute('data-lightbox-subtitle') || '',
                        lbTrigger.getAttribute('data-lightbox-url') || ''
                    );
                }
            });
        },

        toggleTheme() {
            this.darkMode = !this.darkMode;
            document.documentElement.classList.toggle('dark', this.darkMode);
            localStorage.setItem('laundry_theme', this.darkMode ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('laundry-theme-changed', { detail: { dark: this.darkMode } }));
        },

        showToast(message, type = 'success') {
            if (this.toast.timer) clearTimeout(this.toast.timer);
            this.toast = {
                show: true,
                message,
                type,
                timer: setTimeout(() => { this.toast.show = false; }, 3200),
            };
        },

        async copyText(text, btnEl = null) {
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                this.showToast('Berhasil disalin: ' + text, 'success');
                if (btnEl) {
                    const prev = btnEl.innerHTML;
                    btnEl.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                    setTimeout(() => { btnEl.innerHTML = prev; }, 1400);
                }
            } catch (err) {
                this.showToast('Gagal menyalin otomatis, silakan salin manual.', 'error');
            }
        },

        openLightbox(imgUrl, title = 'Pratinjau Foto', subtitle = '', detailUrl = '') {
            this.lightbox = {
                open: true,
                imgUrl: imgUrl || '',
                title: title || 'Pratinjau Foto',
                subtitle: subtitle || '',
                detailUrl: detailUrl || '',
            };
        },

        async postAjax(path, paramsObj = {}) {
            const csrf = getCsrfPair();
            const body = new URLSearchParams();
            body.append(csrf.name, csrf.hash);
            Object.entries(paramsObj).forEach(([k, v]) => {
                if (v !== undefined && v !== null) body.append(k, String(v));
            });

            const res = await fetch(this.baseUrl + '/' + path.replace(/^\/+/, ''), {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: body.toString(),
            });
            const data = await res.json();
            if (data && data.csrf_hash) syncCsrfTokens(data.csrf_hash);
            return { ok: res.ok && data.ok, data };
        },

        applyCartPayload(data) {
            if (!data) return;
            if (Array.isArray(data.cart)) this.cartItems = data.cart;
            if (typeof data.count !== 'undefined') this.cartCount = Number(data.count);
            if (typeof data.subtotal !== 'undefined') this.cartSubtotal = Number(data.subtotal);
        },

        async updateCartQty(key, qty) {
            try {
                const { ok, data } = await this.postAjax('user/keranjang/update', { key, qty });
                if (ok) {
                    this.applyCartPayload(data);
                    this.showToast(data.message || 'Keranjang diperbarui.', 'success');
                } else {
                    this.showToast((data && data.message) || 'Gagal memperbarui keranjang.', 'error');
                }
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan.', 'error');
            }
        },

        async removeCartItem(key) {
            try {
                const { ok, data } = await this.postAjax('user/keranjang/hapus', { key });
                if (ok) {
                    this.applyCartPayload(data);
                    this.showToast(data.message || 'Item dihapus.', 'success');
                }
            } catch (e) {
                this.showToast('Gagal menghapus item.', 'error');
            }
        },

        async pollNotif() {
            try {
                const res = await fetch(this.baseUrl + '/notif/poll', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.csrf_hash) syncCsrfTokens(data.csrf_hash);
                if (data.ok) {
                    this.unreadNotif = Number(data.unread_count || 0);
                    this.notifItems  = Array.isArray(data.items) ? data.items : [];
                }
            } catch (e) {
                // Abaikan polling timeout sesaat
            }
        },

        async readNotif(item) {
            if (item && Number(item.is_read) === 0) {
                try {
                    const { ok, data } = await this.postAjax('notif/baca/' + item.id);
                    if (ok) {
                        item.is_read = 1;
                        this.unreadNotif = Number(data.unread_count || 0);
                    }
                } catch (e) {}
            }
            if (item && item.full_url) {
                window.location.href = item.full_url;
            }
        },

        async markAllNotifRead() {
            try {
                const { ok } = await this.postAjax('notif/baca-semua');
                if (ok) {
                    this.unreadNotif = 0;
                    this.notifItems = this.notifItems.map((it) => ({ ...it, is_read: 1 }));
                }
            } catch (e) {}
        },
    };
}
