<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;
use Config\Database;

// Controller pemesanan tiket (POST /api/v1/orders) & upload bukti bayar (POST /api/v1/orders/{id}/pay)
class OrderController extends BaseController
{
    private function generateUuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function create()
    {
        $payload  = $this->request->getJSON(true) ?? $this->request->getPost();
        $eventId  = (int) ($payload['event_id'] ?? 0);
        $quantity = (int) ($payload['quantity'] ?? 0);

        if ($eventId <= 0 || $quantity <= 0) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'event_id dan quantity (minimal 1) wajib valid',
            ]);
        }

        $user = AuthContext::user();
        $db   = Database::connect();
        $db->transBegin();

        // Kunci baris event agar pengurangan kuota aman dari race condition
        $event = $db->query('SELECT * FROM events WHERE id = ? FOR UPDATE', [$eventId])->getRowArray();

        if (! $event) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Event tidak ditemukan',
            ]);
        }

        if ((int) $event['quota_remaining'] < $quantity) {
            $db->transRollback();
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Kuota event tidak mencukupi',
            ]);
        }

        $now         = date('Y-m-d H:i:s');
        $totalAmount = (int) $event['price'] * $quantity;

        $db->table('events')
            ->where('id', $eventId)
            ->set('quota_remaining', 'quota_remaining - ' . $quantity, false)
            ->set('updated_at', $now)
            ->update();

        $db->table('orders')->insert([
            'user_id'      => $user['id'],
            'event_id'     => $eventId,
            'quantity'     => $quantity,
            'total_amount' => $totalAmount,
            'status'       => 'pending',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
        $orderId = (int) $db->insertID();

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'message' => 'Gagal membuat order',
            ]);
        }

        $db->transCommit();

        return $this->response->setStatusCode(201)->setJSON([
            'data' => [
                'order_id'     => $orderId,
                'id'           => $orderId,
                'event_id'     => $eventId,
                'quantity'     => $quantity,
                'total_amount' => $totalAmount,
                'status'       => 'pending',
            ],
        ]);
    }

    public function pay(int $orderId)
    {
        // Nama field wajib 'payment_proof' sesuai kontrak multipart/form-data di modul
        $file = $this->request->getFile('payment_proof');
        if (! $file || ! $file->isValid()) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'File payment_proof wajib diunggah',
            ]);
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext        = strtolower($file->getClientExtension() ?: $file->guessExtension() ?: '');
        if (! in_array($ext, $allowedExt, true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Format file bukti bayar harus jpg, jpeg, png, atau webp',
            ]);
        }

        $user = AuthContext::user();
        $db   = Database::connect();
        $db->transBegin();

        $order = $db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();

        if (! $order) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Order tidak ditemukan',
            ]);
        }

        if ((int) $order['user_id'] !== (int) $user['id']) {
            $db->transRollback();
            return $this->response->setStatusCode(403)->setJSON([
                'message' => 'Kamu tidak berhak membayar order milik user lain',
            ]);
        }

        if ($order['status'] !== 'pending') {
            $db->transRollback();
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Order ini sudah dibayar atau dibatalkan',
            ]);
        }

        $uploadDir = WRITEPATH . 'uploads/proofs';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);
        $proofPath = 'uploads/proofs/' . $newName;

        $now = date('Y-m-d H:i:s');
        $db->table('orders')->where('id', $orderId)->update([
            'status'        => 'paid',
            'payment_proof' => $proofPath,
            'paid_at'       => $now,
            'updated_at'    => $now,
        ]);

        // Terbitkan e-ticket dengan UUID acak sesuai jumlah quantity
        $tickets = [];
        for ($i = 0; $i < (int) $order['quantity']; $i++) {
            $code = $this->generateUuidV4();
            $db->table('tickets')->insert([
                'order_id'    => $orderId,
                'event_id'    => $order['event_id'],
                'user_id'     => $user['id'],
                'ticket_code' => $code,
                'status'      => 'paid',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $tickets[] = [
                'id'          => (int) $db->insertID(),
                'order_id'    => $orderId,
                'event_id'    => (int) $order['event_id'],
                'ticket_code' => $code,
                'status'      => 'paid',
                'used_at'     => null,
            ];
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'message' => 'Gagal memproses pembayaran',
            ]);
        }

        $db->transCommit();

        return $this->response->setStatusCode(200)->setJSON([
            'message' => 'Pembayaran berhasil dikonfirmasi',
            'data'    => [
                'order_id'      => $orderId,
                'status'        => 'paid',
                'payment_proof' => $proofPath,
                'tickets'       => $tickets,
            ],
        ]);
    }
}
