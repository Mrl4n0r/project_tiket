<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;
use Config\Database;

// Controller tiket: daftar tiket milik customer & validasi anti-replay oleh officer
class TicketController extends BaseController
{
    public function myTickets()
    {
        $user = AuthContext::user();
        $db   = Database::connect();

        $rows = $db->table('tickets')
            ->select(
                'tickets.id, tickets.order_id, tickets.ticket_code, tickets.status, tickets.used_at, ' .
                'events.id as event_id, events.title as event_title, events.event_date, events.location, events.price'
            )
            ->join('events', 'events.id = tickets.event_id')
            ->where('tickets.user_id', $user['id'])
            ->orderBy('tickets.id', 'DESC')
            ->get()
            ->getResultArray();

        $data = array_map(static fn (array $r) => [
            'id'          => (int) $r['id'],
            'order_id'    => (int) $r['order_id'],
            'ticket_code' => $r['ticket_code'],
            'status'      => $r['status'],
            'used_at'     => $r['used_at'],
            'event'       => [
                'id'         => (int) $r['event_id'],
                'title'      => $r['event_title'],
                'event_date' => $r['event_date'],
                'location'   => $r['location'],
                'price'      => (int) $r['price'],
            ],
        ], $rows);

        return $this->response->setStatusCode(200)->setJSON([
            'data' => $data,
        ]);
    }

    public function validateTicket()
    {
        $payload    = $this->request->getJSON(true) ?? $this->request->getPost();
        $ticketCode = trim((string) ($payload['ticket_code'] ?? ''));

        if ($ticketCode === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'valid'   => false,
                'message' => 'ticket_code wajib diisi',
            ]);
        }

        $officer = AuthContext::user();
        $db      = Database::connect();
        $db->transBegin();

        // Kunci baris tiket (FOR UPDATE) untuk mencegah double-scan (anti-replay)
        $ticket = $db->query(
            'SELECT t.*, u.name AS buyer_name, e.title AS event_title ' .
            'FROM tickets t ' .
            'JOIN users u ON u.id = t.user_id ' .
            'JOIN events e ON e.id = t.event_id ' .
            'WHERE t.ticket_code = ? FOR UPDATE',
            [$ticketCode]
        )->getRowArray();

        if (! $ticket) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'valid'   => false,
                'message' => 'Tiket tidak ditemukan',
            ]);
        }

        // Jika sudah dipakai, balas 422 + waktu digunakan (anti-replay)
        if ($ticket['status'] === 'used') {
            $db->transRollback();
            return $this->response->setStatusCode(422)->setJSON([
                'valid'       => false,
                'message'     => 'Tiket sudah digunakan',
                'buyer_name'  => $ticket['buyer_name'],
                'event_title' => $ticket['event_title'],
                'used_at'     => $ticket['used_at'],
            ]);
        }

        $now = date('Y-m-d H:i:s');
        $db->table('tickets')->where('id', $ticket['id'])->update([
            'status'        => 'used',
            'used_at'       => $now,
            'checked_in_by' => $officer['id'],
            'updated_at'    => $now,
        ]);

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'valid'   => false,
                'message' => 'Gagal memvalidasi tiket',
            ]);
        }

        $db->transCommit();

        return $this->response->setStatusCode(200)->setJSON([
            'valid'         => true,
            'message'       => 'Tiket valid! Check-in berhasil',
            'buyer_name'    => $ticket['buyer_name'],
            'event_title'   => $ticket['event_title'],
            'checked_in_at' => $now,
        ]);
    }
}
