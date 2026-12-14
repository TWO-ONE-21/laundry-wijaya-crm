<?php

namespace App\Libraries;

use App\Models\ServiceModel;
use CodeIgniter\HTTP\IncomingRequest;

class ServiceCrudService
{
    public function saveService(IncomingRequest $request, ?int $serviceId = null): array
    {
        $rules = [
            'name'               => 'required|min_length[3]|max_length[150]',
            'category'           => 'required|in_list[kiloan,satuan,express,paket_hemat]',
            'unit_label'         => 'required|in_list[kg,pcs]',
            'min_qty'            => 'required|decimal|greater_than[0]',
            'estimated_duration' => 'required|min_length[2]|max_length[60]',
            'price'              => 'required|integer|greater_than[0]',
            'daily_quota'        => 'required|integer|greater_than_equal_to[1]',
        ];

        $validation = service('validation');
        $validation->reset();
        $validation->setRules($rules);

        if (! $validation->run($request->getPost())) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        $model    = new ServiceModel();
        $existing = $serviceId ? $model->find($serviceId) : null;
        if ($serviceId !== null && ! $existing) {
            return ['ok' => false, 'message' => 'Data layanan tidak ditemukan.'];
        }

        $imagePath = $existing['image_path'] ?? 'assets/images/docs/outlet-depan.jpg';
        $file      = $request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return ['ok' => false, 'message' => 'Format gambar layanan harus JPG, PNG, atau WEBP.'];
            }
            $targetDir = FCPATH . 'uploads/services';
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);
            $imagePath = 'uploads/services/' . $newName;
        }

        $payload = [
            'name'                   => trim((string) $request->getPost('name')),
            'category'               => (string) $request->getPost('category'),
            'unit_label'             => (string) $request->getPost('unit_label'),
            'min_qty'                => number_format((float) $request->getPost('min_qty'), 2, '.', ''),
            'estimated_duration'     => trim((string) $request->getPost('estimated_duration')),
            'description'            => trim((string) $request->getPost('description')),
            'price'                  => (int) $request->getPost('price'),
            'daily_quota'            => (int) $request->getPost('daily_quota'),
            'image_path'             => $imagePath,
            'allow_fragrance_choice' => $request->getPost('allow_fragrance_choice') ? 1 : 0,
            'is_available'           => $request->getPost('is_available') ? 1 : 0,
        ];

        if ($serviceId === null) {
            $model->insert($payload);
            return ['ok' => true, 'message' => 'Layanan baru berhasil ditambahkan ke katalog Laundry Wijaya.'];
        }

        $model->update($serviceId, $payload);
        return ['ok' => true, 'message' => 'Data layanan berhasil diperbarui.'];
    }

    public function deleteService(int $serviceId): array
    {
        $model = new ServiceModel();
        if (! $model->find($serviceId)) {
            return ['ok' => false, 'message' => 'Data layanan tidak ditemukan.'];
        }

        try {
            $model->delete($serviceId);
            return ['ok' => true, 'message' => 'Layanan berhasil dihapus.'];
        } catch (\Throwable $e) {
            $model->update($serviceId, ['is_available' => 0]);
            return ['ok' => true, 'message' => 'Layanan sudah tercatat pada riwayat transaksi sehingga statusnya dinonaktifkan.'];
        }
    }
}
