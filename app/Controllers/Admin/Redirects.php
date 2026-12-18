<?php

namespace App\Controllers\Admin;

class Redirects extends CrudController
{
    protected string $module    = 'settings';
    protected string $modelName = 'RedirectModel';
    protected string $path      = 'admin/redirects';
    protected string $plural    = 'Redirects';
    protected string $singular  = 'Redirect';
    protected string $group     = 'Configuration';
    protected string $orderBy   = 'from_path';
    protected string $orderDir  = 'ASC';
    protected string $intro     = '';
    protected array $searchable = ['from_path', 'to_path', 'note'];
    protected array $columns    = ['from_path' => 'Old address', 'to_path' => 'Sends to', 'type_label' => 'Type', 'hits' => ['Visits', 'number'], 'is_active' => ['Active', 'toggle']];
    protected array $listSub    = ['note', ''];
    protected string $publicUrl = '{from_path}';
    protected array $fields     = [
        'from_path'   => ['label' => 'Old address', 'type' => 'text', 'rules' => 'required|max_length[190]|is_unique[redirects.from_path,id,{id}]', 'col' => 6, 'section' => 'Redirect', 'help' => 'The address that no longer exists, path only, e.g. /old-page'],
        'to_path'     => ['label' => 'Sends visitors to', 'type' => 'text', 'rules' => 'required|max_length[255]', 'col' => 6, 'help' => 'A path on this site (e.g. /shop) or a full https:// address.'],
        'status_code' => ['label' => 'Type', 'type' => 'select', 'options' => [301 => 'Permanent (301), the page has moved for good', 302 => 'Temporary (302), it will come back'], 'rules' => 'required|in_list[301,302]', 'col' => 6, 'help' => 'Use Permanent in almost every case; search engines then move the old page’s ranking to the new one.'],
        'note'        => ['label' => 'Note', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]', 'col' => 6, 'help' => 'Optional, only shown here, e.g. “old WordPress blog post”.'],
        'is_active'   => ['label' => 'Active', 'type' => 'checkbox', 'col' => 6, 'default' => 1],
    ];

    public function index(): string
    {
        $s           = db_connect()->query('SELECT COUNT(*) n, SUM(is_active = 1) on_n, COALESCE(SUM(hits), 0) hits FROM redirects')->getRowArray();
        $this->intro = 'Sends visitors and search engines from an old address to a new one, so old links and Google results keep working. ' . (int) $s['on_n'] . ' of ' . (int) $s['n'] . ' active · ' . number_format((int) $s['hits']) . ' visits redirected so far.';

        return parent::index();
    }

    protected function listRows(array $rows): array
    {
        foreach ($rows as &$r) {
            $r['type_label'] = (int) $r['status_code'] === 302 ? 'Temporary' : 'Permanent';
        }

        return $rows;
    }

    protected function beforeSave(array $data, ?int $id): array
    {
        $data['from_path'] = '/' . trim((string) parse_url((string) $data['from_path'], PHP_URL_PATH), '/');

        return $data;
    }
}
