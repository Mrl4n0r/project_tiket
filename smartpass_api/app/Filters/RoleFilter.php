<?php

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

// Filter otorisasi role: memastikan role user sesuai dengan endpoint (403 jika tidak berhak)
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = AuthContext::user();
        if (! $user) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Unauthorized']);
        }

        $allowedRoles = $arguments ?? [];
        if (! empty($allowedRoles) && ! in_array($user['role'], $allowedRoles, true)) {
            return Services::response()
                ->setStatusCode(403)
                ->setJSON(['message' => 'Akses ditolak: role kamu tidak berhak mengakses endpoint ini']);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
