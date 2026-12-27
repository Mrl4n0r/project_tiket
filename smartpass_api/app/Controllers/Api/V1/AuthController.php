<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;
use Config\Database;

// Controller autentikasi API: login (terbitkan Bearer token) & logout (cabut token aktif)
class AuthController extends BaseController
{
    public function login()
    {
        $payload  = $this->request->getJSON(true) ?? $this->request->getPost();
        $email    = trim((string) ($payload['email'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if ($email === '' || $password === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Email dan password wajib diisi',
            ]);
        }

        $db   = Database::connect();
        $user = $db->table('users')->where('email', $email)->get()->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'message' => 'Email atau password salah',
            ]);
        }

        // Terbitkan token baru setiap kali login (mendukung multi-sesi seperti Sanctum)
        $plainToken = bin2hex(random_bytes(32));
        $tokenHash  = hash('sha256', $plainToken);

        $db->table('api_tokens')->insert([
            'user_id'    => $user['id'],
            'token'      => $tokenHash,
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')),
        ]);

        return $this->response->setStatusCode(200)->setJSON([
            'token' => $plainToken,
            'user'  => [
                'id'    => (int) $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
        ]);
    }

    public function logout()
    {
        $tokenHash = AuthContext::token();
        if ($tokenHash) {
            // Hapus HANYA token yang dipakai request ini (sesi perangkat lain tetap aktif)
            $db = Database::connect();
            $db->table('api_tokens')->where('token', $tokenHash)->delete();
        }

        return $this->response->setStatusCode(200)->setJSON([
            'message' => 'Berhasil logout',
        ]);
    }
}
