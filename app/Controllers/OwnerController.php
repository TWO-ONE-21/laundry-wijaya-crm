<?php

namespace App\Controllers;

use App\Libraries\PromotionCrudService;
use App\Libraries\ServiceCrudService;
use App\Models\CustomerCartModel;
use App\Models\OrderModel;
use App\Models\OrderRatingModel;
use App\Models\PromotionModel;
use App\Models\RfmAnalyticsModel;
use App\Models\SalesTargetModel;
use App\Models\ServiceModel;
use App\Models\StoreProfileModel;
use App\Models\UserModel;

class OwnerController extends BaseController
{
    public function dashboard()
    {
        $periode     = (string) ($this->request->getGet('periode') ?? 'all');
        $analytics   = new RfmAnalyticsModel();
        $data        = $analytics->getOwnerDashboardData($periode === 'all' ? null : $periode);
        $store       = store_profile_cached();
        $ratingModel = new OrderRatingModel();

        return view('owner/dashboard', [
            'title'           => 'Dashboard Pemilik - ' . $store['store_name'],
            'pageTitle'       => 'Ringkasan Bisnis & Analitik Pelanggan',
            'periode'         => $periode,
            'store'           => $store,
            'dashboard'       => $data,
            'activeCartCount' => (new CustomerCartModel())->countActiveCarts(),
            'ratingSummary'   => $ratingModel->getStoreSummary(),
            'recentReviews'   => $ratingModel->getRecentReviews(5),
            'leaderboard'     => $analytics->getLeaderboard(5),
        ]);
    }

    public function rfm()
    {
        $segmen    = (string) ($this->request->getGet('segmen') ?? 'all');
        $analytics = new RfmAnalyticsModel();

        return view('owner/rfm', [
            'title'       => 'Metode CRM, RFM & Gamifikasi PBL - Owner',
            'pageTitle'   => 'Metode CRM (RFM) & Leaderboard PBL',
            'segmen'      => $segmen,
            'segments'    => RfmAnalyticsModel::SEGMENTS,
            'customers'   => $analytics->getCustomerRfmList($segmen === 'all' ? null : $segmen),
            'leaderboard' => $analytics->getLeaderboard(12),
            'rfmConfig'   => (new StoreProfileModel())->getRfmConfig(),
        ]);
    }

    public function customers()
    {
        return view('owner/customers', [
            'title'     => 'Data Pelanggan - Owner',
            'pageTitle' => 'Data Pelanggan & Loyalitas RFM',
            'customers' => (new RfmAnalyticsModel())->getCustomerRfmList(),
        ]);
    }

