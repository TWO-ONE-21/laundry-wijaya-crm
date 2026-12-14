<?php

namespace App\Controllers;

use App\Libraries\AccountService;
use App\Libraries\AutomationService;
use App\Libraries\ComplaintService;
use App\Libraries\CustomerCrmService;
use App\Libraries\OmnichannelService;
use App\Libraries\PromotionCrudService;
use App\Libraries\ServiceCrudService;
use App\Models\ActivityLogModel;
use App\Models\CustomerCartModel;
use App\Models\InteractionModel;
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
        (new AutomationService())->runDailyAutomation(false);

        return view('admin/dashboard', array_merge([
            'title'      => 'Dashboard Operasional - Admin Laundry Wijaya',
            'pageTitle'  => 'Dashboard Operasional & Kasir',
            'indicators' => (new RfmAnalyticsModel())->getExecutiveIndicators(),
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
            (new CustomerCrmService())->syncAfterOrderEvent($uid, true);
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
            (new CustomerCrmService())->syncAfterOrderEvent($userId, $initialStatus === 'completed');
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
        $data = (new CustomerCrmService())->getCustomersPageData($this->request->getGet());

        return view('shared/customers_manage', array_merge($data, [
            'title'     => 'Data Pelanggan - Admin',
            'pageTitle' => 'Manajemen Data Pelanggan (Baru / Loyal / VIP)',
            'baseRoute' => 'admin',
        ]));
    }

    public function customerDetail(int $id)
    {
        $detail = (new CustomerCrmService())->getCustomerDetailData($id);
        if (! $detail) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        return view('shared/customer_detail', array_merge($detail, [
            'title'     => 'Detail Pelanggan - ' . $detail['customer']['name'],
            'pageTitle' => 'Profil 360° Pelanggan & Jejak Interaksi',
            'baseRoute' => 'admin',
            'channels'  => InteractionModel::CHANNELS,
            'intTypes'  => InteractionModel::TYPES,
        ]));
    }

    public function carts()
    {
        return view('shared/abandoned_carts', [
            'title'     => 'Data Keranjang - Admin',
            'pageTitle' => 'Keranjang Pelanggan Belum Checkout',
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
        $res = (new CustomerCrmService())->saveCustomer($this->request, null);
        return redirect()->to(site_url('admin/pelanggan'))->withInput()
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateCustomer(int $id)
    {
        $res = (new CustomerCrmService())->saveCustomer($this->request, $id);
        return redirect()->back()
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deleteCustomer(int $id)
    {
        $res = (new CustomerCrmService())->deleteCustomer($id);
        return redirect()->to(site_url('admin/pelanggan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function interactions()
    {
        $filters = [
            'channel' => trim((string) ($this->request->getGet('channel') ?? '')),
            'type'    => trim((string) ($this->request->getGet('type') ?? '')),
            'status'  => trim((string) ($this->request->getGet('status') ?? '')),
            'q'       => trim((string) ($this->request->getGet('q') ?? '')),
        ];

        return view('shared/interactions', [
            'title'        => 'Jejak Interaksi Pelanggan - Admin',
            'pageTitle'    => 'Manajemen Interaksi & Komunikasi Pelanggan',
            'baseRoute'    => 'admin',
            'interactions' => (new InteractionModel())->getList($filters, 120),
            'customers'    => (new UserModel())->getCustomers(),
            'channels'     => InteractionModel::CHANNELS,
            'intTypes'     => InteractionModel::TYPES,
            'statusMeta'   => InteractionModel::STATUS_META,
            'filters'      => $filters,
        ]);
    }

    public function addInteraction()
    {
        $res = (new CustomerCrmService())->recordInteraction($this->request, (int) session('user_id'));
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateInteractionStatus(int $id)
    {
        $res = (new CustomerCrmService())->updateInteractionStatus($id, (string) $this->request->getPost('status'));
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function pipeline()
    {
        $board = (new CustomerCrmService())->getPipelineBoardData($this->request->getGet('q'));

        return view('shared/pipeline', array_merge($board, [
            'title'     => 'Sales Pipeline - Admin',
            'pageTitle' => 'Sales Pipeline Pelanggan (Prospek → Loyal)',
            'baseRoute' => 'admin',
        ]));
    }

    public function movePipeline(int $id)
    {
        $res = (new CustomerCrmService())->movePipelineStage(
            $id,
            (string) $this->request->getPost('pipeline_stage'),
            $this->request->getPost('pipeline_notes')
        );
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function promotions()
    {
        $promoModel = new PromotionModel();

        return view('shared/promotions_manage', [
            'title'         => 'Kelola Promo & Voucher - Admin',
            'pageTitle'     => 'Kelola Promo & Voucher',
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

    public function activityLogs()
    {
        $data = (new ActivityLogModel())->buildFilterViewData($this->request->getGet());

        return view('shared/activity_logs', array_merge($data, [
            'title'     => 'Log Aktivitas Keamanan - Admin',
            'pageTitle' => 'Log Aktivitas & Audit Keamanan',
            'roleBase'  => 'admin',
        ]));
    }

    public function complaints()
    {
        $data = (new ComplaintService())->getManageListData($this->request->getGet());

        return view('shared/complaints_manage', array_merge($data, [
            'title'     => 'Manajemen Komplain - Admin',
            'pageTitle' => 'Tiket Komplain & Dukungan Pelanggan',
            'baseRoute' => 'admin',
        ]));
    }

    public function addComplaint()
    {
        $res = (new ComplaintService())->createCrossChannelTicket($this->request, (int) session('user_id'));
        return redirect()->to(site_url('admin/komplain'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function complaintDetail(int $id)
    {
        $data = (new ComplaintService())->getDetailViewData($id);
        if (! $data) {
            return redirect()->to(site_url('admin/komplain'))->with('error', 'Tiket komplain tidak ditemukan.');
        }

        return view('shared/complaint_detail', array_merge($data, [
            'title'     => 'Tiket ' . $data['ticket']['ticket_code'] . ' - Admin',
            'pageTitle' => 'Penanganan Tiket ' . $data['ticket']['ticket_code'],
            'baseRoute' => 'admin',
        ]));
    }

    public function replyComplaint(int $id)
    {
        $res = (new ComplaintService())->addReply(
            $id,
            (int) session('user_id'),
            'admin',
            (string) $this->request->getPost('message'),
            (string) ($this->request->getPost('channel') ?: 'web'),
            $this->request->getPost('next_status') ?: null
        );

        return redirect()->to(site_url('admin/komplain/' . $id))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateComplaintStatus(int $id)
    {
        $res = (new ComplaintService())->updateStatus(
            $id,
            (string) $this->request->getPost('status'),
            $this->request->getPost('assigned_to') ? (int) $this->request->getPost('assigned_to') : null,
            $this->request->getPost('priority') ?: null
        );

        return redirect()->to(site_url('admin/komplain/' . $id))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function mergeComplaint(int $id)
    {
        $res = (new ComplaintService())->mergeTickets(
            $id,
            (int) $this->request->getPost('target_complaint_id'),
            (int) session('user_id')
        );

        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function inbox()
    {
        $data = (new OmnichannelService())->getInboxPageData($this->request->getGet());
        return view('shared/omnichannel', array_merge($data, [
            'title'     => 'Omnichannel Inbox - Admin',
            'pageTitle' => 'Unified Omnichannel Inbox (Web / Live Chat / WA / Email / IG)',
            'baseRoute' => 'admin',
        ]));
    }

    public function saveInbox()
    {
        $res = (new OmnichannelService())->saveInboundOrReply($this->request, (int) session('user_id'));
        return redirect()->to(site_url('admin/inbox'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function convertInboxToComplaint(int $id)
    {
        $res = (new OmnichannelService())->convertToComplaint($id, (int) session('user_id'), 'admin');
        if (! empty($res['redirect'])) {
            return redirect()->to($res['redirect'])->with('success', $res['message']);
        }
        return redirect()->to(site_url('admin/inbox'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function automation()
    {
        $data = (new AutomationService())->getPageData($this->request->getGet('trigger'));
        return view('shared/automation', array_merge($data, [
            'title'     => 'Otomatisasi Email & Promo - Admin',
            'pageTitle' => 'Otomatisasi E-CRM (Ultah, Pasif 30 Hari & Pengingat Bayar)',
            'baseRoute' => 'admin',
        ]));
    }

    public function saveAutomationConfig()
    {
        $res = (new AutomationService())->saveConfig($this->request);
        return redirect()->to(site_url('admin/otomatisasi'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function runAutomation()
    {
        $res = (new AutomationService())->runDailyAutomation(true);
        return redirect()->to(site_url('admin/otomatisasi'))->with(
            'success',
            "Otomatisasi dijalankan: Ultah ({$res['birthday']}), Pasif ≥30 Hari ({$res['inactive_30d']}), Pengingat Bayar ({$res['payment_reminder']})."
        );
    }

    public function testAutomationEmail()
    {
        $res = (new AutomationService())->sendManualTest($this->request);
        return redirect()->to(site_url('admin/otomatisasi'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function quickWinBack(int $id)
    {
        $res = (new AutomationService())->sendQuickWinBack($id);
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
