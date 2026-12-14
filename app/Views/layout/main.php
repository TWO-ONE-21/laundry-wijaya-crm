<?php
$isLoggedIn = (bool) session('is_logged_in');
$role       = $isLoggedIn ? (string) (session('user_role') ?? 'customer') : 'guest';
$canUseCart = in_array($role, ['customer', 'guest'], true);
$cartSum    = $canUseCart ? cart_summary() : ['items' => [], 'count' => 0, 'subtotal' => 0];
$store      = store_profile_cached();
$appCfg     = [
    'isLoggedIn'   => $isLoggedIn,
    'canUseCart'   => $canUseCart,
    'baseUrl'      => rtrim(site_url('/'), '/'),
    'cartItems'    => $cartSum['items'],
    'cartCount'    => $cartSum['count'],
    'cartSubtotal' => $cartSum['subtotal'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <title><?= esc($title ?? $store['store_name']) ?></title>

    <script>
        (function () {
            const saved = localStorage.getItem('laundry_theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
            window.__lwToggleTheme = function () {
                const isDark = !document.documentElement.classList.contains('dark');
                document.documentElement.classList.toggle('dark', isDark);
                localStorage.setItem('laundry_theme', isDark ? 'dark' : 'light');
                if (window.$laundry) window.$laundry.darkMode = isDark;
                window.dispatchEvent(new CustomEvent('laundry-theme-changed', { detail: { dark: isDark } }));
            };
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/laundry-custom.css') ?>">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        ocean: {
                            50:  '#F2F7FB',
                            100: '#E2EFF8',
                            200: '#C5E0F3',
                            600: '#163856',
                            700: '#10283E',
                            800: '#0B1D2E',
                            900: '#081523',
                            950: '#06131F',
                        },
                        aqua: {
                            300: '#7DD3FC',
                            400: '#38BDF8',
                            500: '#0EA5E9',
                            600: '#0284C7',
                        },
                        mint: {
                            400: '#2DD4BF',
                            500: '#14B8A6',
                            600: '#0D9488',
                        }
                    }
                }
            }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="<?= base_url('assets/js/laundry-app.js') ?>"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data='laundryApp(<?= json_encode($appCfg, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
      x-init="init()"
      class="bg-ocean-50 text-slate-900 dark:bg-ocean-950 dark:text-slate-100 font-sans antialiased transition-colors duration-200 min-h-screen flex flex-col">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 lg:hidden no-print"></div>

    <div class="flex flex-1 min-h-screen">
        <?= $this->include('layout/sidebar') ?>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <?= $this->include('layout/navbar') ?>

            <!-- Flash Messages -->
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2 no-print">
                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2.5 shadow-xs">
                        <i class="bi bi-check-circle-fill text-emerald-600 dark:text-mint-400"></i>
                        <span><?= esc($msg) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($info = session()->getFlashdata('info')): ?>
                    <div class="rounded-xl bg-sky-50 dark:bg-sky-950/50 border border-sky-200 dark:border-sky-800 px-4 py-3 text-sm text-sky-800 dark:text-sky-200 flex items-center gap-2.5 shadow-xs">
                        <i class="bi bi-info-circle-fill text-aqua-600 dark:text-aqua-400"></i>
                        <span><?= esc($info) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($err = session()->getFlashdata('error')): ?>
                    <div class="rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 px-4 py-3 text-sm text-rose-800 dark:text-rose-200 flex items-center gap-2.5 shadow-xs">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 dark:text-rose-400"></i>
                        <span><?= esc($err) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <?= $this->renderSection('content') ?>
            </main>

            <?= $this->include('layout/footer') ?>
        </div>
    </div>

    <?php if ($canUseCart): ?>
        <!-- Slide-Over Cart Drawer -->
        <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50 flex justify-end no-print">
            <div @click="cartOpen = false" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
            <aside x-show="cartOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                   class="relative z-10 w-full max-w-md bg-white dark:bg-ocean-900 border-l border-slate-200 dark:border-ocean-700 h-full flex flex-col shadow-2xl">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-ocean-700 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-aqua-500/15 text-aqua-600 dark:text-aqua-400 flex items-center justify-center">
                            <i class="bi bi-bag-check-fill text-base"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold">Keranjang Cucian</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400" x-text="cartCount + ' layanan dipilih'"></p>
                        </div>
                    </div>
                    <button type="button" @click="cartOpen = false" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-ocean-800 text-slate-500">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <template x-if="cartItems.length === 0">
                        <div class="text-center py-14 space-y-3">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-ocean-50 dark:bg-ocean-800 text-aqua-500 flex items-center justify-center">
                                <i class="bi bi-basket2 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Keranjang cucian masih kosong</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Pilih layanan cuci kiloan, express, atau satuan terlebih dahulu.</p>
                        </div>
                    </template>

                    <template x-for="item in cartItems" :key="item.key">
                        <div class="rounded-2xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/80 dark:border-ocean-700 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-sm font-bold truncate" x-text="item.name"></div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" x-text="(item.fragrance || 'Standar') + (item.treatment ? ' • ' + item.treatment : '')"></div>
                                    <div x-show="item.notes" class="text-[11px] text-aqua-600 dark:text-aqua-400 mt-0.5" x-text="'Catatan: ' + item.notes"></div>
                                </div>
                                <button type="button" @click="removeCartItem(item.key)" class="text-slate-400 hover:text-rose-500 p-1" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-200/70 dark:border-ocean-700">
                                <div class="inline-flex items-center gap-1.5 bg-white dark:bg-ocean-900 rounded-xl border border-slate-200 dark:border-ocean-700 px-1.5 py-1">
                                    <button type="button"
                                            @click="updateCartQty(item.key, Math.max(0, Number(item.qty) - (item.unit_label === 'kg' ? 0.5 : 1)))"
                                            class="w-6 h-6 rounded-lg hover:bg-slate-100 dark:hover:bg-ocean-800 text-xs font-bold">-</button>
                                    <span class="px-2 text-xs font-extrabold" x-text="formatQty(item.qty, item.unit_label)"></span>
                                    <button type="button"
                                            @click="updateCartQty(item.key, Number(item.qty) + (item.unit_label === 'kg' ? 0.5 : 1))"
                                            class="w-6 h-6 rounded-lg hover:bg-slate-100 dark:hover:bg-ocean-800 text-xs font-bold">+</button>
                                </div>
                                <div class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400" x-text="formatRupiah(Number(item.qty) * Number(item.price))"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-4 border-t border-slate-200 dark:border-ocean-700 bg-ocean-50/70 dark:bg-ocean-950/60 space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-600 dark:text-slate-400 font-medium">Estimasi Subtotal</span>
                        <strong class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400" x-text="formatRupiah(cartSubtotal)"></strong>
                    </div>
                    <a href="<?= site_url('user/checkout') ?>"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-sm font-extrabold shadow-lg shadow-aqua-600/20 transition">
                        <i class="bi bi-arrow-right-circle"></i>
                        <span>Lanjut ke Checkout</span>
                    </a>
                </div>
            </aside>
        </div>
    <?php endif; ?>

    <!-- Global Lightbox Modal (Dokumentasi & Bukti Pembayaran) -->
    <div x-show="lightbox.open" x-cloak x-transition
         @keydown.escape.window="lightbox.open = false"
         class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4 no-print">
        <div @click.outside="lightbox.open = false"
             class="max-w-xl w-full rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 shadow-2xl overflow-hidden">
            <div class="px-5 py-3.5 bg-ocean-900 text-white flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm font-extrabold text-aqua-400 truncate" x-text="lightbox.title"></p>
                    <p class="text-xs text-slate-300 truncate" x-text="lightbox.subtitle"></p>
                </div>
                <button type="button" @click="lightbox.open = false" class="p-1.5 rounded-lg hover:bg-ocean-800 text-white">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="p-4 bg-ocean-50 dark:bg-ocean-950 flex flex-col items-center justify-center min-h-60">
                <template x-if="lightbox.imgUrl">
                    <img :src="lightbox.imgUrl" alt="Pratinjau Gambar" class="max-h-[65vh] w-auto rounded-xl border border-slate-200 dark:border-ocean-700 shadow">
                </template>
                <template x-if="!lightbox.imgUrl">
                    <div class="text-center py-8 space-y-2 text-slate-500 dark:text-slate-400">
                        <i class="bi bi-image text-4xl"></i>
                        <p class="text-sm font-semibold">Pelanggan belum mengunggah bukti pembayaran.</p>
                    </div>
                </template>
            </div>
            <div class="px-5 py-3 bg-white dark:bg-ocean-900 border-t border-slate-100 dark:border-ocean-800 flex items-center justify-between gap-2">
                <a x-show="lightbox.detailUrl" :href="lightbox.detailUrl"
                   class="text-xs font-bold text-aqua-600 dark:text-aqua-400 hover:underline">
                    Buka Detail Transaksi &rarr;
                </a>
                <button type="button" @click="lightbox.open = false"
                        class="ml-auto px-4 py-1.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Live Chat Widget untuk Guest & Customer (Poin 9) -->
    <?php if ($canUseCart): ?>
        <div x-data="{
                chatOpen: false,
                msgs: [],
                msgText: '',
                senderName: '<?= esc(session('user_name') ?? '', 'js') ?>',
                senderContact: '<?= esc(session('user_email') ?? '', 'js') ?>',
                sending: false,
                async loadChat() {
                    try {
                        const res = await fetch('<?= site_url('live-chat/poll') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const d = await res.json();
                        if (d.csrf_hash) syncCsrfTokens(d.csrf_hash);
                        if (d.ok && Array.isArray(d.messages)) this.msgs = d.messages;
                    } catch (e) {}
                },
                async sendChat() {
                    if (!this.msgText.trim() || this.sending) return;
                    this.sending = true;
                    try {
                        const csrf = getCsrfPair();
                        const body = new URLSearchParams();
                        body.append(csrf.name, csrf.hash);
                        body.append('message', this.msgText);
                        body.append('sender_name', this.senderName);
                        body.append('sender_contact', this.senderContact);
                        const res = await fetch('<?= site_url('live-chat/kirim') ?>', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: body.toString()
                        });
                        const d = await res.json();
                        if (d.csrf_hash) syncCsrfTokens(d.csrf_hash);
                        if (d.ok) {
                            this.msgText = '';
                            await this.loadChat();
                        }
                    } catch (e) {}
                    this.sending = false;
                }
             }"
             x-init="loadChat(); setInterval(() => { if (chatOpen) loadChat(); }, 7000)"
             class="fixed bottom-5 right-5 z-40 no-print">

            <button type="button" @click="chatOpen = !chatOpen; if (chatOpen) loadChat();"
                    class="inline-flex items-center gap-2 px-4 py-3 rounded-full bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-xs font-extrabold shadow-2xl shadow-aqua-600/35 transition">
                <i class="bi bi-chat-dots-fill text-base"></i>
                <span class="hidden sm:inline">Live Chat CS</span>
            </button>

            <div x-show="chatOpen" x-cloak x-transition
                 class="absolute bottom-14 right-0 w-80 sm:w-96 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 shadow-2xl overflow-hidden">
                <div class="px-4 py-3 bg-ocean-900 text-white flex items-center justify-between">
                    <div>
                        <div class="text-xs font-extrabold text-aqua-300">Live Chat Laundry Wijaya</div>
                        <div class="text-[10px] text-slate-300">Kami siap membantu kebutuhan laundry Anda</div>
                    </div>
                    <button type="button" @click="chatOpen = false" class="p-1 text-slate-300 hover:text-white"><i class="bi bi-x-lg"></i></button>
                </div>

                <div class="p-3 h-64 overflow-y-auto space-y-2 bg-ocean-50/70 dark:bg-ocean-950/60 text-xs">
                    <template x-if="msgs.length === 0">
                        <div class="text-center text-slate-400 py-10">Halo! Ada yang bisa kami bantu terkait layanan atau cucian Anda?</div>
                    </template>
                    <template x-for="m in msgs" :key="m.id">
                        <div class="flex flex-col" :class="m.direction === 'inbound' ? 'items-end' : 'items-start'">
                            <div class="max-w-[85%] rounded-2xl px-3 py-2"
                                 :class="m.direction === 'inbound' ? 'bg-aqua-600 text-white' : 'bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-slate-800 dark:text-slate-100'">
                                <div class="text-[10px] font-bold opacity-75" x-text="m.sender"></div>
                                <div x-text="m.message"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <form @submit.prevent="sendChat()" class="p-3 border-t border-slate-100 dark:border-ocean-800 space-y-2 bg-white dark:bg-ocean-900 text-xs">
                    <?php if (! $isLoggedIn): ?>
                        <div class="grid grid-cols-2 gap-1.5">
                            <input type="text" x-model="senderName" placeholder="Nama Anda" class="px-2.5 py-1.5 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                            <input type="text" x-model="senderContact" placeholder="WA / Email" class="px-2.5 py-1.5 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                        </div>
                    <?php endif; ?>
                    <div class="flex gap-1.5">
                        <input type="text" x-model="msgText" required placeholder="Ketik pesan ke CS..."
                               class="flex-1 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                        <button type="submit" :disabled="sending" class="px-3.5 py-2 rounded-xl bg-aqua-600 text-white font-extrabold">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Floating Toast Notification -->
    <div x-show="toast.show" x-cloak x-transition
         class="fixed bottom-5 left-5 z-50 max-w-sm rounded-2xl px-4 py-3 text-sm font-bold shadow-2xl flex items-center gap-2.5 border no-print"
         :class="toast.type === 'error'
            ? 'bg-rose-600 text-white border-rose-500'
            : 'bg-ocean-900 text-aqua-300 border-aqua-500/40'">
        <i class="bi" :class="toast.type === 'error' ? 'bi-x-circle-fill' : 'bi-check-circle-fill'"></i>
        <span x-text="toast.message"></span>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
