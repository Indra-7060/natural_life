<?php

namespace App\Controllers\Admin;

class Certifications extends CrudController
{
    protected string $module      = 'content';
    protected string $modelName   = 'CertificationModel';
    protected string $path        = 'admin/certifications';
    protected string $plural      = 'Certifications';
    protected string $singular    = 'Certification';
    protected string $group       = 'Website content';
    protected string $orderBy     = 'sort_order';
    protected string $orderDir    = 'ASC';
    protected string $mediaFolder = 'certifications';
    protected string $intro       = '';
    protected array $searchable   = ['name', 'issuer_location', 'description'];
    protected array $columns      = ['image' => ['', 'image'], 'name' => 'Certification', 'desc_preview' => 'Description', 'proof' => ['Proof', 'badge'], 'sort_order' => ['Order', 'number'], 'is_active' => ['On website', 'toggle']];
    protected array $listSub      = ['issuer_location', ''];
    protected string $publicUrl   = 'certification';
    protected array $fields       = [
        'name'            => ['label' => 'Certifying body / standard', 'type' => 'text', 'rules' => 'required|max_length[190]', 'col' => 6, 'section' => 'Certification', 'help' => 'The large name shown on the Certifications page, the home page and Our Profile.'],
        'issuer_location' => ['label' => 'Location or scope', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]', 'col' => 6, 'help' => 'Shown under the name, e.g. “Canada” or “Manufacturing facility, Maharashtra”.'],
        'description'     => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[2000]', 'help' => 'What was certified or tested. Shown on the Certifications page only.'],
        'image'           => ['label' => 'Certificate image', 'type' => 'image', 'col' => 6, 'section' => 'Proof', 'help' => 'A scan or photo of the certificate. Visitors can click it to see it full size.'],
        'document'        => ['label' => 'Document link (PDF URL)', 'type' => 'url', 'rules' => 'permit_empty|valid_url_strict|max_length[255]', 'col' => 6, 'help' => 'Full https:// address. Adds a “View document” link.'],
        'sort_order'      => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 4, 'section' => 'Display', 'help' => 'Lower numbers come first; numbered 01, 02… on the page.'],
        'is_active'       => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 4, 'default' => 1],
    ];

    public function index(): string
    {
        $all         = model('CertificationModel')->select('is_active, image, document')->findAll();
        $shown       = count(array_filter($all, static fn ($c) => $c['is_active']));
        $proof       = count(array_filter($all, static fn ($c) => $c['image'] || $c['document']));
        $this->intro = 'Listed on the Certifications page, the home page and Our Profile. ' . $shown . ' shown · ' . $proof . ' of ' . count($all) . ' with a certificate image or document.';

        return parent::index();
    }

    protected function listRows(array $rows): array
    {
        foreach ($rows as &$c) {
            $c['desc_preview'] = plain((string) $c['description'], 90);
            $c['proof']        = match (true) {
                $c['image'] && $c['document'] => 'image_document',
                (bool) $c['image']            => 'image_only',
                (bool) $c['document']         => 'document_only',
                default                       => 'no_proof',
            };
        }

        return $rows;
    }
}
