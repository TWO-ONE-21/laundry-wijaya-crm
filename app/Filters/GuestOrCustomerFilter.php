<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestOrCustomerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('is_logged_in')) {
            return null;
        }

        $role = (string) session()->get('user_role');
        if ($role === 'customer') {
            return null;
        }

        if ($request->isAJAX()) {
            return response()->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Keranjang daring hanya tersedia untuk Pelanggan / Member. Gunakan Kasir Langsung di panel Admin.',
            ]);
        }

        return redirect()->to(role_home_url($role))
            ->with('info', 'Anda sedang login sebagai ' . ucfirst($role) . '.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
