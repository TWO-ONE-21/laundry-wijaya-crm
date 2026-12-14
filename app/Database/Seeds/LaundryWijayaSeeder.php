<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LaundryWijayaSeeder extends Seeder
{
    public function run()
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');

        $db->query('SET FOREIGN_KEY_CHECKS=0');
        foreach ([
            'activity_logs',
            'email_logs',
            'omnichannel_messages',
            'complaint_replies',
            'complaints',
            'customer_interactions',
            'order_ratings',
            'customer_carts',
            'notifications',
            'order_items',
            'orders',
            'sales_targets',
            'promotions',
            'services',
            'store_profiles',
            'users',
        ] as $tbl) {
            if ($db->tableExists($tbl)) {
                $db->table($tbl)->truncate();
            }
        }
        $db->query('SET FOREIGN_KEY_CHECKS=1');

        // 1. Store Profile (Laundry Wijaya — Owner Saskia)
        $db->table('store_profiles')->insert([
            'store_name'       => 'Laundry Wijaya',
            'owner_name'       => 'Saskia',
            'tagline'          => '1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi',
            'address'          => 'Jl. Lintas Simpang Desa Gajah, Kab. Asahan, Sumatera Utara',
            'maps_url'         => 'https://www.google.com/maps/search/?api=1&query=Jl.+Lintas+Simpang+Desa+Gajah',
            'operating_hours'  => 'Setiap Hari, 08.00 – 21.00 WIB',
            'contact_whatsapp' => '0831-5925-3106',
            'contact_whatsapp_2'=> '0852-7000-3150',
            'contact_email'    => 'owner@laundrywijaya.com',
            'contact_instagram'=> '@laundrywijaya.asahan',
            'bank_accounts_json' => json_encode([
                'bca'     => ['name' => 'Bank BCA', 'account' => '5400-8812-3150', 'holder' => 'Saskia (Laundry Wijaya)'],
                'mandiri' => ['name' => 'Bank Mandiri', 'account' => '107-00-1892-3150', 'holder' => 'Saskia (Laundry Wijaya)'],
                'bri'     => ['name' => 'Bank BRI', 'account' => '0334-01-004512-53-8', 'holder' => 'Saskia (Laundry Wijaya)'],
            ], JSON_UNESCAPED_UNICODE),
            'qris_image_path' => 'assets/images/qris-laundry-wijaya.svg',
            'qris_nmid'       => 'ID1026003152026',
            'rfm_config_json' => json_encode([
                'recency'   => ['s5' => 7, 's4' => 14, 's3' => 30, 's2' => 60],
                'frequency' => ['s5' => 10, 's4' => 6, 's3' => 3, 's2' => 2],
                'monetary'  => ['s5' => 250000, 's4' => 150000, 's3' => 75000, 's2' => 30000],
            ]),
            'automation_config_json' => json_encode([
                'enabled'        => true,
                'smtp_enabled'   => false,
                'smtp_host'      => 'smtp.gmail.com',
                'smtp_port'      => 587,
                'smtp_crypto'    => 'tls',
                'smtp_user'      => '',
                'smtp_pass'      => '',
                'from_name'      => 'Laundry Wijaya',
                'from_email'     => 'owner@laundrywijaya.com',
                'inactive_days'  => 30,
                'last_daily_run' => '',
            ]),
            'history_text' => 'Laundry Wijaya merupakan usaha yang bergerak di bidang jasa pencucian dan perawatan pakaian di Jl. Lintas Simpang Desa Gajah. Usaha ini didirikan untuk membantu mahasiswa, pekerja kantoran, keluarga, dan anak kos yang membutuhkan layanan cuci, pengeringan, hingga setrika yang higienis dengan konsep 1 Mesin 1 Pelanggan.',
            'vision_text'  => 'Menjadi usaha laundry yang terpercaya, berkualitas, dan menjadi pilihan utama masyarakat dalam memenuhi kebutuhan pencucian dan perawatan pakaian.',
            'mission_text' => "1. Memberikan pelayanan pencucian pakaian yang bersih, wangi, dan rapi.\n2. Menyediakan layanan dengan harga yang sesuai dan terjangkau.\n3. Menjaga kualitas pakaian pelanggan agar tidak rusak atau tertukar (1 Mesin 1 Pelanggan).\n4. Meningkatkan pelayanan melalui pemanfaatan sistem informasi digital.\n5. Membangun hubungan baik dengan pelanggan agar menjadi pelanggan tetap.",
            'updated_at'   => $now,
        ]);

        // 2. Users (Owner, Admin, CS/Sales, and 12 Customers across 5 RFM Segments)
        $ownerPass = password_hash('owner123', PASSWORD_DEFAULT);
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $csPass    = password_hash('cs123', PASSWORD_DEFAULT);
        $userPass  = password_hash('user123', PASSWORD_DEFAULT);
        $joinedAt  = date('Y-m-d H:i:s', strtotime('-160 days'));
        $thisMonth = date('Y-m-d H:i:s', strtotime('-3 days'));
        $todayBday = '1999-' . date('m-d');

        $users = [
            ['username' => 'owner',  'name' => 'Saskia (Owner)',    'email' => 'owner@laundrywijaya.com',  'phone' => '083159253106', 'address' => 'Jl. Lintas Simpang Desa Gajah',         'birth_date' => '1995-04-12', 'password_hash' => $ownerPass, 'role' => 'owner',    'loyalty_points' => 0,  'customer_category' => 'VIP',   'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Pemilik Outlet',                          'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'admin',  'name' => 'Admin Kasir Wijaya','email' => 'admin@laundrywijaya.com',  'phone' => '085270003150', 'address' => 'Jl. Lintas Simpang Desa Gajah',         'birth_date' => '1998-08-19', 'password_hash' => $adminPass, 'role' => 'admin',    'loyalty_points' => 0,  'customer_category' => 'Loyal', 'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Admin Kasir Outlet',                      'created_at' => $joinedAt,  'updated_at' => $now],
            // Champions / VIP (3) — id 3..5
            ['username' => 'dinda',  'name' => 'Dinda Ashary',      'email' => 'dinda@gmail.com',          'phone' => '085277889901', 'address' => 'Simpang Desa Gajah Dusun II',           'birth_date' => $todayBday,   'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 38, 'customer_category' => 'VIP',   'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Member VIP rutin seminggu 2x',            'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'rina',   'name' => 'Rina Amelia',       'email' => 'rina@gmail.com',           'phone' => '081264001122', 'address' => 'Desa Gajah, Kec. Meranti',              'birth_date' => '1997-05-20', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 32, 'customer_category' => 'VIP',   'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Langganan paket keluarga',                'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'putri',  'name' => 'Putri Ayu Lestari', 'email' => 'putri@gmail.com',          'phone' => '081377881122', 'address' => 'Perumahan Graha Simpang Gajah',         'birth_date' => '1996-11-08', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 31, 'customer_category' => 'VIP',   'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Prioritas express & treatment anti noda', 'created_at' => $joinedAt,  'updated_at' => $now],
            // Loyal (3) — id 6..8
            ['username' => 'rafi',   'name' => 'Rafi Hidayat',      'email' => 'rafi@gmail.com',           'phone' => '082166778899', 'address' => 'Kos Mahasiswa Jl. Lintas Desa Gajah',   'birth_date' => '2001-03-14', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 19, 'customer_category' => 'Loyal', 'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Paket Anak Kos 5 Kg aktif',               'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'budi',   'name' => 'Budi Santoso',      'email' => 'budi@gmail.com',           'phone' => '085360112233', 'address' => 'Air Batu, Kab. Asahan',                 'birth_date' => '1994-07-02', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 21, 'customer_category' => 'Loyal', 'pipeline_stage' => 'loyal',     'pipeline_notes' => 'Repeat order stabil',                     'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'fajar',  'name' => 'Fajar Pratama',     'email' => 'fajar@gmail.com',          'phone' => '081275889911', 'address' => 'Kisaran Timur, Kab. Asahan',            'birth_date' => '2000-09-25', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 17, 'customer_category' => 'Loyal', 'pipeline_stage' => 'deal',      'pipeline_notes' => 'Sudah deal langganan bulanan',            'created_at' => $joinedAt,  'updated_at' => $now],
            // Potential Loyalist / Baru bulan ini (2) — id 9..10
            ['username' => 'sari',   'name' => 'Sari Dewi',         'email' => 'sari@gmail.com',           'phone' => '082277445566', 'address' => 'Sei Dadap, Kab. Asahan',                'birth_date' => '2002-01-17', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 9,  'customer_category' => 'Baru',  'pipeline_stage' => 'deal',      'pipeline_notes' => 'Order kedua baru selesai',                'created_at' => $thisMonth, 'updated_at' => $now],
            ['username' => 'indah',  'name' => 'Indah Permata',     'email' => 'indah@gmail.com',          'phone' => '081376554422', 'address' => 'Simpang Empat, Kab. Asahan',            'birth_date' => '2001-06-30', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 10, 'customer_category' => 'Baru',  'pipeline_stage' => 'negosiasi', 'pipeline_notes' => 'Tertarik Paket Keluarga 10 Kg',           'created_at' => $thisMonth, 'updated_at' => $now],
            // At Risk (2) — id 11..12
            ['username' => 'nadia',  'name' => 'Nadia Khairani',    'email' => 'nadia@gmail.com',          'phone' => '085261223344', 'address' => 'Pulau Rakyat, Kab. Asahan',             'birth_date' => '1998-10-05', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 5,  'customer_category' => 'Baru',  'pipeline_stage' => 'negosiasi', 'pipeline_notes' => 'Perlu follow-up voucher WINBACK15',       'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'dimas',  'name' => 'Dimas Saputra',     'email' => 'dimas@gmail.com',          'phone' => '081396554433', 'address' => 'Rawang Panca Arga, Asahan',             'birth_date' => '1999-02-11', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 5,  'customer_category' => 'Baru',  'pipeline_stage' => 'prospek',   'pipeline_notes' => 'Tanya harga jas & karpet',                'created_at' => $joinedAt,  'updated_at' => $now],
            // Lost / Hibernating (2) — id 13..14
            ['username' => 'wulan',  'name' => 'Wulan Safitri',     'email' => 'wulan@gmail.com',          'phone' => '082163445511', 'address' => 'Meranti, Kab. Asahan',                  'birth_date' => '2003-07-21', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 2,  'customer_category' => 'Baru',  'pipeline_stage' => 'prospek',   'pipeline_notes' => 'Sudah >90 hari tidak mencuci',            'created_at' => $joinedAt,  'updated_at' => $now],
            ['username' => 'hendri', 'name' => 'Hendri Gunawan',    'email' => 'hendri@gmail.com',         'phone' => '085270998877', 'address' => 'Kisaran Barat, Kab. Asahan',            'birth_date' => '1995-12-01', 'password_hash' => $userPass,  'role' => 'customer', 'loyalty_points' => 2,  'customer_category' => 'Baru',  'pipeline_stage' => 'prospek',   'pipeline_notes' => 'Target reaktivasi promo umum',            'created_at' => $joinedAt,  'updated_at' => $now],
            // CS / Sales Staff (15 & 16)
            ['username' => 'cs',      'name' => 'Maya CS & Sales', 'email' => 'cs@laundrywijaya.com',      'phone' => '083159253199', 'address' => 'Jl. Lintas Simpang Desa Gajah', 'birth_date' => '2000-05-15', 'password_hash' => $csPass, 'role' => 'cs', 'loyalty_points' => 0, 'customer_category' => 'Loyal', 'pipeline_stage' => 'loyal', 'pipeline_notes' => 'CS & Sales Aktif',            'created_at' => $joinedAt, 'updated_at' => $now],
            ['username' => 'cs_rani', 'name' => 'Rani Wijaya (CS)', 'email' => 'rani.cs@laundrywijaya.com', 'phone' => '083159253188', 'address' => 'Jl. Lintas Simpang Desa Gajah', 'birth_date' => '2001-09-10', 'password_hash' => $csPass, 'role' => 'cs', 'loyalty_points' => 0, 'customer_category' => 'Baru',  'pipeline_stage' => 'loyal', 'pipeline_notes' => 'Petugas CS layanan pelanggan', 'created_at' => $joinedAt, 'updated_at' => $now],
        ];
        $db->table('users')->insertBatch($users);

        // 3. Services (18 layanan khas Laundry Wijaya sesuai spanduk + dokumentasi)
        $services = [
            // Kiloan
            ['name' => 'Cuci Saja (Reguler)',               'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '1 Hari',   'description' => 'Pencucian bersih higienis 1 mesin 1 pelanggan dengan Liquid Detergent. Cocok untuk pakaian harian.',                'price' => 5000,  'daily_quota' => 150, 'image_path' => 'assets/images/docs/outlet-depan.jpg',            'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci Kering (Reguler)',             'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '1-2 Hari', 'description' => 'Cuci bersih plus pengeringan mesin tuntas tanpa bau apek.',                                                       'price' => 6000,  'daily_quota' => 150, 'image_path' => 'assets/images/docs/bahan-liquid-1.jpg',          'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci + Lipat Reguler',              'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Layanan favorit harian: cuci bersih, kering, wangi parfum laundry, lipat rapi dan dikemas per nama.',            'price' => 6000,  'daily_quota' => 180, 'image_path' => 'assets/images/docs/hasil-rapi-1.jpg',            'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci + Gosok (Setrika) Reguler',    'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Paket lengkap cuci bersih, pengeringan, setrika uap rapi dengan parfum pilihan, dan kemasan plastik anti debu.',   'price' => 7000,  'daily_quota' => 180, 'image_path' => 'assets/images/docs/hasil-rapi-2.jpg',            'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Setrika Saja (Reguler)',            'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '2 Hari',   'description' => 'Jasa setrika uap licin dan semprot pewangi laundry tahan lama agar pakaian siap pakai.',                        'price' => 5000,  'daily_quota' => 120, 'image_path' => 'assets/images/docs/parfum-reverie-night.jpg',    'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Baju Putih (Cuci + Lipat)',         'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Perawatan khusus pakaian putih dengan tambahan Alkalite pembersih noda agar tetap cerah cemerlang.',             'price' => 8000,  'daily_quota' => 80,  'image_path' => 'assets/images/docs/bahan-alkalite-1.jpg',        'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Baju Putih (Cuci + Setrika)',       'category' => 'kiloan',      'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Cuci khusus baju putih anti kusam dengan Alkalite ditambah setrika licin dan parfum tahan lama.',                 'price' => 10000, 'daily_quota' => 80,  'image_path' => 'assets/images/docs/bahan-alkalite-2.jpg',        'allow_fragrance_choice' => 1, 'is_available' => 1],
            // Express & Kilat (Kartu Ilustrasi Khusus)
            ['name' => 'Cuci + Lipat Express (1 Hari)',     'category' => 'express',     'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '1 Hari',   'description' => 'Proses prioritas selesai 24 jam. Bersih, wangi, terlipat rapi.',                                               'price' => 7000,  'daily_quota' => 100, 'image_path' => 'uploads/services/lw-express-lipat.svg',  'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci + Gosok Express (1 Hari)',     'category' => 'express',     'unit_label' => 'kg',  'min_qty' => '1.00',  'estimated_duration' => '1 Hari',   'description' => 'Cuci komplit + setrika prioritas selesai dalam 1 hari kerja.',                                                  'price' => 9000,  'daily_quota' => 100, 'image_path' => 'uploads/services/lw-express-gosok.svg',  'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci + Lipat Kilat 6 Jam',          'category' => 'express',     'unit_label' => 'kg',  'min_qty' => '3.00',  'estimated_duration' => '6 Jam',    'description' => 'Layanan super cepat selesai dalam 6 jam (minimal order 3 kg sesuai ketentuan Laundry Wijaya).',                  'price' => 8000,  'daily_quota' => 60,  'image_path' => 'uploads/services/lw-kilat-lipat.svg',    'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Cuci + Gosok Kilat 6 Jam',          'category' => 'express',     'unit_label' => 'kg',  'min_qty' => '3.00',  'estimated_duration' => '6 Jam',    'description' => 'Cuci bersih, kering, setrika rapi, dan wangi siap pakai dalam 6 jam (minimal 3 kg).',                           'price' => 11000, 'daily_quota' => 60,  'image_path' => 'uploads/services/lw-kilat-gosok.svg',    'allow_fragrance_choice' => 1, 'is_available' => 1],
            // Satuan (Kartu Ilustrasi Khusus)
            ['name' => 'Jas Sepasang (Satuan)',             'category' => 'satuan',      'unit_label' => 'pcs', 'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Perawatan lembut jas dan celana bahan tanpa merusak struktur kain.',                                             'price' => 25000, 'daily_quota' => 40,  'image_path' => 'uploads/services/lw-jas.svg',            'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Kebaya / Songket (Satuan)',         'category' => 'satuan',      'unit_label' => 'pcs', 'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Pencucian khusus busana payet, kebaya, dan songket agar motif tetap awet.',                                    'price' => 10000, 'daily_quota' => 50,  'image_path' => 'uploads/services/lw-kebaya.svg',         'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Selimut Sedang / Besar',            'category' => 'satuan',      'unit_label' => 'pcs', 'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Pencucian menyeluruh selimut ukuran sedang hingga besar bebas tungau dan harum segar.',                          'price' => 15000, 'daily_quota' => 50,  'image_path' => 'uploads/services/lw-selimut.svg',        'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Bed Cover Besar',                   'category' => 'satuan',      'unit_label' => 'pcs', 'min_qty' => '1.00',  'estimated_duration' => '3 Hari',   'description' => 'Cuci & pengeringan maksimal untuk bed cover ukuran besar agar tetap mengembang dan lembut.',                     'price' => 25000, 'daily_quota' => 35,  'image_path' => 'uploads/services/lw-bedcover.svg',       'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Sprei Cuci + Gosok 1 Set',          'category' => 'satuan',      'unit_label' => 'pcs', 'min_qty' => '1.00',  'estimated_duration' => '2-3 Hari', 'description' => 'Cuci bersih dan setrika sprei beserta sarung bantal & guling.',                                                  'price' => 10000, 'daily_quota' => 60,  'image_path' => 'uploads/services/lw-sprei.svg',          'allow_fragrance_choice' => 1, 'is_available' => 1],
            // Paket Hemat (Kartu Ilustrasi Khusus)
            ['name' => 'Paket Anak Kos 5 Kg (Cuci+Gosok)',  'category' => 'paket_hemat', 'unit_label' => 'kg',  'min_qty' => '5.00',  'estimated_duration' => '2 Hari',   'description' => 'Tarif spesial Rp 6.500/kg untuk cucian mingguan minimal 5 kg. Sudah termasuk setrika & parfum pilihan.',          'price' => 6500,  'daily_quota' => 120, 'image_path' => 'uploads/services/lw-paket-kos.svg',      'allow_fragrance_choice' => 1, 'is_available' => 1],
            ['name' => 'Paket Keluarga 10 Kg + Alkalite',   'category' => 'paket_hemat', 'unit_label' => 'kg',  'min_qty' => '10.00', 'estimated_duration' => '2 Hari',   'description' => 'Tarif ekonomis keluarga minimal 10 kg dengan bonus pembersih noda Alkalite untuk pakaian anak & kerja.',        'price' => 6200,  'daily_quota' => 100, 'image_path' => 'uploads/services/lw-paket-keluarga.svg', 'allow_fragrance_choice' => 1, 'is_available' => 1],
        ];
        foreach ($services as &$srv) {
            $srv['created_at'] = date('Y-m-d H:i:s', strtotime('-150 days'));
            $srv['updated_at'] = $now;
        }
        unset($srv);
        $db->table('services')->insertBatch($services);

        // 4. Promotions (All RFM Segments + Non-Member)
        $startPromo = date('Y-m-d', strtotime('-45 days'));
        $endPromo   = date('Y-m-d', strtotime('+90 days'));
        $db->table('promotions')->insertBatch([
            ['code' => 'CHAMP20',     'title' => 'Diskon Eksklusif Member Prioritas 20%', 'description' => 'Apresiasi spesial untuk pelanggan paling aktif yang setia mencuci di Laundry Wijaya.', 'discount_type' => 'percent', 'discount_value' => 20, 'min_purchase' => 25000, 'target_segment' => 'champions',  'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'LOYAL10',     'title' => 'Voucher Pelanggan Setia 10%',           'description' => 'Potongan 10% khusus pelanggan setia untuk layanan cuci gosok maupun express.',         'discount_type' => 'percent', 'discount_value' => 10, 'min_purchase' => 20000, 'target_segment' => 'loyal',      'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'POTEN5K',     'title' => 'Hemat Rp 5.000 Cuci Berikutnya',        'description' => 'Potongan langsung Rp 5.000 agar cucian rutin Anda makin hemat dan praktis.',              'discount_type' => 'fixed',   'discount_value' => 5000, 'min_purchase' => 20000, 'target_segment' => 'potential',  'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'WINBACK15',   'title' => 'Promo Kangen Spesial 15%',              'description' => 'Kami rindu kunjungan Anda! Nikmati diskon spesial 15% untuk pesanan berikutnya.',         'discount_type' => 'percent', 'discount_value' => 15, 'min_purchase' => 15000, 'target_segment' => 'at_risk',    'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'WIJAYAUMUM',  'title' => 'Potongan Rp 3.000 Semua Pelanggan',     'description' => 'Promo hemat untuk seluruh pelanggan terdaftar Laundry Wijaya.',                           'discount_type' => 'fixed',   'discount_value' => 3000, 'min_purchase' => 15000, 'target_segment' => 'all',        'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'NONMEMBER3K', 'title' => 'Voucher Hemat Pelanggan Baru Rp 3K',    'description' => 'Potongan perkenalan Rp 3.000 untuk transaksi pertama atau pemesanan langsung di outlet.', 'discount_type' => 'fixed',   'discount_value' => 3000, 'min_purchase' => 15000, 'target_segment' => 'non_member', 'start_date' => $startPromo, 'end_date' => $endPromo, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Sales Targets (6 Months)
        $targets = [110000, 420000, 410000, 435000, 440000, 465000];
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime(date('Y-m-01') . " -{$i} months");
            $db->table('sales_targets')->insert([
                'period_year'   => (int) date('Y', $ts),
                'period_month'  => (int) date('n', $ts),
                'target_amount' => $targets[5 - $i],
                'updated_by'    => 1,
                'updated_at'    => $now,
            ]);
        }

        // 6. Historical Completed Orders (~82 transaksi) + 5 Active Demo Orders
        $customerSchedules = [
            // Champions
            ['user_id' => 3,  'name' => 'Dinda Ashary',      'addr' => 'Simpang Desa Gajah Dusun II',         'days' => [145, 130, 115, 100, 85, 70, 52, 35, 20, 10, 4], 'service' => 4, 'qty' => 4.0, 'price' => 7000, 'promo' => 1],
            ['user_id' => 4,  'name' => 'Rina Amelia',       'addr' => 'Desa Gajah, Kec. Meranti',            'days' => [140, 122, 105, 88, 72, 55, 38, 22, 11, 5],     'service' => 4, 'qty' => 4.0, 'price' => 7000, 'promo' => 1],
            ['user_id' => 5,  'name' => 'Putri Ayu Lestari', 'addr' => 'Perumahan Graha Simpang Gajah',       'days' => [138, 120, 102, 84, 68, 50, 32, 18, 9, 3],      'service' => 9, 'qty' => 3.5, 'price' => 9000, 'promo' => 1],
            // Loyal
            ['user_id' => 6,  'name' => 'Rafi Hidayat',      'addr' => 'Kos Mahasiswa Jl. Lintas Desa Gajah', 'days' => [132, 108, 82, 56, 30, 10],                      'service' => 17, 'qty' => 5.0, 'price' => 6500, 'promo' => 2],
            ['user_id' => 7,  'name' => 'Budi Santoso',      'addr' => 'Air Batu, Kab. Asahan',               'days' => [135, 112, 88, 64, 40, 16, 8],                   'service' => 4,  'qty' => 4.0, 'price' => 7000, 'promo' => 2],
            ['user_id' => 8,  'name' => 'Fajar Pratama',     'addr' => 'Kisaran Timur, Kab. Asahan',          'days' => [128, 102, 76, 50, 26, 12],                      'service' => 3,  'qty' => 4.5, 'price' => 6000, 'promo' => 2],
            // Potential
            ['user_id' => 9,  'name' => 'Sari Dewi',         'addr' => 'Sei Dadap, Kab. Asahan',              'days' => [88, 22],                                        'service' => 4,  'qty' => 4.0, 'price' => 7000, 'promo' => 3],
            ['user_id' => 10, 'name' => 'Indah Permata',     'addr' => 'Simpang Empat, Kab. Asahan',          'days' => [92, 52, 20],                                    'service' => 8,  'qty' => 3.5, 'price' => 7000, 'promo' => 3],
            // At Risk
            ['user_id' => 11, 'name' => 'Nadia Khairani',    'addr' => 'Pulau Rakyat, Kab. Asahan',           'days' => [110, 42],                                       'service' => 14, 'qty' => 2.0, 'price' => 15000, 'promo' => 5],
            ['user_id' => 12, 'name' => 'Dimas Saputra',     'addr' => 'Rawang Panca Arga, Asahan',           'days' => [118, 48],                                       'service' => 12, 'qty' => 1.0, 'price' => 25000, 'promo' => 5],
            // Lost
            ['user_id' => 13, 'name' => 'Wulan Safitri',     'addr' => 'Meranti, Kab. Asahan',                'days' => [90],                                            'service' => 3,  'qty' => 3.0, 'price' => 6000, 'promo' => null],
            ['user_id' => 14, 'name' => 'Hendri Gunawan',    'addr' => 'Kisaran Barat, Kab. Asahan',          'days' => [98],                                            'service' => 4,  'qty' => 3.0, 'price' => 7000, 'promo' => null],
        ];

        $fragrances = ['Reverie Night Lady', 'Reverie Stronger', 'Superzet Magic-Acha'];
        $seq        = 1;

        foreach ($customerSchedules as $cs) {
            foreach ($cs['days'] as $idx => $daysAgo) {
                $dtStr    = date('Y-m-d', strtotime("-{$daysAgo} days")) . ' ' . sprintf('%02d:%02d:00', 9 + ($seq % 10), ($seq * 7) % 55);
                $readyStr = date('Y-m-d H:i:s', strtotime($dtStr . ' +2 days'));
                $inv      = 'LWJ-' . date('Ymd', strtotime($dtStr)) . '-' . sprintf('%04d', $seq);
                $isPickup = ($seq % 3 === 0);
                $isWalkIn = ($seq % 5 === 0);
                $payMeth  = ($seq % 3 === 0) ? 'qris' : (($seq % 2 === 0) ? 'transfer' : 'cod');
                $shipCost = ($isWalkIn || $isPickup) ? 0 : 5000;

                $subtotal = (int) round($cs['qty'] * $cs['price']);
                $promoId  = ($idx >= count($cs['days']) - 2 && $cs['promo']) ? $cs['promo'] : null;
                $disc     = 0;
                if ($promoId === 1) {
                    $disc = (int) round($subtotal * 0.20);
                } elseif ($promoId === 2) {
                    $disc = (int) round($subtotal * 0.10);
                } elseif ($promoId === 3) {
                    $disc = 5000;
                } elseif ($promoId === 5) {
                    $disc = 3000;
                }
                $total = max(0, $subtotal - $disc) + $shipCost;

                $db->table('orders')->insert([
                    'invoice_code'       => $inv,
                    'user_id'            => $cs['user_id'],
                    'customer_name'      => $cs['name'],
                    'promotion_id'       => $promoId,
                    'order_channel'      => $isWalkIn ? 'walk_in' : 'online',
                    'fulfillment_type'   => ($isWalkIn || $isPickup) ? 'pickup' : 'delivery',
                    'courier_service'    => ($isWalkIn || $isPickup) ? null : 'Kurir Jemput-Antar Desa Gajah',
                    'shipping_cost'      => $shipCost,
                    'shipping_address'   => $cs['addr'],
                    'estimated_ready_at' => $readyStr,
                    'tracking_note'      => ($isWalkIn || $isPickup) ? 'Cucian selesai dan diambil langsung di Laundry Wijaya.' : 'Cucian bersih wangi telah diantar dan diterima pelanggan.',
                    'payment_method'     => $payMeth,
                    'payment_status'     => 'paid',
                    'transfer_bank'      => $payMeth === 'transfer' ? 'bca' : null,
                    'payment_proof'      => $payMeth !== 'cod' ? 'uploads/payments/demo-bukti-transfer.svg' : null,
                    'subtotal'           => $subtotal,
                    'discount_amount'    => $disc,
                    'total_amount'       => $total,
                    'status'             => 'completed',
                    'paid_at'            => $dtStr,
                    'received_at'        => $readyStr,
                    'created_at'         => $dtStr,
                    'updated_at'         => $readyStr,
                ]);
                $orderId = (int) $db->insertID();

                $unitLabel = in_array($cs['service'], [12, 13, 14, 15, 16], true) ? 'pcs' : 'kg';
                $db->table('order_items')->insert([
                    'order_id'         => $orderId,
                    'service_id'       => $cs['service'],
                    'quantity'         => number_format($cs['qty'], 2, '.', ''),
                    'unit_label'       => $unitLabel,
                    'unit_price'       => $cs['price'],
                    'item_subtotal'    => $subtotal,
                    'fragrance_option' => $fragrances[$seq % 3],
                    'extra_treatment'  => ($seq % 4 === 0) ? 'Alkalite Anti Noda' : 'Standar Liquid Deterjen',
                    'notes'            => '1 Mesin 1 Pelanggan',
                ]);
                $seq++;
            }
        }

        // Walk-in Kasir POS history across 6 months (18 orders)
        $walkInDays  = [150, 135, 120, 105, 92, 78, 65, 50, 38, 25, 18, 12, 9, 6, 5, 4, 2, 1];
        $walkInNames = ['Ibu Yanti', 'Pak Hendra', 'Kak Rizky', 'Ibu Marlina', 'Bang Andre', 'Kak Sinta', 'Pak Darmawan', 'Ibu Ratna', 'Kak Yoga', 'Ibu Nurul', 'Pak Ilham', 'Kak Melati', 'Ibu Kartika', 'Bang Feri', 'Kak Nia', 'Pak Syahrul', 'Ibu Halimah', 'Kak Bagus'];
        foreach ($walkInDays as $wIdx => $daysAgo) {
            $dtStr = date('Y-m-d', strtotime("-{$daysAgo} days")) . ' ' . sprintf('%02d:30:00', 10 + ($wIdx % 9));
            $inv   = 'LWJ-' . date('Ymd', strtotime($dtStr)) . '-' . sprintf('%04d', $seq);
            $db->table('orders')->insert([
                'invoice_code'       => $inv,
                'user_id'            => null,
                'customer_name'      => $walkInNames[$wIdx % count($walkInNames)],
                'promotion_id'       => ($wIdx % 6 === 0) ? 6 : null,
                'order_channel'      => 'walk_in',
                'fulfillment_type'   => 'pickup',
                'courier_service'    => null,
                'shipping_cost'      => 0,
                'shipping_address'   => 'Outlet Laundry Wijaya — Simpang Desa Gajah',
                'estimated_ready_at' => date('Y-m-d H:i:s', strtotime($dtStr . ' +2 days')),
                'tracking_note'      => 'Transaksi kasir langsung selesai diambil.',
                'payment_method'     => 'cod',
                'payment_status'     => 'paid',
                'subtotal'           => 28000,
                'discount_amount'    => ($wIdx % 6 === 0) ? 3000 : 0,
                'total_amount'       => ($wIdx % 6 === 0) ? 25000 : 28000,
                'status'             => 'completed',
                'paid_at'            => $dtStr,
                'received_at'        => $dtStr,
                'created_at'         => $dtStr,
                'updated_at'         => $dtStr,
            ]);
            $orderId = (int) $db->insertID();
            $db->table('order_items')->insert([
                'order_id'         => $orderId,
                'service_id'       => 4,
                'quantity'         => '4.00',
                'unit_label'       => 'kg',
                'unit_price'       => 7000,
                'item_subtotal'    => 28000,
                'fragrance_option' => $fragrances[$wIdx % 3],
                'extra_treatment'  => 'Standar Liquid Deterjen',
                'notes'            => 'Kasir Langsung',
            ]);
            $seq++;
        }

        // 5 Active Demo Orders showcasing every stage & payment verification flow
        $activeOrders = [
            // Dinda: ready_for_pickup -> ready to test "Pesanan Diterima" button
            [
                'user_id' => 3, 'customer_name' => 'Dinda Ashary', 'channel' => 'online', 'fulfillment' => 'pickup',
                'courier' => null, 'ship_cost' => 0, 'addr' => 'Ambil langsung di Outlet Laundry Wijaya',
                'pay_method' => 'qris', 'pay_status' => 'paid', 'bank' => null, 'proof' => 'uploads/payments/demo-bukti-transfer.svg',
                'status' => 'ready_for_pickup', 'note' => 'Pakaian sudah selesai disetrika, wangi Reverie Night Lady, dan siap diambil.',
                'service_id' => 4, 'qty' => '4.00', 'unit' => 'kg', 'price' => 7000, 'hours_ago' => 14,
            ],
            // Rina: delivering
            [
                'user_id' => 4, 'customer_name' => 'Rina Amelia', 'channel' => 'online', 'fulfillment' => 'delivery',
                'courier' => 'Kurir Jemput-Antar Desa Gajah', 'ship_cost' => 5000, 'addr' => 'Desa Gajah, Kec. Meranti',
                'pay_method' => 'cod', 'pay_status' => 'unpaid', 'bank' => null, 'proof' => null,
                'status' => 'delivering', 'note' => 'Kurir sedang mengantar cucian rapi ke alamat Desa Gajah.',
                'service_id' => 9, 'qty' => '3.00', 'unit' => 'kg', 'price' => 9000, 'hours_ago' => 10,
            ],
            // Rafi: pending Transfer WITH uploaded payment proof -> ready for Admin Lightbox verification
            [
                'user_id' => 6, 'customer_name' => 'Rafi Hidayat', 'channel' => 'online', 'fulfillment' => 'pickup',
                'courier' => null, 'ship_cost' => 0, 'addr' => 'Ambil langsung di Outlet Laundry Wijaya',
                'pay_method' => 'transfer', 'pay_status' => 'unpaid', 'bank' => 'bca', 'proof' => 'uploads/payments/demo-bukti-transfer.svg',
                'status' => 'pending', 'note' => 'Bukti transfer ke Bank BCA telah diunggah, menunggu verifikasi Admin.',
                'service_id' => 17, 'qty' => '5.00', 'unit' => 'kg', 'price' => 6500, 'hours_ago' => 2,
            ],
            // Sari: washing
            [
                'user_id' => 9, 'customer_name' => 'Sari Dewi', 'channel' => 'online', 'fulfillment' => 'delivery',
                'courier' => 'Kurir Jemput-Antar Desa Gajah', 'ship_cost' => 5000, 'addr' => 'Sei Dadap, Kab. Asahan',
                'pay_method' => 'transfer', 'pay_status' => 'paid', 'bank' => 'mandiri', 'proof' => 'uploads/payments/demo-bukti-transfer.svg',
                'status' => 'washing', 'note' => 'Pembayaran terverifikasi. Pakaian sedang dalam proses pencucian (1 Mesin 1 Pelanggan).',
                'service_id' => 4, 'qty' => '4.00', 'unit' => 'kg', 'price' => 7000, 'hours_ago' => 5,
            ],
            // Putri: ironing
            [
                'user_id' => 5, 'customer_name' => 'Putri Ayu Lestari', 'channel' => 'online', 'fulfillment' => 'pickup',
                'courier' => null, 'ship_cost' => 0, 'addr' => 'Ambil langsung di Outlet Laundry Wijaya',
                'pay_method' => 'cod', 'pay_status' => 'unpaid', 'bank' => null, 'proof' => null,
                'status' => 'ironing', 'note' => 'Pakaian sudah dikeringkan dan sedang tahap penyetrikaan uap + parfum.',
                'service_id' => 10, 'qty' => '3.50', 'unit' => 'kg', 'price' => 8000, 'hours_ago' => 4,
            ],
        ];

        foreach ($activeOrders as $aoIdx => $ao) {
            $createdAt = date('Y-m-d H:i:s', strtotime('-' . $ao['hours_ago'] . ' hours'));
            $inv       = 'LWJ-' . date('Ymd') . '-' . sprintf('%04d', $seq);
            $sub       = (int) round((float) $ao['qty'] * $ao['price']);
            $tot       = $sub + $ao['ship_cost'];

            $db->table('orders')->insert([
                'invoice_code'       => $inv,
                'user_id'            => $ao['user_id'],
                'customer_name'      => $ao['customer_name'],
                'promotion_id'       => null,
                'order_channel'      => $ao['channel'],
                'fulfillment_type'   => $ao['fulfillment'],
                'courier_service'    => $ao['courier'],
                'shipping_cost'      => $ao['ship_cost'],
                'shipping_address'   => $ao['addr'],
                'estimated_ready_at' => date('Y-m-d H:i:s', strtotime('+2 days')),
                'tracking_note'      => $ao['note'],
                'payment_method'     => $ao['pay_method'],
                'payment_status'     => $ao['pay_status'],
                'transfer_bank'      => $ao['bank'],
                'payment_proof'      => $ao['proof'],
                'subtotal'           => $sub,
                'discount_amount'    => 0,
                'total_amount'       => $tot,
                'status'             => $ao['status'],
                'paid_at'            => $ao['pay_status'] === 'paid' ? $createdAt : null,
                'received_at'        => null,
                'created_at'         => $createdAt,
                'updated_at'         => $now,
            ]);
            $orderId = (int) $db->insertID();
            $db->table('order_items')->insert([
                'order_id'         => $orderId,
                'service_id'       => $ao['service_id'],
                'quantity'         => $ao['qty'],
                'unit_label'       => $ao['unit'],
                'unit_price'       => $ao['price'],
                'item_subtotal'    => $sub,
                'fragrance_option' => $fragrances[$aoIdx % 3],
                'extra_treatment'  => 'Alkalite Anti Noda',
                'notes'            => '1 Mesin 1 Pelanggan',
            ]);
            $seq++;
        }

        // 7. Sample Order Ratings + Admin/Owner Replies
        $db->table('order_ratings')->insertBatch([
            ['order_id' => 11, 'user_id' => 3, 'rating' => 5, 'review_text' => 'Cucian bersih banget, wangi Reverie Night Lady tahan seharian, lipatan rapi dan tidak pernah tertukar!', 'admin_reply' => 'Terima kasih Kak Dinda! Ditunggu order berikutnya di Laundry Wijaya.', 'replied_by' => 1, 'replied_role' => 'owner', 'replied_at' => $now, 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
            ['order_id' => 21, 'user_id' => 4, 'rating' => 5, 'review_text' => 'Pelayanan cepat, kemarin pakai yang express 1 hari langsung selesai tepat waktu.',                          'admin_reply' => 'Siap Kak Rina, terima kasih sudah mempercayakan cuciannya kepada kami.',  'replied_by' => 2, 'replied_role' => 'admin', 'replied_at' => $now, 'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))],
            ['order_id' => 31, 'user_id' => 5, 'rating' => 5, 'review_text' => 'Noda membandel di kemeja putih hilang pakai treatment Alkalite. Mantap!',                                 'admin_reply' => null, 'replied_by' => null, 'replied_role' => null, 'replied_at' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))],
            ['order_id' => 37, 'user_id' => 6, 'rating' => 4, 'review_text' => 'Paket anak kos 5 kg sangat hemat dan wanginya enak. Tinggal klik pesan dari web.',                        'admin_reply' => null, 'replied_by' => null, 'replied_role' => null, 'replied_at' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))],
        ]);

        // 8. Sample Abandoned Carts (Customer Carts for CRM Monitoring)
        $db->table('customer_carts')->insertBatch([
            [
                'user_id'    => 9, // Sari
                'cart_json'  => json_encode([[
                    'key'        => md5('4|Reverie Stronger'),
                    'service_id' => 4,
                    'name'       => 'Cuci + Gosok (Setrika) Reguler',
                    'price'      => 7000,
                    'unit_label' => 'kg',
                    'qty'        => 4.0,
                    'fragrance'  => 'Reverie Stronger',
                    'treatment'  => 'Standar Liquid Deterjen',
                    'notes'      => 'Pisahkan baju putih',
                ]]),
                'item_count' => 1,
                'subtotal'   => 28000,
                'updated_at' => date('Y-m-d H:i:s', strtotime('-35 minutes')),
            ],
            [
                'user_id'    => 11, // Nadia (At Risk)
                'cart_json'  => json_encode([[
                    'key'        => md5('15|Superzet Magic-Acha'),
                    'service_id' => 15,
                    'name'       => 'Bed Cover Besar',
                    'price'      => 25000,
                    'unit_label' => 'pcs',
                    'qty'        => 1.0,
                    'fragrance'  => 'Superzet Magic-Acha',
                    'treatment'  => 'Alkalite Anti Noda',
                    'notes'      => '',
                ]]),
                'item_count' => 1,
                'subtotal'   => 25000,
                'updated_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
        ]);

        // 9. Sample Real-Time Notifications
        $db->table('notifications')->insertBatch([
            ['user_id' => null, 'recipient_role' => 'admin',    'title' => 'Bukti Transfer Masuk', 'message' => 'Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.',                     'link_url' => 'admin/transaksi', 'type' => 'warning', 'is_read' => 0, 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
            ['user_id' => null, 'recipient_role' => 'owner',    'title' => 'Bukti Transfer Masuk', 'message' => 'Rafi Hidayat mengunggah bukti transfer BCA Rp 32.500.',                     'link_url' => 'owner/transaksi', 'type' => 'info',    'is_read' => 0, 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
            ['user_id' => null, 'recipient_role' => 'cs',       'title' => 'Tiket Komplain Baru',  'message' => 'Dinda Ashary melaporkan keluhan via Instagram DM terkait jadwal antar.',     'link_url' => 'cs/komplain',     'type' => 'warning', 'is_read' => 0, 'created_at' => date('Y-m-d H:i:s', strtotime('-40 minutes'))],
            ['user_id' => 3,    'recipient_role' => 'customer', 'title' => 'Cucian Siap Diambil',  'message' => 'Cucian Anda sudah selesai disetrika dan wangi! Silakan ambil di outlet.', 'link_url' => 'user/pesanan',    'type' => 'success', 'is_read' => 0, 'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))],
        ]);

        // 10. Sample Customer Interactions (Poin 2)
        if ($db->tableExists('customer_interactions')) {
            $db->table('customer_interactions')->insertBatch([
                ['user_id' => 3,  'staff_id' => 15, 'channel' => 'whatsapp',  'interaction_type' => 'janji',     'subject' => 'Janji antar cucian express sore pukul 17.00 WIB', 'notes' => 'Kak Dinda minta parfum Reverie Night Lady ekstra.', 'follow_up_date' => date('Y-m-d H:i:s', strtotime('+3 hours')), 'status' => 'scheduled', 'created_at' => date('Y-m-d H:i:s', strtotime('-4 hours')), 'updated_at' => $now],
                ['user_id' => 10, 'staff_id' => 15, 'channel' => 'instagram', 'interaction_type' => 'penawaran', 'subject' => 'Penawaran Paket Keluarga Hemat 10 Kg', 'notes' => 'Pelanggan sedang membandingkan harga paket.', 'follow_up_date' => date('Y-m-d H:i:s', strtotime('+1 day')), 'status' => 'open', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')), 'updated_at' => $now],
                ['user_id' => 11, 'staff_id' => 15, 'channel' => 'whatsapp',  'interaction_type' => 'follow_up', 'subject' => 'Follow-up pelanggan pasif >40 hari dengan kode WINBACK15', 'notes' => 'Sudah dikirim pesan WA ramah dan voucher.', 'follow_up_date' => null, 'status' => 'done', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')), 'updated_at' => $now],
                ['user_id' => 6,  'staff_id' => 2,  'channel' => 'outlet',    'interaction_type' => 'chat',      'subject' => 'Konfirmasi bukti transfer BCA Rp 32.500', 'notes' => 'Pelanggan menitipkan catatan pemisahan pakaian olahraga.', 'follow_up_date' => null, 'status' => 'done', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')), 'updated_at' => $now],
            ]);
        }

        // 11. Sample Complaints + Replies (Poin 4, B.2, C.1, C.2)
        if ($db->tableExists('complaints')) {
            $dayCode = date('Ymd');
            $db->table('complaints')->insertBatch([
                [
                    'ticket_code' => "TKT-{$dayCode}-001",
                    'user_id'     => 3, // Dinda (VIP) via Portal Web
                    'order_id'    => 11,
                    'channel'     => 'web',
                    'category'    => 'Noda / Bau',
                    'subject'     => 'Kemeja putih masih terdapat sedikit bekas tinta di saku',
                    'description' => 'Mohon bantuannya untuk treatment ulang ringan pada bagian saku kemeja putih faktur terakhir.',
                    'priority'    => 'tinggi',
                    'status'      => 'diproses',
                    'assigned_to' => 15,
                    'resolved_at' => null,
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-3 hours')),
                    'updated_at'  => $now,
                ],
                [
                    'ticket_code' => "TKT-{$dayCode}-002",
                    'user_id'     => 3, // Dinda yang sama melapor via Instagram (Demo B.2 Gabung Lintas Kanal!)
                    'order_id'    => 11,
                    'channel'     => 'instagram',
                    'category'    => 'Layanan Kurir',
                    'subject'     => 'Konfirmasi ulang jam pengantaran setelah treatment',
                    'description' => 'DM Instagram dari @dinda.ashary menanyakan apakah setelah treatment ulang bisa diantar sore ini.',
                    'priority'    => 'normal',
                    'status'      => 'terbuka',
                    'assigned_to' => 15,
                    'resolved_at' => null,
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-40 minutes')),
                    'updated_at'  => $now,
                ],
                [
                    'ticket_code' => "TKT-{$dayCode}-003",
                    'user_id'     => 6, // Rafi via WhatsApp (Selesai)
                    'order_id'    => 37,
                    'channel'     => 'whatsapp',
                    'category'    => 'Pembayaran / Nota',
                    'subject'     => 'Klaim poin loyalitas paket anak kos belum muncul',
                    'description' => 'Pelanggan bertanya via WA mengenai pembaruan poin setelah pembayaran lunas.',
                    'priority'    => 'rendah',
                    'status'      => 'selesai',
                    'assigned_to' => 15,
                    'resolved_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-2 days')),
                    'updated_at'  => $now,
                ],
            ]);

            $db->table('complaint_replies')->insertBatch([
                ['complaint_id' => 1, 'sender_id' => 15, 'sender_role' => 'cs',       'channel' => 'web',      'message' => 'Siap Kak Dinda (Member VIP), kemeja putih langsung kami lakukan treatment anti-noda Alkalite gratis hari ini ya.', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
                ['complaint_id' => 1, 'sender_id' => 3,  'sender_role' => 'customer', 'channel' => 'web',      'message' => 'Baik Kak Maya, terima kasih atas respons cepatnya!',                                                             'created_at' => date('Y-m-d H:i:s', strtotime('-90 minutes'))],
                ['complaint_id' => 3, 'sender_id' => 15, 'sender_role' => 'cs',       'channel' => 'whatsapp', 'message' => 'Sudah kami sinkronkan ya Kak Rafi, total 19 poin loyalitas sudah aktif di profil member Anda.',                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
            ]);
        }

        // 12. Sample Omnichannel Messages (Poin 9)
        if ($db->tableExists('omnichannel_messages')) {
            $db->table('omnichannel_messages')->insertBatch([
                ['user_id' => 3,    'channel' => 'instagram',    'direction' => 'inbound',  'sender_name' => 'Dinda Ashary',    'sender_contact' => 'dinda@gmail.com',  'subject' => 'Jadwal Antar Treatment',      'message' => 'Kak, kalau sudah bersih boleh diantar pukul 17.00 ya.', 'status' => 'unread',  'replied_by' => null, 'complaint_id' => 2,    'created_at' => date('Y-m-d H:i:s', strtotime('-40 minutes'))],
                ['user_id' => 9,    'channel' => 'live_chat',    'direction' => 'inbound',  'sender_name' => 'Sari Dewi',       'sender_contact' => 'sari@gmail.com',   'subject' => 'Live Chat Web',               'message' => 'Halo kak, apakah bed cover besar bisa selesai dalam 2 hari?', 'status' => 'replied', 'replied_by' => 15, 'complaint_id' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours'))],
                ['user_id' => 9,    'channel' => 'live_chat',    'direction' => 'outbound', 'sender_name' => 'Maya CS & Sales', 'sender_contact' => 'sari@gmail.com',   'subject' => 'Re: Live Chat Web',           'message' => 'Bisa Kak Sari! Bed cover besar estimasi 1–2 hari kerja dan sudah wangi parfum pilihan.', 'status' => 'replied', 'replied_by' => 15, 'complaint_id' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
                ['user_id' => 11,   'channel' => 'whatsapp',     'direction' => 'inbound',  'sender_name' => 'Nadia Khairani',  'sender_contact' => '085261223344',     'subject' => 'Tanya Kode Promo Win-Back',   'message' => 'Kak kode WINBACK15 masih berlaku sampai kapan ya?', 'status' => 'unread', 'replied_by' => null, 'complaint_id' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-55 minutes'))],
                ['user_id' => null, 'channel' => 'contact_form', 'direction' => 'inbound',  'sender_name' => 'Bagas Prakoso',   'sender_contact' => 'bagas@yahoo.com',  'subject' => 'Tanya Kerjasama Laundry Kos', 'message' => 'Halo Laundry Wijaya, apakah tersedia paket langganan bulanan untuk 15 kamar kos?', 'status' => 'unread', 'replied_by' => null, 'complaint_id' => null, 'created_at' => date('Y-m-d H:i:s', strtotime('-25 minutes'))],
            ]);
        }

        // 13. Sample Email Logs Outbox (Poin 8 - data historis -3 s/d -5 hari; hari ini tetap fresh untuk demo auto-trigger)
        if ($db->tableExists('email_logs')) {
            $db->table('email_logs')->insertBatch([
                [
                    'user_id'         => 13,
                    'order_id'        => null,
                    'trigger_type'    => 'inactive_30d',
                    'recipient_email' => 'wulan@gmail.com',
                    'subject'         => 'Promo Kangen 15% (WINBACK15) Khusus Untuk Anda!',
                    'body_html'       => '<p>Halo Kak <strong>Wulan Safitri</strong>,</p><p>Sudah lama belum mencuci di Laundry Wijaya. Gunakan kode <strong>WINBACK15</strong> untuk diskon 15%.</p>',
                    'delivery_mode'   => 'outbox_sim',
                    'status'          => 'simulated',
                    'created_at'      => date('Y-m-d H:i:s', strtotime('-4 days')),
                ],
                [
                    'user_id'         => 3,
                    'order_id'        => 11,
                    'trigger_type'    => 'complaint_alert',
                    'recipient_email' => 'owner@laundrywijaya.com',
                    'subject'         => '[Alert E-CRM] Tiket Komplain Baru - Dinda Ashary',
                    'body_html'       => '<p>Tiket komplain baru diterima dari Member VIP <strong>Dinda Ashary</strong> melalui Portal Web.</p>',
                    'delivery_mode'   => 'outbox_sim',
                    'status'          => 'simulated',
                    'created_at'      => date('Y-m-d H:i:s', strtotime('-3 hours')),
                ],
            ]);
        }

        // 14. Sample Activity Logs (Poin 10)
        if ($db->tableExists('activity_logs')) {
            $db->table('activity_logs')->insertBatch([
                ['user_id' => 1,  'actor_name' => 'Saskia (Owner)',     'actor_role' => 'owner', 'module' => 'auth',      'action' => 'login',         'target_table' => 'users',      'target_id' => 1, 'description' => 'Saskia (Owner) masuk ke dashboard analitik.',                  'ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-5 hours'))],
                ['user_id' => 15, 'actor_name' => 'Maya CS & Sales',    'actor_role' => 'cs',    'module' => 'complaint', 'action' => 'reply',         'target_table' => 'complaints', 'target_id' => 1, 'description' => 'CS membalas tiket komplain Dinda Ashary & set status Diproses.','ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
                ['user_id' => 2,  'actor_name' => 'Admin Kasir Wijaya', 'actor_role' => 'admin', 'module' => 'customer',  'action' => 'update',        'target_table' => 'users',      'target_id' => 9, 'description' => 'Admin memperbarui tahap Sales Pipeline Sari Dewi ke DEAL.',    'ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
            ]);
        }
    }
}
