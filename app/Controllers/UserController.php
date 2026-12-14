<?php

namespace App\Controllers;

use App\Libraries\AccountService;
use App\Libraries\ComplaintService;
use App\Libraries\CustomerCrmService;
use App\Models\ComplaintModel;
use App\Models\ComplaintReplyModel;
use App\Models\CustomerCartModel;
use App\Models\NotificationModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderRatingModel;
use App\Models\PromotionModel;
use App\Models\RfmAnalyticsModel;
use App\Models\ServiceModel;
use App\Models\StoreProfileModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    public const COURIER_OPTIONS = [
        'reguler' => ['label' => 'Kurir Jemput-Antar Desa Gajah (1–2 Jam)', 'cost' => 5000],
        'express' => ['label' => 'Kurir Prioritas Express (30–45 Mnt)', 'cost' => 8000],
    ];

    public function catalog()
    {
        $category   = (string) ($this->request->getGet('kategori') ?? 'all');
        $keyword    = (string) ($this->request->getGet('q') ?? '');
        $isCustomer = (bool) session()->get('is_logged_in') && session()->get('user_role') === 'customer';
        $rfm        = $isCustomer
            ? (new RfmAnalyticsModel())->getCustomerRfmByUserId((int) session('user_id'))
            : null;
        $segmentKey          = $rfm['segment_key'] ?? 'all';
        $isNonMemberEligible = ! $isCustomer || ((int) ($rfm['frequency'] ?? 0) === 0);
        $ratingModel         = new OrderRatingModel();
        $store               = store_profile_cached();

        return view('user/catalog', [
            'title'          => 'Katalog Layanan - ' . $store['store_name'],
            'pageTitle'      => 'Katalog Layanan & Pesan Laundry Online',
            'store'          => $store,
            'services'       => (new ServiceModel())->getCatalog($category, $keyword, true),
            'categories'     => ServiceModel::CATEGORY_LABELS,
            'fragrances'     => ServiceModel::FRAGRANCE_OPTIONS,
            'treatments'     => ServiceModel::TREATMENT_OPTIONS,
            'category'       => $category,
            'keyword'        => $keyword,
            'rfm'            => $rfm,
            'promos'         => (new PromotionModel())->getEligiblePromosForSegment($segmentKey, null, $isNonMemberEligible),
            'cart'           => session()->get('cart') ?? [],
            'ratingSummary'  => $ratingModel->getStoreSummary(),
            'serviceRatings' => $ratingModel->getServiceRatingStats(),
        ]);
    }

    public function addToCart()
    {
        $serviceId = (int) $this->request->getPost('service_id');
        $rawQty    = str_replace(',', '.', (string) ($this->request->getPost('qty') ?? '1'));
        $qty       = (float) $rawQty;
        $fragrance = trim((string) ($this->request->getPost('fragrance') ?? 'Reverie Night Lady'));
        $treatment = trim((string) ($this->request->getPost('treatment') ?? 'Standar Liquid Deterjen'));
        $extraNote = trim((string) ($this->request->getPost('notes') ?? ''));

        $service = (new ServiceModel())->find($serviceId);
        if (! $service || (int) $service['is_available'] !== 1) {
            return $this->respondCartMutation(false, 'Layanan tidak tersedia.', null, 404);
        }

        $minQty = (float) ($service['min_qty'] ?? 1);
        if ($qty < $minQty) {
            $qty = $minQty;
        }
        if ($service['unit_label'] === 'pcs') {
            $qty = (float) max(1, (int) round($qty));
        } else {
            $qty = round($qty * 2) / 2; // kelipatan 0.5 kg
        }

        if ((int) $service['allow_fragrance_choice'] !== 1) {
            $fragrance = 'Standar Outlet';
        }

        $cart = session()->get('cart') ?? [];
        $key  = md5($serviceId . '|' . $fragrance . '|' . $treatment . '|' . $extraNote);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = round((float) $cart[$key]['qty'] + $qty, 2);
        } else {
            $cart[$key] = [
                'key'        => $key,
                'service_id' => $serviceId,
                'name'       => $service['name'],
                'price'      => (int) $service['price'],
                'unit_label' => $service['unit_label'],
                'min_qty'    => $minQty,
                'duration'   => $service['estimated_duration'],
                'image_path' => $service['image_path'],
                'qty'        => $qty,
                'fragrance'  => $fragrance,
                'treatment'  => $treatment,
                'notes'      => $extraNote,
            ];
        }

        session()->set('cart', $cart);
        return $this->respondCartMutation(true, $service['name'] . ' ditambahkan ke keranjang.', $key);
    }

    public function updateCart()
    {
        $key    = (string) $this->request->getPost('key');
        $rawQty = str_replace(',', '.', (string) $this->request->getPost('qty'));
        $qty    = (float) $rawQty;
        $cart   = session()->get('cart') ?? [];

        if (! isset($cart[$key])) {
            return $this->respondCartMutation(false, 'Item tidak ditemukan di keranjang.', null, 404);
        }

        if ($qty <= 0) {
            $removedName = $cart[$key]['name'] ?? 'Item';
            unset($cart[$key]);
            session()->set('cart', $cart);
            return $this->respondCartMutation(true, $removedName . ' dihapus dari keranjang.');
        }

        $minQty = (float) ($cart[$key]['min_qty'] ?? 1);
        if ($qty < $minQty) {
            return $this->respondCartMutation(
                false,
                'Minimal order layanan ini adalah ' . qty_fmt($minQty, $cart[$key]['unit_label'] ?? 'kg') . '.',
                $key,
                422
            );
        }

        $cart[$key]['qty'] = ($cart[$key]['unit_label'] ?? 'kg') === 'pcs'
            ? (float) max(1, (int) round($qty))
            : round($qty * 2) / 2;

        session()->set('cart', $cart);
        return $this->respondCartMutation(true, 'Keranjang diperbarui.', $key);
    }

    public function removeCart()
    {
        $key  = (string) $this->request->getPost('key');
        $cart = session()->get('cart') ?? [];
        unset($cart[$key]);
        session()->set('cart', $cart);

        return $this->respondCartMutation(true, 'Layanan dihapus dari keranjang.');
    }

    public function clearCart()
    {
        session()->remove('cart');
        return $this->respondCartMutation(true, 'Keranjang dikosongkan.', null, 200, site_url('user/katalog'));
    }

    private function respondCartMutation(
        bool $ok,
        string $message,
        ?string $addedKey = null,
        int $statusCode = 200,
        ?string $redirectUrl = null
    ) {
        if ($ok && session('is_logged_in') && session('user_role') === 'customer') {
            (new CustomerCartModel())->syncUserCart((int) session('user_id'), session()->get('cart') ?? []);
        }

        $wantsJson = $this->request->isAJAX()
            || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json');

        if ($wantsJson) {
            $summary = cart_summary();
            return $this->response->setStatusCode($statusCode)->setJSON([
                'ok'        => $ok,
                'message'   => $message,
                'cart'      => $summary['items'],
                'count'     => $summary['count'],
                'subtotal'  => $summary['subtotal'],
                'added_key' => $addedKey,
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $target = $redirectUrl ? redirect()->to($redirectUrl) : redirect()->back();
        return $target->with($ok ? 'success' : 'error', $message);
    }

    public function checkout()
    {
        $cart     = session()->get('cart') ?? [];
        $userId   = (int) session('user_id');
        $rfm      = (new RfmAnalyticsModel())->getCustomerRfmByUserId($userId);
        $summary  = cart_summary($cart);
        $subtotal = $summary['subtotal'];
        $store    = (new StoreProfileModel())->getProfile();

        return view('user/checkout', [
            'title'          => 'Keranjang & Checkout - ' . $store['store_name'],
            'pageTitle'      => 'Keranjang & Checkout Laundry',
            'cart'           => $cart,
            'subtotal'       => $subtotal,
            'user'           => (new UserModel())->find($userId),
            'rfm'            => $rfm,
            'promos'         => (new PromotionModel())->getEligiblePromosForSegment($rfm['segment_key'], null, (int) $rfm['frequency'] === 0),
            'store'          => $store,
            'courierOptions' => self::COURIER_OPTIONS,
            'bankOptions'    => bank_options_list(),
        ]);
    }

    public function checkPromo()
    {
        $code     = (string) $this->request->getPost('promo_code');
        $subtotal = (int) $this->request->getPost('subtotal');
        $rfm      = (new RfmAnalyticsModel())->getCustomerRfmByUserId((int) session('user_id'));
        $res      = (new PromotionModel())->validatePromoForCustomer($code, $subtotal, $rfm['segment_key'], null, (int) $rfm['frequency'] === 0);

        return $this->response->setJSON([
            'valid'     => $res['valid'],
            'message'   => $res['message'],
            'discount'  => $res['discount'],
            'code'      => $res['promotion']['code'] ?? '',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function processCheckout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to(site_url('user/katalog'))->with('error', 'Keranjang layanan Anda masih kosong.');
        }

        $userId          = (int) session('user_id');
        $user            = (new UserModel())->find($userId);
        $fulfillmentType = ((string) $this->request->getPost('fulfillment_type') === 'delivery') ? 'delivery' : 'pickup';
        $courierKey      = (string) ($this->request->getPost('courier_key') ?? 'reguler');
        $rawPay          = (string) $this->request->getPost('payment_method');
        $paymentMethod   = in_array($rawPay, ['cod', 'transfer', 'qris'], true) ? $rawPay : 'cod';
        $shippingAddress = trim((string) $this->request->getPost('shipping_address'));

        if ($fulfillmentType === 'delivery' && $shippingAddress === '') {
            $shippingAddress = (string) ($user['address'] ?? '');
            if ($shippingAddress === '') {
                return redirect()->back()->withInput()->with('error', 'Alamat jemput-antar wajib diisi untuk layanan kurir lokal.');
            }
        }

        $serviceModel = new ServiceModel();
        $subtotal     = 0;
        $validated    = [];
        foreach ($cart as $item) {
            $service = $serviceModel->find((int) $item['service_id']);
            if (! $service || (int) $service['is_available'] !== 1) {
                return redirect()->back()->with('error', 'Layanan ' . $item['name'] . ' saat ini sedang tidak tersedia.');
            }
            $qty = max((float) $service['min_qty'], (float) $item['qty']);
            $lineSubtotal = (int) round((int) $service['price'] * $qty);
            $subtotal += $lineSubtotal;
            $validated[] = [
                'service'  => $service,
                'qty'      => $qty,
                'subtotal' => $lineSubtotal,
                'item'     => $item,
            ];
        }

        $shippingCost   = 0;
        $courierService = null;
        if ($fulfillmentType === 'delivery') {
            $opt            = self::COURIER_OPTIONS[$courierKey] ?? self::COURIER_OPTIONS['reguler'];
            $shippingCost   = $opt['cost'];
            $courierService = $opt['label'];
        }

        $promoCode   = trim((string) $this->request->getPost('promo_code'));
        $promotionId = null;
        $discount    = 0;
        if ($promoCode !== '') {
            $rfm   = (new RfmAnalyticsModel())->getCustomerRfmByUserId($userId);
            $check = (new PromotionModel())->validatePromoForCustomer($promoCode, $subtotal, $rfm['segment_key'], null, (int) $rfm['frequency'] === 0);
            if (! $check['valid']) {
                return redirect()->back()->withInput()->with('error', $check['message']);
            }
            $promotionId = (int) $check['promotion']['id'];
            $discount    = (int) $check['discount'];
        }

        $orderModel   = new OrderModel();
        $itemModel    = new OrderItemModel();
        $invoiceCode  = $orderModel->generateInvoiceCode();
        $banks        = bank_options_list();
        $transferBank = null;
        $paymentProof = null;

        if ($paymentMethod === 'transfer') {
            $rawBank      = strtolower(trim((string) ($this->request->getPost('transfer_bank') ?? 'bca')));
            $transferBank = isset($banks[$rawBank]) ? $rawBank : array_key_first($banks);
        }

        if (in_array($paymentMethod, ['transfer', 'qris'], true)) {
            $proofRes = $this->saveUploadedPaymentProof(false);
            if (! $proofRes['ok']) {
                return redirect()->back()->withInput()->with('error', $proofRes['error']);
            }
            $paymentProof = $proofRes['path'];
        }

        $bankName = $transferBank !== null ? ($banks[$transferBank]['name'] ?? 'Bank Tujuan') : '';
        $trackingNote = match (true) {
            $paymentMethod === 'qris' && $paymentProof !== null     => 'Bukti pembayaran QRIS Statis telah diunggah, menunggu verifikasi Admin.',
            $paymentMethod === 'qris'                               => 'Menunggu pembayaran melalui QRIS Statis Laundry Wijaya dan unggah bukti bayar.',
            $paymentMethod === 'transfer' && $paymentProof !== null => "Bukti transfer ke {$bankName} telah diunggah, menunggu verifikasi Admin.",
            $paymentMethod === 'transfer'                           => "Menunggu transfer ke {$bankName} dan unggah bukti transfer.",
            default                                                 => 'Pesanan laundry baru masuk, menunggu konfirmasi Admin.',
        };

        $totalAmount = max(0, $subtotal - $discount) + $shippingCost;

        $orderId = $orderModel->insert([
            'invoice_code'       => $invoiceCode,
            'user_id'            => $userId,
            'customer_name'      => $user['name'] ?? session('user_name'),
            'promotion_id'       => $promotionId,
            'order_channel'      => 'online',
            'fulfillment_type'   => $fulfillmentType,
            'courier_service'    => $courierService,
            'shipping_cost'      => $shippingCost,
            'shipping_address'   => $fulfillmentType === 'pickup' ? 'Antar & ambil langsung di Outlet Laundry Wijaya' : $shippingAddress,
            'estimated_ready_at' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'tracking_note'      => $trackingNote,
            'payment_method'     => $paymentMethod,
            'payment_status'     => 'unpaid',
            'transfer_bank'      => $transferBank,
            'payment_proof'      => $paymentProof,
            'subtotal'           => $subtotal,
            'discount_amount'    => $discount,
            'total_amount'       => $totalAmount,
            'status'             => 'pending',
        ]);

        foreach ($validated as $row) {
            $srv = $row['service'];
            $it  = $row['item'];
            $itemModel->insert([
                'order_id'         => $orderId,
                'service_id'       => (int) $srv['id'],
                'quantity'         => number_format($row['qty'], 2, '.', ''),
                'unit_label'       => $srv['unit_label'],
                'unit_price'       => (int) $srv['price'],
                'item_subtotal'    => $row['subtotal'],
                'fragrance_option' => $it['fragrance'] ?? 'Reverie Night Lady',
                'extra_treatment'  => $it['treatment'] ?? 'Standar Liquid Deterjen',
                'notes'            => $it['notes'] ?? '',
            ]);
        }

        session()->remove('cart');
        if ($userId > 0) {
            (new CustomerCartModel())->clearUserCart($userId);
            (new CustomerCrmService())->syncAfterOrderEvent($userId, false);
        }

        $notif      = new NotificationModel();
        $custLabel  = $user['name'] ?? session('user_name') ?? 'Pelanggan';
        $totalFmt   = rupiah($totalAmount);
        $notifTitle = ($paymentProof !== null)
            ? 'Pesanan + Bukti Bayar Baru'
            : 'Pesanan Laundry Baru ' . $invoiceCode;
        $notifMsg   = $custLabel . ' memesan layanan laundry ' . $invoiceCode . ' (' . $totalFmt . ').';
        $notif->pushForRole('admin', $notifTitle, $notifMsg, 'admin/transaksi/' . $orderId, ($paymentProof !== null) ? 'warning' : 'info');
        $notif->pushForRole('owner', $notifTitle, $notifMsg, 'owner/transaksi/' . $orderId, 'info');
        $notif->pushForUser($userId, 'Pesanan ' . $invoiceCode . ' Berhasil Dibuat', $trackingNote, 'user/pesanan/' . $orderId, 'success');

        $successMsg = match (true) {
            $paymentMethod === 'qris' && $paymentProof === null     => 'Pesanan dibuat! Silakan pindai QRIS Statis Laundry Wijaya di bawah lalu unggah bukti bayar.',
            $paymentMethod === 'transfer' && $paymentProof === null => "Pesanan dibuat! Silakan transfer ke {$bankName} di bawah lalu unggah bukti transfer.",
            $paymentProof !== null                                  => 'Pesanan dan bukti pembayaran berhasil dikirim! Admin akan segera memverifikasi.',
            default                                                 => 'Pesanan berhasil dibuat! Silakan pantau tahapan pencucian Anda.',
        };

        return redirect()->to(site_url('user/pesanan/' . $orderId))
            ->with('success', $successMsg);
    }

    public function uploadPaymentProof(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);

        if (! $order || (int) $order['user_id'] !== (int) session('user_id')) {
            return redirect()->to(site_url('user/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['payment_method'], ['transfer', 'qris'], true) || $order['status'] === 'cancelled' || ($order['payment_status'] ?? 'unpaid') === 'paid') {
            return redirect()->back()->with('error', 'Pesanan ini tidak memerlukan unggah bukti pembayaran.');
        }

        $proofRes = $this->saveUploadedPaymentProof(true);
        if (! $proofRes['ok']) {
            return redirect()->back()->with('error', $proofRes['error']);
        }

        $methodLabel = $order['payment_method'] === 'qris'
            ? 'QRIS Statis'
            : (transfer_bank_info($order['transfer_bank'] ?? null)['name'] ?? 'Transfer Bank');

        $orderModel->update($id, [
            'payment_proof' => $proofRes['path'],
            'tracking_note' => "Bukti pembayaran via {$methodLabel} telah diunggah pelanggan, menunggu verifikasi Admin.",
        ]);

        $notif = new NotificationModel();
        $msg   = "Pelanggan mengunggah bukti bayar ({$methodLabel}) untuk faktur " . $order['invoice_code'] . '.';
        $notif->pushForRole('admin', 'Bukti Pembayaran Masuk', $msg, 'admin/transaksi/' . $id, 'warning');
        $notif->pushForRole('owner', 'Bukti Pembayaran Masuk', $msg, 'owner/transaksi/' . $id, 'info');
        $notif->pushForUser((int) session('user_id'), 'Bukti Pembayaran Terkirim', 'Bukti bayar untuk ' . $order['invoice_code'] . ' sedang dicek Admin.', 'user/pesanan/' . $id, 'success');

        return redirect()->to(site_url('user/pesanan/' . $id))
            ->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan segera memverifikasi.');
    }

    /**
     * @return array{ok: bool, path: ?string, error: ?string}
     */
    private function saveUploadedPaymentProof(bool $required): array
    {
        $file = $this->request->getFile('payment_proof');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $required
                ? ['ok' => false, 'path' => null, 'error' => 'Pilih file bukti pembayaran terlebih dahulu (JPG/PNG/WEBP/PDF).']
                : ['ok' => true, 'path' => null, 'error' => null];
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'path' => null, 'error' => 'Gagal mengunggah file bukti pembayaran.'];
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            return ['ok' => false, 'path' => null, 'error' => 'Bukti pembayaran harus berupa gambar JPG/PNG/WEBP atau PDF.'];
        }

        $targetDir = FCPATH . 'uploads/payments';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        return ['ok' => true, 'path' => 'uploads/payments/' . $newName, 'error' => null];
    }

    public function orders()
    {
        $userId = (int) session('user_id');
        $store  = store_profile_cached();
        return view('user/orders', [
            'title'      => 'Pesanan Saya - ' . $store['store_name'],
            'pageTitle'  => 'Pesanan Saya & Pelacakan Cucian',
            'orders'     => (new OrderModel())->getCustomerOrders($userId),
            'ratingsMap' => $this->getUserRatingsMap($userId),
        ]);
    }

    public function ordersData()
    {
        $userId = (int) session('user_id');
        $orders = (new OrderModel())->getCustomerOrders($userId);

        return $this->response->setJSON([
            'ok'        => true,
            'count'     => count($orders),
            'rows_html' => view('user/_orders_rows', [
                'orders'     => $orders,
                'ratingsMap' => $this->getUserRatingsMap($userId),
            ]),
        ]);
    }

    private function getUserRatingsMap(int $userId): array
    {
        $ratingModel = new OrderRatingModel();
        $ratingModel->ensureTable();
        $map = [];
        foreach ($ratingModel->where('user_id', $userId)->findAll() as $r) {
            $map[(int) $r['order_id']] = $r;
        }
        return $map;
    }

    public function orderStatusData(int $id)
    {
        $userId = (int) session('user_id');
        $order  = (new OrderModel())->getOrderDetail($id);
        if (! $order || (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false]);
        }

        $rating = (new OrderRatingModel())->findByOrderId($id);
        $st     = order_status_badge($order['status']);
        $pst    = order_payment_badge($order);

        return $this->response->setJSON([
            'ok'            => true,
            'status'        => $order['status'],
            'status_label'  => $st['label'],
            'status_badge'  => $st['badge'],
            'payment_label' => $pst['label'],
            'payment_badge' => $pst['badge'],
            'tracking_html' => view('user/_order_tracking_panel', ['order' => $order]),
            'admin_reply'   => $rating['admin_reply'] ?? '',
            'replied_role'  => $rating['replied_role'] ?? '',
            'replier_name'  => $rating['replier_name'] ?? '',
        ]);
    }

    public function orderDetail(int $id)
    {
        $order = (new OrderModel())->getOrderDetail($id);
        if (! $order || (int) $order['user_id'] !== (int) session('user_id')) {
            return redirect()->to(site_url('user/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('user/order_detail', [
            'title'     => 'Lacak Cucian ' . $order['invoice_code'],
            'pageTitle' => 'Detail & Pelacakan Cucian',
            'order'     => $order,
            'store'     => store_profile_cached(),
            'rating'    => (new OrderRatingModel())->findByOrderId($id),
        ]);
    }

    public function submitRating(int $id)
    {
        $userId = (int) session('user_id');
        $order  = (new OrderModel())->find($id);
        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to(site_url('user/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'completed') {
            return redirect()->back()->with('error', 'Rating hanya dapat diberikan setelah cucian selesai diterima.');
        }

        $ratingModel = new OrderRatingModel();
        if ($ratingModel->findByOrderId($id) !== null) {
            return redirect()->back()->with('info', 'Anda sudah memberikan penilaian untuk pesanan ini.');
        }

        $stars  = (int) $this->request->getPost('rating');
        $review = trim((string) $this->request->getPost('review_text'));
        if ($stars < 1 || $stars > 5) {
            return redirect()->back()->withInput()->with('error', 'Pilih nilai rating antara 1 sampai 5 bintang.');
        }

        $ratingModel->insert([
            'order_id'    => $id,
            'user_id'     => $userId,
            'rating'      => $stars,
            'review_text' => $review !== '' ? $review : null,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $notif    = new NotificationModel();
        $custName = session('user_name') ?? 'Pelanggan';
        $msg      = $custName . ' memberi rating ' . $stars . '/5 untuk pesanan ' . $order['invoice_code'] . '.';
        $notif->pushForRole('admin', 'Rating Baru Diterima', $msg, 'admin/transaksi/' . $id, 'success');
        $notif->pushForRole('owner', 'Rating Baru Diterima', $msg, 'owner/transaksi/' . $id, 'success');

        return redirect()->to(site_url('user/pesanan/' . $id))
            ->with('success', 'Terima kasih! Rating ' . $stars . ' bintang Anda berhasil tersimpan.');
    }

    public function confirmReceived(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);
        $userId     = (int) session('user_id');

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to(site_url('user/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['status'], ['delivering', 'ready_for_pickup'], true)) {
            return redirect()->back()->with('error', 'Cucian belum berada pada tahap siap diambil atau sedang diantar.');
        }

        $updateData = [
            'status'        => 'completed',
            'received_at'   => date('Y-m-d H:i:s'),
            'tracking_note' => 'Cucian telah dikonfirmasi diterima oleh pelanggan.',
        ];
        if (($order['payment_status'] ?? 'unpaid') !== 'paid') {
            $updateData['payment_status'] = 'paid';
            $updateData['paid_at']        = date('Y-m-d H:i:s');
        }

        $orderModel->update($id, $updateData);

        // Sinkronisasi poin loyalitas PBL & kategori/pipeline E-CRM
        (new CustomerCrmService())->syncAfterOrderEvent($userId, true);

        $notif = new NotificationModel();
        $msg   = ($order['customer_name'] ?? 'Pelanggan') . ' mengonfirmasi pesanan ' . $order['invoice_code'] . ' telah diterima.';
        $notif->pushForRole('admin', 'Cucian Selesai Diterima', $msg, 'admin/transaksi/' . $id, 'success');
        $notif->pushForRole('owner', 'Cucian Selesai Diterima', $msg, 'owner/transaksi/' . $id, 'success');

        return redirect()->to(site_url('user/pesanan/' . $id))
            ->with('success', 'Terima kasih! Cucian selesai diterima dan poin loyalitas Anda otomatis bertambah.');
    }

    public function promos()
    {
        $isCustomer = (bool) session()->get('is_logged_in') && session()->get('user_role') === 'customer';
        $rfm        = $isCustomer ? (new RfmAnalyticsModel())->getCustomerRfmByUserId((int) session('user_id')) : null;
        $promoModel = new PromotionModel();
        $store      = store_profile_cached();

        return view('user/promos', [
            'title'          => 'Promo & Voucher - ' . $store['store_name'],
            'pageTitle'      => 'Promo & Keuntungan Member',
            'rfm'            => $rfm,
            'eligiblePromos' => $rfm
                ? $promoModel->getEligiblePromosForSegment($rfm['segment_key'], null, (int) $rfm['frequency'] === 0)
                : $promoModel->getEligiblePromosForSegment('non_member', null, true),
            'allPromos'      => $promoModel->getActivePromos(),
            'segmentLabels'  => PromotionModel::SEGMENT_LABELS,
        ]);
    }

    public function profile()
    {
        $userId = (int) session('user_id');
        $store  = store_profile_cached();

        return view('user/profile', [
            'title'     => 'Profil & Riwayat - ' . $store['store_name'],
            'pageTitle' => 'Profil Member, Poin & Riwayat',
            'user'      => (new UserModel())->find($userId),
            'rfm'       => (new RfmAnalyticsModel())->getCustomerRfmByUserId($userId),
            'orders'    => (new OrderModel())->getCustomerOrders($userId),
        ]);
    }

    public function saveProfile()
    {
        $userId = (int) session('user_id');
        $res    = (new AccountService())->saveAccount($this->request, $userId, true, true);
        if (! $res['ok']) {
            return redirect()->to(site_url('user/profil'))
                ->withInput()
                ->with('error', implode(' ', $res['errors']));
        }

        return redirect()->to(site_url('user/profil'))
            ->with('success', 'Profil & data login member berhasil diperbarui.');
    }

    public function documentation()
    {
        $store = store_profile_cached();

        return view('user/documentation', [
            'title'     => 'Dokumentasi UMKM - ' . $store['store_name'],
            'pageTitle' => 'Dokumentasi Nyata UMKM & Bahan Laundry',
            'store'     => $store,
            'services'  => (new ServiceModel())->getCatalog('all', null, true),
        ]);
    }

    public function reviews()
    {
        $star        = $this->request->getGet('bintang');
        $starFilter  = ($star !== null && $star !== '') ? (int) $star : null;
        $ratingModel = new OrderRatingModel();
        $store       = store_profile_cached();

        return view('shared/reviews_index', [
            'title'         => 'Ulasan Pelanggan - ' . $store['store_name'],
            'pageTitle'     => 'Rating & Ulasan Kepuasan Pelanggan',
            'baseRoute'     => 'user',
            'listRoute'     => 'user/ulasan',
            'canReply'      => false,
            'starFilter'    => $starFilter,
            'onlyUnreplied' => false,
            'ratingSummary' => $ratingModel->getStoreSummary(),
            'reviews'       => $ratingModel->getReviewsList($starFilter, false),
        ]);
    }

    public function printInvoice(int $id)
    {
        $order = (new OrderModel())->getOrderDetail($id);
        $role  = (string) session('user_role');

        if (! $order || ($role === 'customer' && (int) $order['user_id'] !== (int) session('user_id'))) {
            return redirect()->to(role_home_url($role))->with('error', 'Nota transaksi tidak ditemukan.');
        }

        return view('reports/print_invoice', [
            'title' => 'Nota ' . $order['invoice_code'],
            'order' => $order,
            'store' => store_profile_cached(),
        ]);
    }

    public function complaints()
    {
        $userId         = (int) session('user_id');
        $store          = store_profile_cached();
        $complaintModel = new ComplaintModel();

        return view('user/complaints', [
            'title'      => 'Pusat Komplain & Bantuan - ' . $store['store_name'],
            'pageTitle'  => 'Pusat Komplain & Pengaduan Pelanggan',
            'complaints' => $complaintModel->getList(['user_id' => $userId], 50),
            'counts'     => $complaintModel->countByStatus($userId),
            'orders'     => (new OrderModel())->getCustomerOrders($userId),
            'categories' => ComplaintModel::CATEGORIES,
            'statusMeta' => ComplaintModel::STATUS_META,
            'priorities' => ComplaintModel::PRIORITIES,
        ]);
    }

    public function submitComplaint()
    {
        $userId  = (int) session('user_id');
        $svc     = new ComplaintService();
        $attRes  = $svc->handleAttachmentUpload($this->request);
        if (! $attRes['ok']) {
            return redirect()->back()->withInput()->with('error', $attRes['error']);
        }

        $res = $svc->createTicket([
            'user_id'     => $userId,
            'order_id'    => $this->request->getPost('order_id'),
            'channel'     => 'web',
            'category'    => $this->request->getPost('category'),
            'subject'     => $this->request->getPost('subject'),
            'description' => $this->request->getPost('description'),
            'priority'    => $this->request->getPost('priority') ?: 'normal',
        ], $attRes['path']);

        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        return redirect()->to(site_url('user/komplain/' . $res['complaint_id']))
            ->with('success', $res['message']);
    }

    public function complaintDetail(int $id)
    {
        $userId = (int) session('user_id');
        $ticket = (new ComplaintModel())->getDetail($id);
        if (! $ticket || (int) $ticket['user_id'] !== $userId) {
            return redirect()->to(site_url('user/komplain'))->with('error', 'Tiket komplain tidak ditemukan.');
        }

        return view('shared/complaint_detail', [
            'title'      => 'Tiket ' . $ticket['ticket_code'] . ' - Laundry Wijaya',
            'pageTitle'  => 'Detail Tiket Komplain ' . $ticket['ticket_code'],
            'baseRoute'  => 'user',
            'ticket'     => $ticket,
            'replies'    => (new ComplaintReplyModel())->getByComplaint($id),
            'statusMeta' => ComplaintModel::STATUS_META,
            'priorities' => ComplaintModel::PRIORITIES,
            'channels'   => ComplaintModel::CHANNELS,
            'staffList'  => [],
            'peerTickets'=> [],
        ]);
    }

    public function replyComplaint(int $id)
    {
        $userId = (int) session('user_id');
        $ticket = (new ComplaintModel())->find($id);
        if (! $ticket || (int) $ticket['user_id'] !== $userId) {
            return redirect()->to(site_url('user/komplain'))->with('error', 'Tiket komplain tidak ditemukan.');
        }

        $res = (new ComplaintService())->addReply(
            $id,
            $userId,
            'customer',
            (string) $this->request->getPost('message'),
            'web'
        );

        return redirect()->to(site_url('user/komplain/' . $id))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
