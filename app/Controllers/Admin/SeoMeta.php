<?php

namespace App\Controllers\Admin;

class SeoMeta extends CrudController
{
    protected string $module      = 'settings';
    protected string $modelName   = 'SeoMetaModel';
    protected string $path        = 'admin/seo';
    protected string $plural      = 'SEO';
    protected string $singular    = 'SEO entry';
    protected string $group       = 'Configuration';
    protected string $orderBy     = 'id';
    protected string $orderDir    = 'ASC';
    protected bool $canCreate     = false;
    protected bool $canDelete     = false;
    protected string $mediaFolder = 'general';
    protected string $intro       = 'Search titles and descriptions for the home page, shop and blog listing. Products, categories, pages and posts have their own SEO fields on their edit screens. The sitemap (/sitemap.xml) and robots.txt update automatically.';
    protected array $columns      = ['label' => 'Page', 'meta_title' => 'Search title', 'lengths' => 'Length', 'check' => ['Check', 'badge'], 'noindex' => ['Hidden from search', 'toggle']];
    protected array $listSub      = ['path', ''];
    protected string $publicUrl   = '{path}';
    protected array $fields       = [
        'meta_title'       => ['label' => 'SEO title', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]', 'section' => 'How it looks in Google', 'help' => 'The blue link in search results. Aim for 50–60 characters.'],
        'meta_description' => ['label' => 'SEO description', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[320]', 'help' => 'The grey text under the link. Aim for 140–160 characters; longer text gets cut off.'],
        'og_image'         => ['label' => 'Social sharing image', 'type' => 'image', 'col' => 6, 'section' => 'Sharing', 'help' => 'Shown when the page is shared on WhatsApp, Facebook etc. 1200 × 630 px works best.'],
        'noindex'          => ['label' => 'Hide this page from search engines', 'type' => 'checkbox', 'col' => 6, 'help' => 'Rarely needed. Leave off for these pages.'],
    ];

    /** Paths of the listing pages these entries control (BaseController looks them up by route_key). */
    private const PATHS = ['home' => '/', 'shop' => '/shop', 'blog' => '/blog'];

    protected function listRows(array $rows): array
    {
        foreach ($rows as &$r) {
            $t           = mb_strlen(trim((string) $r['meta_title']));
            $d           = mb_strlen(trim((string) $r['meta_description']));
            $r['path']   = self::PATHS[$r['route_key']] ?? '/' . $r['route_key'];
            $r['lengths'] = 'Title ' . $t . ' · Description ' . $d;
            $r['check']  = ! $t || ! $d ? 'missing' : ($t > 60 || $d > 160 ? 'too_long' : 'good');
        }

        return $rows;
    }
}
