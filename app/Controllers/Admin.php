<?php

namespace App\Controllers;

use App\Controllers\Complaints;
use CodeIgniter\HTTP\ResponseInterface;

class Admin extends BaseController
{
    /** POST /api/admin/login */
    public function login(): ResponseInterface
    {
        $json = null;
        try {
            $json = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $json = null;
        }
        $input = array_merge($this->request->getPost(), is_array($json) ? $json : []);

        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        $admin = db_connect()->table('admins')->where('username', $username)->get()->getRowArray();

        if ($admin === null || ! password_verify($password, $admin['password_hash'])) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Kredensial salah.']);
        }

        session()->set('admin_id', (int) $admin['id']);
        session()->set('admin_username', $admin['username']);

        return $this->response->setJSON(['status' => 'ok', 'username' => $admin['username']]);
    }

    /** POST /api/admin/logout */
    public function logout(): ResponseInterface
    {
        session()->destroy();
        return $this->response->setJSON(['status' => 'ok']);
    }

    /** GET /api/admin/complaints */
    public function list(): ResponseInterface
    {
        $db     = db_connect();
        $status = trim((string) $this->request->getGet('status') ?? '');
        $q      = trim((string) $this->request->getGet('q') ?? '');
        $page   = max(1, (int) ($this->request->getGet('page') ?? 1));
        $per    = max(1, (int) ($this->request->getGet('per') ?? 6));

        $builder = $db->table('complaints')->where('deleted_at', null);

        if ($status !== '' && in_array($status, Complaints::STATUSES, true)) {
            $builder->where('status', $status);
        }

        if ($q !== '') {
            $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';
            $builder->groupStart()
                ->like('title', $q)
                ->orLike('description', $q)
                ->orLike('ticket_code', $q)
                ->groupEnd();
        }

        $total = (clone $builder)->countAllResults();

        $rows = $builder->orderBy('created_at', 'DESC')
            ->limit($per, ($page - 1) * $per)
            ->get()->getResultArray();

        return $this->response->setJSON([
            'data'  => $rows,
            'total' => $total,
            'page'  => $page,
            'per'   => $per,
            'pages' => (int) ceil($total / $per),
        ]);
    }

    /** PATCH /api/admin/complaints/{id}/status */
    public function updateStatus(int $id): ResponseInterface
    {
        $json = null;
        try {
            $json = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $json = null;
        }
        $json = is_array($json) ? $json : [];
        $raw  = $this->request->getRawInput();
        $raw  = is_array($raw) ? $raw : [];
        $post = $this->request->getPost();
        $post = is_array($post) ? $post : [];
        $status = trim((string) ($json['status'] ?? $raw['status'] ?? $post['status'] ?? $this->request->getPost('status') ?? ''));

        if (! in_array($status, Complaints::STATUSES, true)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Status tidak valid.']);
        }

        $db = db_connect();
        $exists = $db->table('complaints')->where('id', $id)->where('deleted_at', null)->countAllResults() > 0;
        if (! $exists) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
        }

        $db->table('complaints')->where('id', $id)->update(['status' => $status]);

        return $this->response->setJSON(['status' => 'ok', 'id' => $id, 'new_status' => $status]);
    }

    /** POST /api/admin/complaints/{id}/responses */
    public function addResponse(int $id): ResponseInterface
    {
        $json = null;
        try {
            $json = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $json = null;
        }
        $input = array_merge($this->request->getPost(), is_array($json) ? $json : []);
        $message = trim((string) ($input['message'] ?? ''));

        if ($message === '') {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Tanggapan wajib diisi.']);
        }

        $db = db_connect();
        $exists = $db->table('complaints')->where('id', $id)->where('deleted_at', null)->countAllResults() > 0;
        if (! $exists) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
        }

        $now = date('Y-m-d H:i:s');
        $db->table('responses')->insert(['complaint_id' => $id, 'message' => $message, 'created_at' => $now]);

        return $this->response->setStatusCode(201)->setJSON(['status' => 'created', 'message' => $message, 'created_at' => $now]);
    }

    /** DELETE /api/admin/complaints/{id} (soft delete) */
    public function delete(int $id): ResponseInterface
    {
        $db = db_connect();
        $exists = $db->table('complaints')->where('id', $id)->where('deleted_at', null)->countAllResults() > 0;
        if (! $exists) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
        }

        // FR-10 soft delete.
        $db->table('complaints')->where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->response->setJSON(['status' => 'ok', 'id' => $id, 'deleted' => true]);
    }
}
