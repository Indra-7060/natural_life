<?php

namespace App\Controllers\Admin;

class Banners extends CrudController
{
    protected string $module      = 'content';
    protected string $modelName   = 'BannerModel';
    protected string $path        = 'admin/banners';
    protected string $plural      = 'Home banners';
    protected string $singular    = 'Banner';
    protected string $group       = 'Website content';
    protected string $orderBy     = 'sort_order';
    protected string $orderDir    = 'ASC';
    protected string $mediaFolder = 'banners';
    protected string $intro       = 'Slides in the hero at the top of the home page. Banners that are on rotate in display order; the first one loads with the page.';
    protected array $columns      = ['image' => ['', 'image'], 'heading' => 'Headline', 'button_label' => 'Button', 'slide_label' => 'Slide', 'is_active' => ['On website', 'toggle']];
    protected array $listSub      = ['eyebrow', ''];
    protected string $publicUrl   = '/';
    protected array $fields       = [
        'eyebrow'    => ['label' => 'Small label above the headline', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]', 'col' => 6, 'section' => 'Slide text', 'help' => 'Optional, e.g. “New · Low GI Jaggery”.'],
        'heading'    => ['label' => 'Headline', 'type' => 'text', 'rules' => 'required|max_length[255]', 'title' => true, 'help' => 'The last few words are shown in the highlight style. Keep it short, about 4–8 words.'],
        'subheading' => ['label' => 'Supporting text', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[500]', 'help' => 'One or two sentences under the headline.'],
        'image'      => ['label' => 'Image', 'type' => 'image', 'col' => 6, 'section' => 'Image', 'help' => 'Landscape, about 1600 × 770 px. The right-hand side stays visible.'],
        'image_alt'  => ['label' => 'Image description (alt text)', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]', 'col' => 6, 'help' => 'Optional. A short description of the photo.'],
        'cta_label'  => ['label' => 'Button label', 'type' => 'text', 'rules' => 'permit_empty|max_length[80]', 'col' => 6, 'section' => 'Button', 'help' => 'Leave blank for no button, e.g. “Shop now”.'],
        'cta_url'    => ['label' => 'Button link', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]', 'col' => 6, 'help' => 'e.g. /shop or /product/your-product. Blank goes to /shop.'],
        'sort_order' => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 4, 'section' => 'Display', 'help' => 'Lower numbers come first.'],
        'is_active'  => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 4, 'default' => 1],
    ];

    /** "Shop now → /shop" and the slide number each banner gets on the home page. */
    protected function listRows(array $rows): array
    {
        // Same query and order as the home page (Home::index).
        $live = array_column(model('BannerModel')->select('id')->where('is_active', 1)->orderBy('sort_order')->findAll(), 'id');
        foreach ($rows as &$b) {
            $pos               = array_search($b['id'], $live);
            $b['button_label'] = $b['cta_label'] ? $b['cta_label'] . ' → ' . ($b['cta_url'] ?: '/shop') : 'No button';
            $b['slide_label']  = $pos === false ? 'Not shown' : ($pos + 1) . "\u{00A0}of\u{00A0}" . count($live);
        }

        return $rows;
    }
}
