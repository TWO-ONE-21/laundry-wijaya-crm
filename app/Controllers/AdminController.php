<?php

namespace App\Controllers;

use App\Libraries\AccountService;
use App\Libraries\PromotionCrudService;
use App\Libraries\ServiceCrudService;
use App\Models\CustomerCartModel;
use App\Models\NotificationModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderRatingModel;
use App\Models\PromotionModel;
use App\Models\RfmAnalyticsModel;
use App\Models\ServiceModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    private function getDashboardMetrics(): array
    {
        $db    = db_connect();
        $today = date('Y-m-d');

        $pendingCount = $db->table('orders')->where('status', 'pending')->countAllResults();
        $processCount = $db->table('orders')->whereIn('status', ['washing', 'drying', 'ironing'])->countAllResults();
        $readyCount   = $db->table('orders')->whereIn('status', ['ready_for_pickup', 'delivering'])->countAllResults();
        $todayAgg     = $db->table('orders')
            ->select('COUNT(id) AS cnt, COALESCE(SUM(total_amount), 0) AS rev')
            ->where('status', 'completed')
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRowArray();

        $orderModel  = new OrderModel();
        $ratingModel = new OrderRatingModel();

        return [
            'pendingCount'         => (int) $pendingCount,
            'processCount'         => (int) $processCount,
            'readyCount'           => (int) $readyCount,
            'todayOrders'          => (int) ($todayAgg['cnt'] ?? 0),
            'todayRevenue'         => (int) ($todayAgg['rev'] ?? 0),
            'activeCartCount'      => (new CustomerCartModel())->countActiveCarts(),
            'pendingPaymentProofs' => $orderModel->countPendingPaymentProofs(),
            'ratingSummary'        => $ratingModel->getStoreSummary(),
            'recentReviews'        => $ratingModel->getRecentReviews(5),
            'recentOrders'         => array_slice($orderModel->getOrdersWithDetails(), 0, 8),
        ];
    }

    public function dashboard()
    {
        return view('admin/dashboard', array_merge([
            'title'     => 'Dashboard Operasional - Admin Laundry Wijaya',
            'pageTitle' => 'Dashboard Operasional & Kasir',
        ], $this->getDashboardMetrics()));
    }

    public function dashboardData()
    {
        $m = $this->getDashboardMetrics();

        return $this->response->setJSON([
            'ok'                   => true,
            'pendingCount'         => $m['pendingCount'],
            'processCount'         => $m['processCount'],
            'readyCount'           => $m['readyCount'],
            'todayOrders'          => $m['todayOrders'],
            'todayRevenueFmt'      => rupiah($m['todayRevenue']),
            'activeCartCount'      => $m['activeCartCount'],
            'pendingPaymentProofs' => $m['pendingPaymentProofs'],
            'avgRatingFmt'         => number_format((float) $m['ratingSummary']['avg_rating'], 1, ',', '.'),
            'totalReviews'         => (int) $m['ratingSummary']['total_reviews'],
            'recent_orders_html'   => view('admin/_dashboard_recent_rows', ['recentOrders' => $m['recentOrders']]),
        ]);
    }

    public function orders()
    {
        $status     = (string) ($this->request->getGet('status') ?? 'all');
        $channel    = (string) ($this->request->getGet('channel') ?? 'all');
        $payment    = (string) ($this->request->getGet('payment') ?? 'all');
        $search     = (string) ($this->request->getGet('q') ?? '');
        $orderModel = new OrderModel();

        return view('admin/orders', [
            'title'                => 'Pesanan & Proses Cucian - Admin',
            'pageTitle'            => 'Verifikasi Pembayaran & Progres Cucian',
            'orders'               => $orderModel->getOrdersWithDetails([
                'status'  => $status,
                'channel' => $channel,
                'payment' => $payment,
                'search'  => $search,
            ]),
            'pendingPaymentProofs' => $orderModel->countPendingPaymentProofs(),
            'status'               => $status,
            'channel'              => $channel,
            'payment'              => $payment,
            'search'               => $search,
        ]);
    }

    public function ordersData()
    {
        $status     = (string) ($this->request->getGet('status') ?? 'all');
        $channel    = (string) ($this->request->getGet('channel') ?? 'all');
        $payment    = (string) ($this->request->getGet('payment') ?? 'all');
        $search     = (string) ($this->request->getGet('q') ?? '');
        $orderModel = new OrderModel();
        $orders     = $orderModel->getOrdersWithDetails([
            'status'  => $status,
            'channel' => $channel,
            'payment' => $payment,
            'search'  => $search,
        ]);

        return $this->response->setJSON([
            'ok'             => true,
            'pending_proofs' => $orderModel->countPendingPaymentProofs(),
            'rows_html'      => view('admin/_orders_rows', ['orders' => $orders]),
        ]);
    }

    public function orderDetail(int $id)
    {
        $order = (new OrderModel())->getOrderDetail($id);
        if (! $order) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('admin/order_detail', [
            'title'     => 'Detail Pesanan ' . $order['invoice_code'],
            'pageTitle' => 'Kelola Cucian ' . $order['invoice_code'],
            'order'     => $order,
            'store'     => store_profile_cached(),
            'rating'    => (new OrderRatingModel())->findByOrderId($id),
        ]);
    }

    public function updateOrderStatus(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getOrderDetail($id);
        if (! $order) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $nextStatus   = (string) $this->request->getPost('status');
        $trackingNote = trim((string) $this->request->getPost('tracking_note'));

        $allowed = [
            'pending'          => ['washing', 'cancelled'],
            'washing'          => ['drying', 'ironing', 'ready_for_pickup', 'delivering', 'cancelled'],
            'drying'           => ['ironing', 'ready_for_pickup', 'delivering', 'cancelled'],
            'ironing'          => ['ready_for_pickup', 'delivering', 'completed', 'cancelled'],
            'ready_for_pickup' => ['completed', 'cancelled'],
            'delivering'       => ['completed', 'cancelled'],
            'completed'        => [],
            'cancelled'        => [],
        ];

        if (! in_array($nextStatus, $allowed[$order['status']] ?? [], true)) {
            return redirect()->back()->with('error', 'Transisi status cucian tidak diizinkan.');
        }

        $defaultNote = match ($nextStatus) {
            'washing'          => 'Pembayaran/pesanan terkonfirmasi. Pakaian sedang dicuci (1 Mesin 1 Pelanggan).',
            'drying'           => 'Pakaian sedang dalam proses pengeringan mesin.',
            'ironing'          => 'Pakaian sedang disetrika uap rapi dan diberi parfum laundry.',
            'ready_for_pickup' => 'Cucian selesai wangi dan rapi! Silakan ambil di Outlet Laundry Wijaya.',
            'delivering'       => 'Kurir Laundry Wijaya sedang mengantar cucian ke alamat Anda.',
            'completed'        => $order['fulfillment_type'] === 'pickup'
                ? 'Cucian telah diambil pelanggan di outlet.'
                : 'Cucian telah diterima oleh pelanggan.',
            'cancelled'        => 'Pesanan dibatalkan oleh Admin.',
            default            => 'Menunggu konfirmasi Admin.',
        };

        $updateData = [
            'status'        => $nextStatus,
            'tracking_note' => $trackingNote !== '' ? $trackingNote : $defaultNote,
        ];

        $isPrepaidMethod = in_array($order['payment_method'], ['transfer', 'qris'], true);
        if (($order['payment_status'] ?? 'unpaid') !== 'paid' && ($nextStatus === 'completed' || ($isPrepaidMethod && $nextStatus === 'washing'))) {
            $updateData['payment_status'] = 'paid';
            $updateData['paid_at']        = date('Y-m-d H:i:s');
        }

        if ($nextStatus === 'completed') {
            $updateData['received_at'] = date('Y-m-d H:i:s');
        }

        $orderModel->update($id, $updateData);

        if ($nextStatus === 'completed' && ! empty($order['user_id'])) {
            $uid = (int) $order['user_id'];
            $rfm = (new RfmAnalyticsModel())->getCustomerRfmByUserId($uid);
            (new UserModel())->syncLoyaltyPoints($uid, (int) $rfm['points']);
        }

        if (! empty($order['user_id'])) {
            $statusLabel = OrderModel::STATUS_META[$nextStatus]['label'] ?? $nextStatus;
            $notifType   = $nextStatus === 'cancelled' ? 'warning' : 'success';
            $notifTitle  = $nextStatus === 'ready_for_pickup'
                ? 'Cucian Siap Diambil (' . $order['invoice_code'] . ')'
                : 'Update Cucian ' . $order['invoice_code'];
            (new NotificationModel())->pushForUser(
                (int) $order['user_id'],
                $notifTitle,
                'Status: ' . $statusLabel . '. ' . $updateData['tracking_note'],
                'user/pesanan/' . $id,
                $notifType
            );
        }

        return redirect()->back()->with('success', 'Status cucian ' . $order['invoice_code'] . ' berhasil diperbarui.');
    }

    public function pos()
    {
        return view('admin/pos', [
            'title'      => 'Kasir Langsung (POS) - Admin',
            'pageTitle'  => 'Kasir Langsung Laundry Wijaya',
            'services'   => (new ServiceModel())->getCatalog('all', null, true),
            'fragrances' => ServiceModel::FRAGRANCE_OPTIONS,
            'treatments' => ServiceModel::TREATMENT_OPTIONS,
            'customers'  => (new UserModel())->getCustomers(),
            'promos'     => (new PromotionModel())->getActivePromos(),
        ]);
    }

    public function processPos()
    {
        $serviceIds   = $this->request->getPost('service_id') ?? [];
        $quantities   = $this->request->getPost('qty') ?? [];
        $fragrances   = $this->request->getPost('fragrance') ?? [];
        $treatments   = $this->request->getPost('treatment') ?? [];
        $itemNotes    = $this->request->getPost('item_note') ?? [];
        $serviceModel = new ServiceModel();
        $selected     = [];

        foreach ($serviceIds as $idx => $sid) {
            $sid = (int) $sid;
            $qty = (float) str_replace(',', '.', (string) ($quantities[$idx] ?? '0'));
            if ($sid <= 0 || $qty <= 0) {
                continue;
            }
            $service = $serviceModel->find($sid);
            if (! $service || (int) $service['is_available'] !== 1) {
                continue;
            }
            $minQty = (float) ($service['min_qty'] ?? 1);
            if ($qty < $minQty) {
                return redirect()->back()->withInput()->with('error', "Minimal order layanan {$service['name']} adalah " . qty_fmt($minQty, $service['unit_label']) . '.');
            }
            $selected[] = [
                'service'   => $service,
                'qty'       => $qty,
                'fragrance' => trim((string) ($fragrances[$idx] ?? 'Reverie Night Lady')),
                'treatment' => trim((string) ($treatments[$idx] ?? 'Standar Liquid Deterjen')),
                'note'      => trim((string) ($itemNotes[$idx] ?? '')),
            ];
        }

        if (empty($selected)) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal 1 layanan laundry untuk diproses di kasir.');
        }

        $userId       = (int) $this->request->getPost('user_id');
        $walkInName   = trim((string) $this->request->getPost('customer_name'));
        $customerName = $walkInName !== '' ? $walkInName : 'Pelanggan Outlet';
        $segment      = 'non_member';
        $isNonMember  = true;

        if ($userId > 0) {
            $member = (new UserModel())->find($userId);
            if ($member) {
                $customerName = $member['name'];
                $memberRfm    = (new RfmAnalyticsModel())->getCustomerRfmByUserId($userId);
                $segment      = $memberRfm['segment_key'];
                $isNonMember  = ((int) $memberRfm['frequency'] === 0);
            } else {
                $userId = 0;
            }
        }

        $subtotal = 0;
        foreach ($selected as $row) {
            $subtotal += (int) round((int) $row['service']['price'] * $row['qty']);
        }

        $promoCode   = trim((string) $this->request->getPost('promo_code'));
        $promotionId = null;
        $discount    = 0;

        if ($promoCode !== '') {
            $check = (new PromotionModel())->validatePromoForCustomer($promoCode, $subtotal, $segment, null, $isNonMember);
            if (! $check['valid']) {
                return redirect()->back()->withInput()->with('error', $check['message']);
            }
            $promotionId = (int) $check['promotion']['id'];
            $discount    = (int) $check['discount'];
        }

        $orderModel    = new OrderModel();
        $itemModel     = new OrderItemModel();
        $nowStr        = date('Y-m-d H:i:s');
        $rawPay        = (string) $this->request->getPost('payment_method');
        $payMethod     = in_array($rawPay, ['cod', 'transfer', 'qris'], true) ? $rawPay : 'cod';
        $initialStatus = ((string) $this->request->getPost('initial_status') === 'completed') ? 'completed' : 'washing';
        $payDone       = ((string) $this->request->getPost('payment_status') === 'paid') || ($initialStatus === 'completed');

        $orderId = $orderModel->insert([
            'invoice_code'       => $orderModel->generateInvoiceCode(),
            'user_id'            => $userId > 0 ? $userId : null,
            'customer_name'      => $customerName,
            'promotion_id'       => $promotionId,
            'order_channel'      => 'walk_in',
            'fulfillment_type'   => 'pickup',
            'courier_service'    => null,
            'shipping_cost'      => 0,
            'shipping_address'   => 'Outlet Laundry Wijaya — Simpang Desa Gajah',
            'estimated_ready_at' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'tracking_note'      => $initialStatus === 'completed'
                ? 'Transaksi kasir langsung selesai diambil di outlet.'
                : 'Cucian masuk melalui kasir outlet dan sedang tahap pencucian.',
            'payment_method'     => $payMethod,
            'payment_status'     => $payDone ? 'paid' : 'unpaid',
            'transfer_bank'      => $payMethod === 'transfer' ? 'bca' : null,
            'payment_proof'      => null,
            'subtotal'           => $subtotal,
            'discount_amount'    => $discount,
            'total_amount'       => max(0, $subtotal - $discount),
            'status'             => $initialStatus,
            'paid_at'            => $payDone ? $nowStr : null,
            'received_at'        => $initialStatus === 'completed' ? $nowStr : null,
        ]);

        foreach ($selected as $row) {
            $srv = $row['service'];
            $itemModel->insert([
                'order_id'         => $orderId,
                'service_id'       => (int) $srv['id'],
                'quantity'         => number_format($row['qty'], 2, '.', ''),
                'unit_label'       => $srv['unit_label'],
                'unit_price'       => (int) $srv['price'],
                'item_subtotal'    => (int) round((int) $srv['price'] * $row['qty']),
                'fragrance_option' => $row['fragrance'],
                'extra_treatment'  => $row['treatment'],
                'notes'            => $row['note'] !== '' ? $row['note'] : 'Kasir Outlet',
            ]);
        }

        if ($userId > 0) {
            if ($initialStatus === 'completed') {
                $rfm = (new RfmAnalyticsModel())->getCustomerRfmByUserId($userId);
                (new UserModel())->syncLoyaltyPoints($userId, (int) $rfm['points']);
            }
            (new NotificationModel())->pushForUser(
                $userId,
                'Pesanan Kasir Outlet Dicatat',
                'Transaksi kasir outlet berhasil dicatat. Status saat ini: ' . (OrderModel::STATUS_META[$initialStatus]['label'] ?? $initialStatus),
                'user/pesanan/' . $orderId,
                'success'
            );
        }

        return redirect()->to(site_url('admin/transaksi/' . $orderId))
            ->with('success', 'Transaksi kasir berhasil dicatat! Silakan cetak nota atau pantau progres cucian.');
    }

    public function services()
    {
        $category = (string) ($this->request->getGet('kategori') ?? 'all');
        $keyword  = (string) ($this->request->getGet('q') ?? '');

        return view('shared/services_manage', [
            'title'      => 'Layanan & Tarif - Admin',
            'pageTitle'  => 'Kelola Layanan & Tarif Laundry',
            'services'   => (new ServiceModel())->getCatalog($category, $keyword, false),
            'categories' => ServiceModel::CATEGORY_LABELS,
            'category'   => $category,
            'keyword'    => $keyword,
            'actionBase' => 'admin/layanan',
        ]);
    }

    public function saveService()
    {
        $res = (new ServiceCrudService())->saveService($this->request);
        return redirect()->to(site_url('admin/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateService(int $id)
    {
        $res = (new ServiceCrudService())->saveService($this->request, $id);
        return redirect()->to(site_url('admin/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deleteService(int $id)
    {
        $res = (new ServiceCrudService())->deleteService($id);
        return redirect()->to(site_url('admin/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function customers()
    {
        return view('admin/customers', [
            'title'     => 'Data Pelanggan - Admin',
            'pageTitle' => 'Data Pelanggan & Member Laundry',
            'customers' => (new RfmAnalyticsModel())->getCustomerRfmList(),
        ]);
    }

    public function customerDetail(int $id)
    {
        $customer = (new UserModel())->where('role', 'customer')->find($id);
        if (! $customer) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        return view('shared/customer_detail', [
            'title'     => 'Detail Pelanggan - ' . $customer['name'],
            'pageTitle' => 'Detail Pelanggan & Bukti Pembayaran',
            'baseRoute' => 'admin',
            'customer'  => $customer,
            'rfm'       => (new RfmAnalyticsModel())->getCustomerRfmByUserId($id),
            'orders'    => (new OrderModel())->getCustomerOrders($id),
        ]);
    }

    public function carts()
    {
        return view('shared/abandoned_carts', [
            'title'     => 'Data Keranjang - Admin',
            'pageTitle' => 'Monitoring Keranjang Belum Checkout',
            'baseRoute' => 'admin',
            'carts'     => (new CustomerCartModel())->getActiveCartsWithCustomers(),
        ]);
    }

    public function cartsData()
    {
        $carts = (new CustomerCartModel())->getActiveCartsWithCustomers();
        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($carts),
            'carts' => $carts,
        ]);
    }

    public function addCustomer()
    {
        $res = (new AccountService())->saveAccount($this->request, null, false, false, false, 'user123', 'customer', true);
        if (! $res['ok']) {
            return redirect()->to(site_url('admin/pelanggan'))->withInput()->with('error', implode(' ', $res['errors']));
        }

        $customPass = trim((string) $this->request->getPost('password'));
        $msg        = $customPass !== ''
            ? 'Member pelanggan baru berhasil ditambahkan.'
            : 'Member pelanggan baru berhasil ditambahkan (kata sandi awal: user123).';

        return redirect()->to(site_url('admin/pelanggan'))
            ->with('success', $msg);
    }

    public function updateCustomer(int $id)
    {
        $customer = (new UserModel())->where('role', 'customer')->find($id);
        if (! $customer) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $res = (new AccountService())->saveAccount($this->request, $id);
        if (! $res['ok']) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', implode(' ', $res['errors']));
        }

        return redirect()->to(site_url('admin/pelanggan'))
            ->with('success', 'Data member ' . $res['user']['name'] . ' berhasil diperbarui.');
    }

    public function promotions()
    {
        $promoModel = new PromotionModel();

        return view('shared/promotions_manage', [
            'title'         => 'Kampanye & Promo - Admin',
            'pageTitle'     => 'Kelola Kampanye & Voucher Promo',
            'baseRoute'     => 'admin',
            'promotions'    => $promoModel->getPromoUsageStats(),
            'segmentLabels' => PromotionModel::SEGMENT_LABELS,
        ]);
    }

    public function savePromo()
    {
        $res = (new PromotionCrudService())->savePromo($this->request, null);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updatePromo(int $id)
    {
        $res = (new PromotionCrudService())->savePromo($this->request, $id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function togglePromo(int $id)
    {
        $res = (new PromotionCrudService())->togglePromo($id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deletePromo(int $id)
    {
        $res = (new PromotionCrudService())->deletePromo($id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function reviews()
    {
        $star          = $this->request->getGet('bintang');
        $starFilter    = ($star !== null && $star !== '') ? (int) $star : null;
        $onlyUnreplied = $this->request->getGet('belum_dibalas') === '1';
        $ratingModel   = new OrderRatingModel();

        return view('shared/reviews_index', [
            'title'         => 'Rating & Ulasan - Admin',
            'pageTitle'     => 'Rating & Ulasan Kepuasan Pelanggan',
            'baseRoute'     => 'admin',
            'listRoute'     => 'admin/ulasan',
            'canReply'      => true,
            'starFilter'    => $starFilter,
            'onlyUnreplied' => $onlyUnreplied,
            'ratingSummary' => $ratingModel->getStoreSummary(),
            'reviews'       => $ratingModel->getReviewsList($starFilter, $onlyUnreplied),
        ]);
    }

    public function replyReview(int $id)
    {
        $res = (new OrderRatingModel())->submitReplyWithNotification(
            $id,
            (int) session('user_id'),
            'admin',
            (string) $this->request->getPost('admin_reply')
        );

        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function printInvoice(int $id)
    {
        $order = (new OrderModel())->getOrderDetail($id);
        if (! $order) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Nota tidak ditemukan.');
        }

        return view('reports/print_invoice', [
            'title' => 'Nota ' . $order['invoice_code'],
            'order' => $order,
            'store' => store_profile_cached(),
        ]);
    }
}
