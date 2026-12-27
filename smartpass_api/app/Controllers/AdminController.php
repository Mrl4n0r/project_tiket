<?php

namespace App\Controllers;

use Config\Database;

// Controller sederhana untuk Web Admin Panel (/admin)
class AdminController extends BaseController
{
    public function index()
    {
        if (! session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();
        return view('admin/dashboard', [
            'adminName' => session()->get('admin_name'),
            'counts'    => [
                'users'   => $db->table('users')->countAllResults(),
                'events'  => $db->table('events')->countAllResults(),
                'orders'  => $db->table('orders')->countAllResults(),
                'tickets' => $db->table('tickets')->countAllResults(),
            ],
            'events'  => $db->table('events')->orderBy('event_date', 'ASC')->get()->getResultArray(),
            'orders'  => $db->table('orders')
                ->select('orders.*, users.name as buyer_name, events.title as event_title')
                ->join('users', 'users.id = orders.user_id')
                ->join('events', 'events.id = orders.event_id')
                ->orderBy('orders.id', 'DESC')
                ->get()
                ->getResultArray(),
            'tickets' => $db->table('tickets')
                ->select('tickets.*, users.name as buyer_name, events.title as event_title')
                ->join('users', 'users.id = tickets.user_id')
                ->join('events', 'events.id = tickets.event_id')
                ->orderBy('tickets.id', 'DESC')
                ->get()
                ->getResultArray(),
            'users'   => $db->table('users')->select('id, name, email, role')->orderBy('id', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function loginForm()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }

        return view('admin/login', [
            'error' => session()->getFlashdata('error'),
        ]);
    }

    public function login()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $db   = Database::connect();
        $user = $db->table('users')
            ->where('email', $email)
            ->where('role', 'admin')
            ->get()
            ->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to('/admin/login')->with('error', 'Email atau password admin salah');
        }

        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => $user['id'],
            'admin_name'      => $user['name'],
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
