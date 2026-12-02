<?php

namespace App\Controllers;

use App\Models\ComplaintModel;
use CodeIgniter\HTTP\ResponseInterface;

class Complaints extends BaseController
{
    public const CATEGORIES = ['Akademik', 'Fasilitas', 'Layanan', 'Lainnya'];
    public const STATUSES   = ['Menunggu', 'Diverifikasi', 'Diproses', 'Selesai'];

    /** POST /api/complaints */
    public function create(): ResponseInterface
    {
        $json = null;
        try {
            $json = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $json = null;
        }
        $input = array_merge($this->request->getPost(), is_array($json) ? $json : []);

        $category    = trim((string) ($input['category'] ?? ''));
        $title       = trim((string) ($input['title'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $isAnonymous = filter_var($input['is_anonymous'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        $isAnonymous = $isAnonymous ?? true;
        $reporter    = trim((string) ($input['reporter_name'] ?? ''));

        $errors = [];

        if ($category === '') {
            $errors['category'] = 'Kategori wajib dipilih.';
        } elseif (! in_array($category, self::CATEGORIES, true)) {
            $errors['category'] = 'Kategori tidak valid.';
        }

        if ($title === '') {
            $errors['title'] = 'Judul wajib diisi.';
        } elseif (mb_strlen($title) < 5) {
            $errors['title'] = 'Judul minimal 5 karakter.';
        }

        if ($description === '') {
            $errors['description'] = 'Uraian wajib diisi.';
        } elseif (mb_strlen($description) < 20) {
            $errors['description'] = 'Uraian minimal 20 karakter.';
        }

        if ($errors !== []) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'errors' => $errors]);
        }

        $model = new ComplaintModel();

        // FR-05: reject identical title + description (case-insensitive, trimmed) within 24h.
        $since = date('Y-m-d H:i:s', time() - 24 * 3600);
        $dupe  = $model->where('deleted_at', null)
            ->where('created_at >=', $since)
            ->where('LOWER(TRIM(title)) =', mb_strtolower($title))
            ->where('LOWER(TRIM(description)) =', mb_strtolower($description))
            ->first();

        if ($dupe !== null) {
            return $this->response->setStatusCode(409)->setJSON([
                'status'  => 'error',
                'message' => 'Pengaduan ganda: judul dan uraian identik sudah dikirim dalam 24 jam terakhir.',
            ]);
        }

        $now        = date('Y-m-d H:i:s');
        $ticketCode = $this->nextTicketCode($model);

        $model->insert([
            'ticket_code'  => $ticketCode,
            'category'     => $category,
            'title'        => $title,
            'description'  => $description,
            'is_anonymous' => $isAnonymous ? 1 : 0,
            // PRD privacy: never store reporter name for anonymous complaints.
            'reporter_name' => $isAnonymous ? null : ($reporter !== '' ? $reporter : null),
            'status'       => 'Menunggu',
            'created_at'   => $now,
            'deleted_at'   => null,
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'      => 'created',
            'ticket_code' => $ticketCode,
            'category'    => $category,
            'title'       => $title,
            'created_at'  => $now,
            'status_tiket' => 'Menunggu',
        ]);
    }

    /** GET /api/complaints/{code} */
    public function show(string $code): ResponseInterface
    {
        $model = new ComplaintModel();
        $row   = $model->where('ticket_code', $code)->where('deleted_at', null)->first();

        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
        }

        $responses = db_connect()->table('responses')
            ->where('complaint_id', $row['id'])
            ->orderBy('created_at', 'ASC')
            ->get()->getResultArray();

        return $this->response->setJSON([
            'ticket_code'  => $row['ticket_code'],
            'category'     => $row['category'],
            'title'        => $row['title'],
            'description'  => $row['description'],
            'is_anonymous' => (bool) $row['is_anonymous'],
            'status'       => $row['status'],
            'created_at'   => $row['created_at'],
            'responses'    => array_map(static fn ($r) => ['message' => $r['message'], 'created_at' => $r['created_at']], $responses),
        ]);
    }

    private function nextTicketCode(ComplaintModel $model): string
    {
        $last = $model->selectMax('id')->first();
        $n    = ((int) ($last['id'] ?? 0)) + 1;

        // Ensure uniqueness even if seeds used explicit codes.
        $existing = $model->select('ticket_code')->findColumn('ticket_code') ?? [];
        do {
            $code = sprintf('PGD-%04d', $n);
            $n++;
        } while (in_array($code, $existing, true));

        return $code;
    }
}
