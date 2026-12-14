<?php

use App\Models\OrderModel;
use App\Models\StoreProfileModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('qty_fmt')) {
    function qty_fmt(int|float|string|null $qty, string $unit = 'kg'): string
    {
        $num = (float) ($qty ?? 0);
        $str = (fmod($num, 1.0) === 0.0) ? number_format($num, 0, ',', '.') : rtrim(rtrim(number_format($num, 2, ',', '.'), '0'), ',');
        return $str . ' ' . $unit;
    }
}

if (! function_exists('indo_date')) {
    function indo_date(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        if (! $ts) {
            return $datetime;
        }
        $months = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $date = date('d', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        return $withTime ? $date . ' ' . date('H:i', $ts) . ' WIB' : $date;
    }
}

if (! function_exists('role_home_url')) {
    function role_home_url(?string $role): string
    {
        return match ($role) {
            'owner'    => site_url('owner/dashboard'),
            'admin'    => site_url('admin/dashboard'),
            'cs'       => site_url('cs/dashboard'),
            'customer' => site_url('user/katalog'),
            default    => site_url('user/katalog'),
        };
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match ($role) {
            'owner'    => 'OWNER',
            'admin'    => 'ADMIN',
            'cs'       => 'CS / SALES',
            'customer' => 'MEMBER',
            default    => 'TAMU',
        };
    }
}

if (! function_exists('customer_category_badge')) {
    function customer_category_badge(?string $category): array
    {
        return match ($category) {
            'VIP'   => ['label' => 'VIP', 'badge' => 'warning'],
            'Loyal' => ['label' => 'Loyal', 'badge' => 'primary'],
            default => ['label' => 'Baru', 'badge' => 'info'],
        };
    }
}

if (! function_exists('pipeline_stage_meta')) {
    function pipeline_stage_meta(?string $stage): array
    {
        return match ($stage) {
            'negosiasi' => ['key' => 'negosiasi', 'label' => 'Negosiasi', 'badge' => 'warning', 'desc' => 'Sudah tanya layanan / minta penawaran'],
            'deal'      => ['key' => 'deal', 'label' => 'Deal', 'badge' => 'info', 'desc' => 'Sudah menyetujui & melakukan order'],
            'loyal'     => ['key' => 'loyal', 'label' => 'Loyal', 'badge' => 'success', 'desc' => 'Repeat order aktif / member tetap'],
            default     => ['key' => 'prospek', 'label' => 'Prospek', 'badge' => 'secondary', 'desc' => 'Lead / member baru terdaftar'],
        };
    }
}

if (! function_exists('store_profile_cached')) {
    function store_profile_cached(): array
    {
        static $cached = null;
        if ($cached === null) {
            $cached = (new StoreProfileModel())->getProfile();
        }
        return $cached;
    }
}

if (! function_exists('bank_options_list')) {
    function bank_options_list(): array
    {
        return (new StoreProfileModel())->getBankAccounts();
    }
}

if (! function_exists('transfer_bank_info')) {
    function transfer_bank_info(?string $bankKey): ?array
    {
        if (! $bankKey) {
            return null;
        }
        $banks = bank_options_list();
        return $banks[strtolower(trim($bankKey))] ?? null;
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): array
    {
        return OrderModel::STATUS_META[$status] ?? ['label' => ucfirst($status), 'badge' => 'secondary'];
    }
}

if (! function_exists('order_payment_badge')) {
    function order_payment_badge(array $order): array
    {
        $payStatus = $order['payment_status'] ?? 'unpaid';
        if ($payStatus === 'paid') {
            return ['label' => 'Lunas', 'badge' => 'success'];
        }
        $method   = $order['payment_method'] ?? 'cod';
        $hasProof = ! empty($order['payment_proof']);
        if (in_array($method, ['transfer', 'qris'], true)) {
            return $hasProof
                ? ['label' => 'Sudah Bayar (Cek Bukti)', 'badge' => 'info']
                : ['label' => 'Menunggu Bukti Bayar', 'badge' => 'warning'];
        }
        return ['label' => 'Belum Lunas (COD)', 'badge' => 'warning'];
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'transfer' => 'Transfer Bank',
            'qris'     => 'QRIS Statis',
            default    => 'Tunai / COD',
        };
    }
}

if (! function_exists('badge_classes')) {
    function badge_classes(string $tone): string
    {
        return match ($tone) {
            'success' => 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
            'mint'    => 'bg-teal-100 text-teal-700 border-teal-200 dark:bg-teal-950/60 dark:text-mint-400 dark:border-teal-800',
            'info'    => 'bg-sky-100 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-aqua-400 dark:border-sky-800',
            'primary' => 'bg-blue-100 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
            'warning' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            'danger'  => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
            default   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-ocean-800 dark:text-slate-300 dark:border-ocean-700',
        };
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $phone, string $message = ''): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($phone ?? ''));
        if ($digits === '') {
            return '#';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        $url = 'https://wa.me/' . $digits;
        if ($message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }
        return $url;
    }
}

if (! function_exists('cart_summary')) {
    function cart_summary(?array $cart = null): array
    {
        $cart     = $cart ?? (session()->get('cart') ?? []);
        $count    = 0;
        $subtotal = 0;
        foreach ($cart as $item) {
            $qty       = (float) ($item['qty'] ?? 0);
            $price     = (int) ($item['price'] ?? 0);
            $count    += 1;
            $subtotal += (int) round($qty * $price);
        }

        return [
            'items'    => array_values($cart),
            'count'    => $count,
            'subtotal' => $subtotal,
        ];
    }
}
