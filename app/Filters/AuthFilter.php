<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('is_logged_in')) {
            if ($request->isAJAX()) {
                return response()->setStatusCode(401)->setJSON([
                    'ok'      => false,
                    'message' => 'Silakan login terlebih dahulu.',
                ]);
            }

            $uri = ltrim((string) $request->getUri()->getPath(), '/');
            if (str_starts_with($uri, 'user/')) {
                session()->set('redirect_after_login', $uri);
            }

            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
