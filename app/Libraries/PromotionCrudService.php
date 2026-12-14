<?php

namespace App\Libraries;

use App\Models\PromotionModel;
use CodeIgniter\HTTP\IncomingRequest;

class PromotionCrudService
{
    public function savePromo(IncomingRequest $request, ?int $id = null): array
    {
        $model = new PromotionModel();

        if ($id !== null && ! $model->find($id)) {
            return ['ok' => false, 'message' => 'Data promo tidak ditemukan.'];
        }

        $code       = strtoupper(trim((string) $request->getPost('code')));
        $uniqueRule = $id !== null ? "is_unique[promotions.code,id,{$id}]" : 'is_unique[promotions.code]';
        $rules      = [
            'code'           => "required|min_length[3]|max_length[40]|alpha_dash|{$uniqueRule}",
            'title'          => 'required|min_length[3]|max_length[150]',
            'discount_type'  => 'required|in_list[percent,fixed]',
            'discount_value' => 'required|integer|greater_than[0]',
            'min_purchase'   => 'required|integer|greater_than_equal_to[0]',
            'target_segment' => 'required|in_list[all,non_member,champions,loyal,potential,at_risk,lost]',
            'start_date'     => 'required|valid_date[Y-m-d]',
            'end_date'       => 'required|valid_date[Y-m-d]',
        ];

        $postData         = $request->getPost();
        $postData['code'] = $code;

        $validation = service('validation');
        $validation->reset();
        $validation->setRules($rules);

        if (! $validation->run($postData)) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        $discountType  = (string) $request->getPost('discount_type');
        $discountValue = (int) $request->getPost('discount_value');
        if ($discountType === 'percent' && $discountValue > 90) {
            return ['ok' => false, 'message' => 'Diskon persentase maksimal 90%.'];
        }

        $startDate = (string) $request->getPost('start_date');
        $endDate   = (string) $request->getPost('end_date');
        if ($endDate < $startDate) {
            return ['ok' => false, 'message' => 'Tanggal berakhir harus lebih besar atau sama dengan tanggal mulai.'];
        }

        $payload = [
            'code'           => $code,
            'title'          => trim((string) $request->getPost('title')),
            'description'    => trim((string) $request->getPost('description')),
            'discount_type'  => $discountType,
            'discount_value' => $discountValue,
            'min_purchase'   => (int) $request->getPost('min_purchase'),
            'target_segment' => (string) $request->getPost('target_segment'),
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'is_active'      => $request->getPost('is_active') ? 1 : 0,
        ];

        if ($id === null) {
            $model->insert($payload);
            return ['ok' => true, 'message' => "Promo {$code} berhasil ditambahkan."];
        }

        $model->update($id, $payload);
        return ['ok' => true, 'message' => "Promo {$code} berhasil diperbarui."];
    }

    public function togglePromo(int $id): array
    {
        $model = new PromotionModel();
        $promo = $model->find($id);
        if (! $promo) {
            return ['ok' => false, 'message' => 'Data promo tidak ditemukan.'];
        }

        $next = ((int) $promo['is_active'] === 1) ? 0 : 1;
        $model->update($id, ['is_active' => $next]);

        return [
            'ok'      => true,
            'message' => 'Status promo ' . $promo['code'] . ($next === 1 ? ' diaktifkan.' : ' dinonaktifkan.'),
        ];
    }

    public function deletePromo(int $id): array
    {
        $model = new PromotionModel();
        $promo = $model->find($id);
        if (! $promo) {
            return ['ok' => false, 'message' => 'Data promo tidak ditemukan.'];
        }

        try {
            $model->delete($id);
            return ['ok' => true, 'message' => "Promo {$promo['code']} berhasil dihapus."];
        } catch (\Throwable $e) {
            $model->update($id, ['is_active' => 0]);
            return ['ok' => true, 'message' => "Promo {$promo['code']} sudah dipakai pada riwayat transaksi sehingga dinonaktifkan."];
        }
    }
}
