<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreProfileModel extends Model
{
    protected $table         = 'store_profiles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'store_name',
        'owner_name',
        'tagline',
        'address',
        'maps_url',
        'operating_hours',
        'contact_whatsapp',
        'contact_whatsapp_2',
        'contact_email',
        'contact_instagram',
        'bank_accounts_json',
        'qris_image_path',
        'qris_nmid',
        'rfm_config_json',
        'automation_config_json',
        'history_text',
        'vision_text',
        'mission_text',
        'updated_at',
    ];

    public static function defaultRfmConfig(): array
    {
        return [
            'recency'   => ['s5' => 7, 's4' => 14, 's3' => 30, 's2' => 60],
            'frequency' => ['s5' => 10, 's4' => 6, 's3' => 3, 's2' => 2],
            'monetary'  => ['s5' => 250000, 's4' => 150000, 's3' => 75000, 's2' => 30000],
        ];
    }

    public static function defaultBankAccounts(): array
    {
        return [
            'bca'     => ['name' => 'Bank BCA', 'account' => '5400-8812-3150', 'holder' => 'Saskia (Laundry Wijaya)'],
            'mandiri' => ['name' => 'Bank Mandiri', 'account' => '107-00-1892-3150', 'holder' => 'Saskia (Laundry Wijaya)'],
            'bri'     => ['name' => 'Bank BRI', 'account' => '0334-01-004512-53-8', 'holder' => 'Saskia (Laundry Wijaya)'],
        ];
    }

    public function getProfile(): array
    {
        $row = $this->first();
        if ($row) {
            return $row;
        }

        return [
            'id'                 => 0,
            'store_name'         => 'Laundry Wijaya',
            'owner_name'         => 'Saskia',
            'tagline'            => '1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi',
            'address'            => 'Jl. Lintas Simpang Desa Gajah, Kab. Asahan, Sumatera Utara',
            'maps_url'           => 'https://www.google.com/maps/search/?api=1&query=Jl.+Lintas+Simpang+Desa+Gajah',
            'operating_hours'    => 'Setiap Hari, 08.00 – 21.00 WIB',
            'contact_whatsapp'   => '0831-5925-3106',
            'contact_whatsapp_2' => '0852-7000-3150',
            'contact_email'      => 'owner@laundrywijaya.com',
            'contact_instagram'  => '@laundrywijaya.asahan',
            'bank_accounts_json' => json_encode(self::defaultBankAccounts()),
            'qris_image_path'    => 'assets/images/qris-laundry-wijaya.svg',
            'qris_nmid'          => 'ID1026003152026',
            'rfm_config_json'    => json_encode(self::defaultRfmConfig()),
            'history_text'       => '',
            'vision_text'        => '',
            'mission_text'       => '',
        ];
    }

    public function getRfmConfig(): array
    {
        $profile = $this->getProfile();
        $decoded = json_decode((string) ($profile['rfm_config_json'] ?? ''), true);
        if (! is_array($decoded) || ! isset($decoded['recency'], $decoded['frequency'], $decoded['monetary'])) {
            return self::defaultRfmConfig();
        }
        return $decoded;
    }

    public function getBankAccounts(): array
    {
        $profile = $this->getProfile();
        $decoded = json_decode((string) ($profile['bank_accounts_json'] ?? ''), true);
        if (! is_array($decoded) || empty($decoded)) {
            return self::defaultBankAccounts();
        }
        return $decoded;
    }

    public static function defaultAutomationConfig(): array
    {
        return [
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
        ];
    }

    public function getAutomationConfig(): array
    {
        $profile = $this->getProfile();
        $decoded = json_decode((string) ($profile['automation_config_json'] ?? ''), true);
        if (! is_array($decoded)) {
            return self::defaultAutomationConfig();
        }
        return array_merge(self::defaultAutomationConfig(), $decoded);
    }
}