    public function customerDetail(int $id)
    {
        $customer = (new UserModel())->where('role', 'customer')->find($id);
        if (! $customer) {
            return redirect()->to(site_url('owner/pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        return view('shared/customer_detail', [
            'title'     => 'Detail Pelanggan - ' . $customer['name'],
            'pageTitle' => 'Detail Member, RFM & Bukti Pembayaran',
            'baseRoute' => 'owner',
            'customer'  => $customer,
            'rfm'       => (new RfmAnalyticsModel())->getCustomerRfmByUserId($id),
            'orders'    => (new OrderModel())->getCustomerOrders($id),
        ]);
    }

    public function carts()
    {
        return view('shared/abandoned_carts', [
            'title'     => 'Data Keranjang - Owner',
            'pageTitle' => 'Monitoring Keranjang Belum Checkout',
            'baseRoute' => 'owner',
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

    public function orders()
    {
        $status  = (string) ($this->request->getGet('status') ?? 'all');
        $channel = (string) ($this->request->getGet('channel') ?? 'all');
        $search  = (string) ($this->request->getGet('q') ?? '');

        return view('owner/orders', [
            'title'     => 'Transaksi & Progres Cucian - Owner',
            'pageTitle' => 'Daftar Transaksi & Progres Cucian',
            'orders'    => (new OrderModel())->getOrdersWithDetails([
                'status'  => $status,
                'channel' => $channel,
                'search'  => $search,
            ]),
            'status'    => $status,
            'channel'   => $channel,
            'search'    => $search,
        ]);
    }

    public function ordersData()
    {
        $status  = (string) ($this->request->getGet('status') ?? 'all');
        $channel = (string) ($this->request->getGet('channel') ?? 'all');
        $search  = (string) ($this->request->getGet('q') ?? '');
        $orders  = (new OrderModel())->getOrdersWithDetails([
            'status'  => $status,
            'channel' => $channel,
            'search'  => $search,
        ]);

        return $this->response->setJSON([
            'ok'        => true,
            'rows_html' => view('owner/_orders_rows', ['orders' => $orders]),
        ]);
    }

    public function orderDetail(int $id)
    {
        $order = (new OrderModel())->getOrderDetail($id);
        if (! $order) {
            return redirect()->to(site_url('owner/transaksi'))->with('error', 'Faktur transaksi tidak ditemukan.');
        }

        return view('owner/order_detail', [
            'title'     => 'Detail Faktur ' . $order['invoice_code'],
            'pageTitle' => 'Detail Faktur ' . $order['invoice_code'],
            'order'     => $order,
            'store'     => store_profile_cached(),
            'rating'    => (new OrderRatingModel())->findByOrderId($id),
        ]);
    }

    public function services()
    {
        $category = (string) ($this->request->getGet('kategori') ?? 'all');
        $keyword  = (string) ($this->request->getGet('q') ?? '');

        return view('shared/services_manage', [
            'title'      => 'Layanan & Tarif - Owner',
            'pageTitle'  => 'Kelola Layanan & Tarif Laundry',
            'services'   => (new ServiceModel())->getCatalog($category, $keyword, false),
            'categories' => ServiceModel::CATEGORY_LABELS,
            'category'   => $category,
            'keyword'    => $keyword,
            'actionBase' => 'owner/layanan',
        ]);
    }

    public function saveService()
    {
        $res = (new ServiceCrudService())->saveService($this->request);
        return redirect()->to(site_url('owner/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateService(int $id)
    {
        $res = (new ServiceCrudService())->saveService($this->request, $id);
        return redirect()->to(site_url('owner/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deleteService(int $id)
    {
        $res = (new ServiceCrudService())->deleteService($id);
        return redirect()->to(site_url('owner/layanan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function promotions()
    {
        return view('shared/promotions_manage', [
            'title'         => 'Kampanye & Promo CRM - Owner',
            'pageTitle'     => 'Kampanye & Promo Tersegmentasi RFM',
            'baseRoute'     => 'owner',
            'promotions'    => (new PromotionModel())->getPromoUsageStats(),
            'segmentLabels' => PromotionModel::SEGMENT_LABELS,
        ]);
    }

    public function savePromo()
    {
        $res = (new PromotionCrudService())->savePromo($this->request, null);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updatePromo(int $id)
    {
        $res = (new PromotionCrudService())->savePromo($this->request, $id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function togglePromo(int $id)
    {
        $res = (new PromotionCrudService())->togglePromo($id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deletePromo(int $id)
    {
        $res = (new PromotionCrudService())->deletePromo($id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function reviews()
    {
        $star          = $this->request->getGet('bintang');
        $starFilter    = ($star !== null && $star !== '') ? (int) $star : null;
        $onlyUnreplied = $this->request->getGet('belum_dibalas') === '1';
        $ratingModel   = new OrderRatingModel();

        return view('shared/reviews_index', [
            'title'         => 'Rating & Ulasan - Owner',
            'pageTitle'     => 'Rating & Ulasan Kepuasan Pelanggan',
            'baseRoute'     => 'owner',
            'listRoute'     => 'owner/ulasan',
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
            'owner',
            (string) $this->request->getPost('admin_reply')
        );

        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function storeProfile()
    {
        $profileModel = new StoreProfileModel();

        return view('owner/store', [
            'title'     => 'Profil Usaha, Rekening & Data - Owner',
            'pageTitle' => 'Profil Usaha, Pembayaran & Target',
            'store'     => $profileModel->getProfile(),
            'banks'     => $profileModel->getBankAccounts(),
            'rfmConfig' => $profileModel->getRfmConfig(),
            'targets'   => (new SalesTargetModel())->getAllOrdered(),
        ]);
    }

    public function saveStoreProfile()
    {
        $rules = [
            'store_name'       => 'required|min_length[3]|max_length[150]',
            'owner_name'       => 'required|min_length[3]|max_length[120]',
            'address'          => 'required|min_length[5]',
            'operating_hours'  => 'required|max_length[120]',
            'contact_whatsapp' => 'required|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('owner/profil'))->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model   = new StoreProfileModel();
        $current = $model->first();
        $qrisPath = $current['qris_image_path'] ?? 'assets/images/qris-laundry-wijaya.svg';

        $qrisFile = $this->request->getFile('qris_image');
        if ($qrisFile && $qrisFile->isValid() && ! $qrisFile->hasMoved()) {
            $ext = strtolower($qrisFile->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                return redirect()->to(site_url('owner/profil'))->with('error', 'Gambar QRIS harus berformat JPG, PNG, WEBP, atau SVG.');
            }
            $targetDir = FCPATH . 'uploads/store';
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }
            $newName = $qrisFile->getRandomName();
            $qrisFile->move($targetDir, $newName);
            $qrisPath = 'uploads/store/' . $newName;
        }

        $banks = [
            'bca' => [
                'name'    => 'Bank BCA',
                'account' => trim((string) ($this->request->getPost('bank_bca_account') ?? '5400-8812-3150')),
                'holder'  => trim((string) ($this->request->getPost('bank_bca_holder') ?? 'Saskia (Laundry Wijaya)')),
            ],
            'mandiri' => [
                'name'    => 'Bank Mandiri',
                'account' => trim((string) ($this->request->getPost('bank_mandiri_account') ?? '107-00-1892-3150')),
                'holder'  => trim((string) ($this->request->getPost('bank_mandiri_holder') ?? 'Saskia (Laundry Wijaya)')),
            ],
            'bri' => [
                'name'    => 'Bank BRI',
                'account' => trim((string) ($this->request->getPost('bank_bri_account') ?? '0334-01-004512-53-8')),
                'holder'  => trim((string) ($this->request->getPost('bank_bri_holder') ?? 'Saskia (Laundry Wijaya)')),
            ],
        ];

        $payload = [
            'store_name'         => trim((string) $this->request->getPost('store_name')),
            'owner_name'         => trim((string) $this->request->getPost('owner_name')),
            'tagline'            => trim((string) ($this->request->getPost('tagline') ?? '1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi')),
            'address'            => trim((string) $this->request->getPost('address')),
            'maps_url'           => trim((string) $this->request->getPost('maps_url')),
            'operating_hours'    => trim((string) $this->request->getPost('operating_hours')),
            'contact_whatsapp'   => trim((string) $this->request->getPost('contact_whatsapp')),
            'contact_whatsapp_2' => trim((string) $this->request->getPost('contact_whatsapp_2')),
            'bank_accounts_json' => json_encode($banks, JSON_UNESCAPED_UNICODE),
            'qris_image_path'    => $qrisPath,
            'qris_nmid'          => trim((string) ($this->request->getPost('qris_nmid') ?? 'ID1026003152026')),
            'history_text'       => trim((string) $this->request->getPost('history_text')),
            'vision_text'        => trim((string) $this->request->getPost('vision_text')),
            'mission_text'       => trim((string) $this->request->getPost('mission_text')),
            'updated_at'         => date('Y-m-d H:i:s'),
        ];

        if ($current) {
            $model->update($current['id'], $payload);
        } else {
            $payload['rfm_config_json'] = json_encode(StoreProfileModel::defaultRfmConfig());
            $model->insert($payload);
        }

        return redirect()->to(site_url('owner/profil'))->with('success', 'Profil Laundry Wijaya, rekening bank & QRIS berhasil diperbarui.');
    }

    public function saveTarget()
    {
        $year   = (int) $this->request->getPost('period_year');
        $month  = (int) $this->request->getPost('period_month');
        $amount = (int) $this->request->getPost('target_amount');

        if ($year < 2020 || $year > 2100 || $month < 1 || $month > 12 || $amount < 0) {
            return redirect()->to(site_url('owner/profil'))->with('error', 'Periode atau nominal target tidak valid.');
        }

        (new SalesTargetModel())->upsertTarget($year, $month, $amount, (int) session('user_id'));
        return redirect()->to(site_url('owner/profil'))->with('success', 'Target pendapatan bulanan berhasil disimpan.');
    }

    public function saveRfmConfig()
    {
        $config = [
            'recency' => [
                's5' => max(1, (int) $this->request->getPost('r_s5')),
                's4' => max(2, (int) $this->request->getPost('r_s4')),
                's3' => max(3, (int) $this->request->getPost('r_s3')),
                's2' => max(4, (int) $this->request->getPost('r_s2')),
            ],
            'frequency' => [
                's5' => max(5, (int) $this->request->getPost('f_s5')),
                's4' => max(4, (int) $this->request->getPost('f_s4')),
                's3' => max(3, (int) $this->request->getPost('f_s3')),
                's2' => max(2, (int) $this->request->getPost('f_s2')),
            ],
            'monetary' => [
                's5' => max(10000, (int) $this->request->getPost('m_s5')),
                's4' => max(5000, (int) $this->request->getPost('m_s4')),
                's3' => max(3000, (int) $this->request->getPost('m_s3')),
                's2' => max(1000, (int) $this->request->getPost('m_s2')),
            ],
        ];

        $model   = new StoreProfileModel();
        $current = $model->first();
        if ($current) {
            $model->update($current['id'], [
                'rfm_config_json' => json_encode($config),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(site_url('owner/profil'))->with('success', 'Ambang batas skoring RFM berhasil diperbarui.');
    }

    public function backupDb()
    {
        $db     = db_connect();
        $tables = [
            'users',
            'services',
            'promotions',
            'orders',
            'order_items',
            'sales_targets',
            'store_profiles',
            'notifications',
            'customer_carts',
            'order_ratings',
        ];

        $sql  = "-- Backup Database Laundry Wijaya CRM\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (! $db->tableExists($table)) {
                continue;
            }
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = $db->table($table)->get()->getResultArray();
            if (! empty($rows)) {
                $colList = implode(', ', array_map(static fn ($c) => "`{$c}`", array_keys($rows[0])));
                foreach ($rows as $row) {
                    $vals = array_map(static fn ($v) => $v === null ? 'NULL' : $db->escape($v), $row);
                    $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $this->response
            ->setHeader('Content-Type', 'application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="backup_laundry_wijaya_crm_' . date('Ymd_His') . '.sql"')
            ->setBody($sql);
    }
}
