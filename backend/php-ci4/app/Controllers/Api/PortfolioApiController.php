<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class PortfolioApiController extends BaseController
{
    private float $startTime;

    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    private function jsonOk($data, int $status = 200): ResponseInterface
    {
        $elapsedMs = round((microtime(true) - $this->startTime) * 1000, 2);

        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'status' => 'ok',
                'meta'   => [
                    'engine'     => 'php-ci4',
                    'runtime'    => 'PHP ' . PHP_VERSION . ' (CodeIgniter ' . \CodeIgniter\CodeIgniter::CI_VERSION . ')',
                    'database'   => 'MySQL 8.0 (almaali_portfolio)',
                    'elapsed_ms' => $elapsedMs,
                ],
                'data'   => $data,
            ]);
    }

    private function jsonError(string $message, int $status = 400): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'status'  => 'error',
                'message' => $message,
            ]);
    }

    public function health(): ResponseInterface
    {
        $db = Database::connect();
        $db->query('SELECT 1');

        return $this->jsonOk(['healthy' => true]);
    }

    public function bundle(): ResponseInterface
    {
        $db = Database::connect();

        $profile = $db->table('profiles')->where('slug', 'main')->get()->getRowArray();
        if ($profile && ! empty($profile['meta_json'])) {
            $profile['meta_json'] = json_decode($profile['meta_json'], true);
        }

        $projects = $db->table('projects')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($projects as &$p) {
            $p['tech_stack'] = json_decode($p['tech_stack'] ?? '[]', true);
            $p['meta_json']  = json_decode($p['meta_json'] ?? '{}', true);
        }

        $skills = $db->table('skills')->where('is_active', 1)->orderBy('sort_order', 'ASC')->get()->getResultArray();

        $experiences = $db->table('experiences')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($experiences as &$e) {
            $e['highlights'] = json_decode($e['highlights'] ?? '[]', true);
        }

        return $this->jsonOk([
            'profile'     => $profile,
            'projects'    => $projects,
            'skills'      => $skills,
            'experiences' => $experiences,
        ]);
    }

    public function profile(): ResponseInterface
    {
        $db      = Database::connect();
        $profile = $db->table('profiles')->where('slug', 'main')->get()->getRowArray();
        if (! $profile) {
            return $this->jsonError('Profile not found', 404);
        }
        $profile['meta_json'] = json_decode($profile['meta_json'] ?? '{}', true);

        return $this->jsonOk($profile);
    }

    public function projects(): ResponseInterface
    {
        $db       = Database::connect();
        $projects = $db->table('projects')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($projects as &$p) {
            $p['tech_stack'] = json_decode($p['tech_stack'] ?? '[]', true);
            $p['meta_json']  = json_decode($p['meta_json'] ?? '{}', true);
        }

        return $this->jsonOk($projects);
    }

    public function skills(): ResponseInterface
    {
        $db     = Database::connect();
        $skills = $db->table('skills')->where('is_active', 1)->orderBy('sort_order', 'ASC')->get()->getResultArray();

        return $this->jsonOk($skills);
    }

    public function experiences(): ResponseInterface
    {
        $db          = Database::connect();
        $experiences = $db->table('experiences')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($experiences as &$e) {
            $e['highlights'] = json_decode($e['highlights'] ?? '[]', true);
        }

        return $this->jsonOk($experiences);
    }

    public function contact(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $name    = trim((string) ($payload['name'] ?? ''));
        $email   = trim((string) ($payload['email'] ?? ''));
        $subject = trim((string) ($payload['subject'] ?? 'Portfolio Inquiry'));
        $message = trim((string) ($payload['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '') {
            return $this->jsonError('Nama, email, dan pesan wajib diisi.', 422);
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->jsonError('Format email tidak valid.', 422);
        }

        $db = Database::connect();
        $db->table('contact_messages')->insert([
            'name'          => $name,
            'email'         => $email,
            'subject'       => $subject,
            'message'       => $message,
            'source_engine' => 'php-ci4',
        ]);

        return $this->jsonOk([
            'saved' => true,
            'id'    => $db->insertID(),
        ], 201);
    }
}
