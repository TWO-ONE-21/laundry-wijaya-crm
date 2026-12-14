<?php

namespace App\Controllers;

use App\Libraries\AccountService;
use App\Libraries\ActivityLogger;
use App\Libraries\AutomationService;
use App\Libraries\ComplaintService;
use App\Libraries\CustomerCrmService;
use App\Libraries\OmnichannelService;
use App\Libraries\PromotionCrudService;
use App\Libraries\ServiceCrudService;
use App\Models\ActivityLogModel;
use App\Models\CustomerCartModel;
use App\Models\InteractionModel;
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
        (new AutomationService())->runDailyAutomation(false);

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
            'indicators'      => $analytics->getExecutiveIndicators(),
        ]);
    }

    public function rfm()
    {
        $segmen    = (string) ($this->request->getGet('segmen') ?? 'all');
        $analytics = new RfmAnalyticsModel();

        return view('owner/rfm', [
            'title'       => 'Analisis Pelanggan (RFM) & Loyalitas - Owner',
            'pageTitle'   => 'Analisis Pelanggan (RFM) & Loyalitas',
            'segmen'      => $segmen,
            'segments'    => RfmAnalyticsModel::SEGMENTS,
            'customers'   => $analytics->getCustomerRfmList($segmen === 'all' ? null : $segmen),
            'leaderboard' => $analytics->getLeaderboard(12),
            'rfmConfig'   => (new StoreProfileModel())->getRfmConfig(),
        ]);
    }

    public function customers()
    {
        $data = (new CustomerCrmService())->getCustomersPageData($this->request->getGet());

        return view('shared/customers_manage', array_merge($data, [
            'title'     => 'Data Pelanggan - Owner',
            'pageTitle' => 'Manajemen Data Pelanggan (Baru / Loyal / VIP)',
            'baseRoute' => 'owner',
        ]));
    }

    public function customerDetail(int $id)
    {
        $detail = (new CustomerCrmService())->getCustomerDetailData($id);
        if (! $detail) {
            return redirect()->to(site_url('owner/pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        return view('shared/customer_detail', array_merge($detail, [
            'title'     => 'Detail Pelanggan - ' . $detail['customer']['name'],
            'pageTitle' => 'Profil 360° Pelanggan & Jejak Interaksi',
            'baseRoute' => 'owner',
            'channels'  => InteractionModel::CHANNELS,
            'intTypes'  => InteractionModel::TYPES,
        ]));
    }

    public function addCustomer()
    {
        $res = (new CustomerCrmService())->saveCustomer($this->request, null);
        return redirect()->to(site_url('owner/pelanggan'))->withInput()
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateCustomer(int $id)
    {
        $res = (new CustomerCrmService())->saveCustomer($this->request, $id);
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function deleteCustomer(int $id)
    {
        $res = (new CustomerCrmService())->deleteCustomer($id);
        return redirect()->to(site_url('owner/pelanggan'))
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
            'title'        => 'Jejak Interaksi Pelanggan - Owner',
            'pageTitle'    => 'Manajemen Interaksi & Komunikasi Pelanggan',
            'baseRoute'    => 'owner',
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
            'title'     => 'Sales Pipeline - Owner',
            'pageTitle' => 'Sales Pipeline Pelanggan (Prospek → Loyal)',
            'baseRoute' => 'owner',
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

    public function carts()
    {
        return view('shared/abandoned_carts', [
            'title'     => 'Data Keranjang - Owner',
            'pageTitle' => 'Keranjang Pelanggan Belum Checkout',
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
            'title'         => 'Kelola Promo & Voucher - Owner',
            'pageTitle'     => 'Kelola Promo & Voucher',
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
            'customer_interactions',
            'complaints',
            'complaint_replies',
            'omnichannel_messages',
            'email_logs',
            'activity_logs',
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

        ActivityLogger::record('security', 'backup_db', 'Owner mengunduh cadangan database lengkap (.SQL).');

        return $this->response
            ->setHeader('Content-Type', 'application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="backup_laundry_wijaya_crm_' . date('Ymd_His') . '.sql"')
            ->setBody($sql);
    }

    public function staff()
    {
        $userModel = new UserModel();

        return view('owner/staff', [
            'title'     => 'Kelola Akun Staff - Owner',
            'pageTitle' => 'Kelola Akun Staff (Admin & CS / Sales)',
            'staffList' => $userModel->getStaffAccounts(),
        ]);
    }

    public function saveStaff()
    {
        $role = (string) $this->request->getPost('role');
        if (! in_array($role, ['admin', 'cs'], true)) {
            $role = 'cs';
        }

        $res = (new AccountService())->saveAccount(
            $this->request,
            null,
            false,
            false,
            true,
            'staff123',
            $role,
            false
        );

        if (! $res['ok']) {
            return redirect()->to(site_url('owner/staff'))->withInput()->with('error', implode(' ', $res['errors']));
        }

        $u = $res['user'];
        ActivityLogger::record(
            'staff',
            'create',
            'Owner menambahkan akun staff ' . strtoupper($role) . ': ' . $u['name'] . ' (@' . $u['username'] . ').',
            'users',
            (int) $u['id'],
            ['role' => $role, 'email' => $u['email']]
        );

        return redirect()->to(site_url('owner/staff'))->with('success', 'Akun staff ' . $u['name'] . ' berhasil dibuat.');
    }

    public function updateStaff(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target || ! in_array($target['role'], ['admin', 'cs'], true)) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun staff Admin/CS tidak ditemukan.');
        }

        $res = (new AccountService())->saveAccount($this->request, $id);
        if (! $res['ok']) {
            return redirect()->to(site_url('owner/staff'))->with('error', implode(' ', $res['errors']));
        }

        $newRole = (string) $this->request->getPost('role');
        if (in_array($newRole, ['admin', 'cs'], true) && $newRole !== $target['role']) {
            $userModel->update($id, ['role' => $newRole]);
        } else {
            $newRole = $target['role'];
        }

        ActivityLogger::record(
            'staff',
            'update',
            'Owner memperbarui data staff ' . $res['user']['name'] . ' (role: ' . $newRole . ').',
            'users',
            $id,
            ['role' => [$target['role'], $newRole]]
        );

        return redirect()->to(site_url('owner/staff'))->with('success', 'Data staff berhasil diperbarui.');
    }

    public function toggleStaffStatus(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target || ! in_array($target['role'], ['admin', 'cs'], true)) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Hanya akun staff Admin atau CS / Sales yang dapat dinonaktifkan dari menu ini.');
        }

        if ((int) session('user_id') === $id) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $oldStatus = (int) ($target['is_active'] ?? 1);
        $newStatus = $oldStatus === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        $labelAction = $newStatus === 1 ? 'diaktifkan kembali' : 'dinonaktifkan (Resign / Cabut Akses)';
        ActivityLogger::record(
            'staff',
            $newStatus === 1 ? 'activate' : 'deactivate',
            'Owner ' . $labelAction . ' akun ' . $target['name'] . ' (@' . $target['username'] . ').',
            'users',
            $id,
            ['is_active' => [$oldStatus, $newStatus]]
        );

        return redirect()->to(site_url('owner/staff'))
            ->with('success', 'Akun ' . $target['name'] . ' berhasil ' . $labelAction . '.');
    }

    public function activityLogs()
    {
        $data = (new ActivityLogModel())->buildFilterViewData($this->request->getGet());

        return view('shared/activity_logs', array_merge($data, [
            'title'     => 'Log Aktivitas Keamanan - Owner',
            'pageTitle' => 'Log Aktivitas & Audit Keamanan Sistem',
            'roleBase'  => 'owner',
        ]));
    }

    public function complaints()
    {
        $data = (new ComplaintService())->getManageListData($this->request->getGet());

        return view('shared/complaints_manage', array_merge($data, [
            'title'     => 'Manajemen Komplain - Owner',
            'pageTitle' => 'Tiket Komplain & Dukungan Pelanggan',
            'baseRoute' => 'owner',
        ]));
    }

    public function addComplaint()
    {
        $res = (new ComplaintService())->createCrossChannelTicket($this->request, (int) session('user_id'));
        return redirect()->to(site_url('owner/komplain'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function complaintDetail(int $id)
    {
        $data = (new ComplaintService())->getDetailViewData($id);
        if (! $data) {
            return redirect()->to(site_url('owner/komplain'))->with('error', 'Tiket komplain tidak ditemukan.');
        }

        return view('shared/complaint_detail', array_merge($data, [
            'title'     => 'Tiket ' . $data['ticket']['ticket_code'] . ' - Owner',
            'pageTitle' => 'Penanganan Tiket ' . $data['ticket']['ticket_code'],
            'baseRoute' => 'owner',
        ]));
    }

    public function replyComplaint(int $id)
    {
        $res = (new ComplaintService())->addReply(
            $id,
            (int) session('user_id'),
            'owner',
            (string) $this->request->getPost('message'),
            (string) ($this->request->getPost('channel') ?: 'web'),
            $this->request->getPost('next_status') ?: null
        );

        return redirect()->to(site_url('owner/komplain/' . $id))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateComplaintStatus(int $id)
    {
        $res = (new ComplaintService())->updateStatus(
            $id,
            (string) $this->request->getPost('status'),
            $this->request->getPost('assigned_to') ? (int) $this->request->getPost('assigned_to') : null,
            $this->request->getPost('priority') ?: null
        );

        return redirect()->to(site_url('owner/komplain/' . $id))->with($res['ok'] ? 'success' : 'error', $res['message']);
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
            'title'     => 'Omnichannel Inbox - Owner',
            'pageTitle' => 'Unified Omnichannel Inbox (Web / Live Chat / WA / Email / IG)',
            'baseRoute' => 'owner',
        ]));
    }

    public function saveInbox()
    {
        $res = (new OmnichannelService())->saveInboundOrReply($this->request, (int) session('user_id'));
        return redirect()->to(site_url('owner/inbox'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function convertInboxToComplaint(int $id)
    {
        $res = (new OmnichannelService())->convertToComplaint($id, (int) session('user_id'), 'owner');
        if (! empty($res['redirect'])) {
            return redirect()->to($res['redirect'])->with('success', $res['message']);
        }
        return redirect()->to(site_url('owner/inbox'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function automation()
    {
        $data = (new AutomationService())->getPageData($this->request->getGet('trigger'));
        return view('shared/automation', array_merge($data, [
            'title'     => 'Otomatisasi Email & Promo - Owner',
            'pageTitle' => 'Otomatisasi E-CRM (Ultah, Pasif 30 Hari & Pengingat Bayar)',
            'baseRoute' => 'owner',
        ]));
    }

    public function saveAutomationConfig()
    {
        $res = (new AutomationService())->saveConfig($this->request);
        return redirect()->to(site_url('owner/otomatisasi'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function runAutomation()
    {
        $res = (new AutomationService())->runDailyAutomation(true);
        return redirect()->to(site_url('owner/otomatisasi'))->with(
            'success',
            "Otomatisasi dijalankan: Ultah ({$res['birthday']}), Pasif ≥30 Hari ({$res['inactive_30d']}), Pengingat Bayar ({$res['payment_reminder']})."
        );
    }

    public function testAutomationEmail()
    {
        $res = (new AutomationService())->sendManualTest($this->request);
        return redirect()->to(site_url('owner/otomatisasi'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function quickWinBack(int $id)
    {
        $res = (new AutomationService())->sendQuickWinBack($id);
        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
