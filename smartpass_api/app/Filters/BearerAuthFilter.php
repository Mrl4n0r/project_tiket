<?php

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Config\Services;

// Filter autentikasi stateless: memeriksa header "Authorization: Bearer <token>"
class BearerAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        if (! preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Unauthorized: Bearer token diperlukan']);
        }

        $plainToken = trim($matches[1]);
        $tokenHash  = hash('sha256', $plainToken);

        $db  = Database::connect();
        $row = $db->table('api_tokens')
            ->select('api_tokens.id as token_id, api_tokens.expires_at, users.id, users.name, users.email, users.role')
            ->join('users', 'users.id = api_tokens.user_id')
            ->where('api_tokens.token', $tokenHash)
            ->get()
            ->getRowArray();

        if (! $row) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Token tidak valid']);
        }

        if (! empty($row['expires_at']) && strtotime($row['expires_at']) < time()) {
            $db->table('api_tokens')->where('id', $row['token_id'])->delete();
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Token kedaluwarsa']);
        }

        AuthContext::set([
            'id'    => (int) $row['id'],
            'name'  => $row['name'],
            'email' => $row['email'],
            'role'  => $row['role'],
        ], $tokenHash);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        AuthContext::clear();
    }
}
