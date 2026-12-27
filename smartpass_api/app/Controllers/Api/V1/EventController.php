<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use Config\Database;

// Controller katalog event (GET /api/v1/events?search=)
class EventController extends BaseController
{
    public function index()
    {
        $search = trim((string) $this->request->getGet('search'));
        $db     = Database::connect();
        $builder = $db->table('events')->orderBy('event_date', 'ASC');

        if ($search !== '') {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('location', $search)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();
        $data = array_map(static fn (array $e) => [
            'id'              => (int) $e['id'],
            'title'           => $e['title'],
            'description'     => $e['description'] ?? '',
            'event_date'      => $e['event_date'],
            'location'        => $e['location'],
            'price'           => (int) $e['price'],
            'quota'           => (int) $e['quota'],
            'quota_remaining' => (int) $e['quota_remaining'],
        ], $rows);

        return $this->response->setStatusCode(200)->setJSON([
            'data' => $data,
        ]);
    }
}
