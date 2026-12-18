<?php

namespace App\Controllers\Admin;

class Testimonials extends CrudController
{
    protected string $module      = 'content';
    protected string $modelName   = 'TestimonialModel';
    protected string $path        = 'admin/testimonials';
    protected string $plural      = 'Testimonials';
    protected string $singular    = 'Testimonial';
    protected string $group       = 'Website content';
    protected string $orderBy     = 'sort_order';
    protected string $orderDir    = 'ASC';
    protected string $mediaFolder = 'general';
    protected string $intro       = '';
    protected array $searchable   = ['name', 'title', 'content'];
    protected array $columns      = ['name' => 'Customer', 'quote_preview' => 'Testimonial', 'stars' => 'Rating', 'slide_label' => 'Slide', 'is_active' => ['On website', 'toggle']];
    protected array $listSub      = ['meta', ''];
    protected string $publicUrl   = '/';
    protected array $fields       = [
        'name'       => ['label' => 'Customer name', 'type' => 'text', 'rules' => 'required|max_length[120]', 'col' => 6, 'section' => 'Customer', 'help' => 'Its first letter is shown as the avatar.'],
        'meta'       => ['label' => 'Detail line', 'type' => 'text', 'rules' => 'permit_empty|max_length[160]', 'col' => 6, 'help' => 'Shown with the name, e.g. “Sugarlif user since 2 years · Amazon Customer”.'],
        'title'      => ['label' => 'Headline', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]', 'section' => 'Testimonial', 'help' => 'Optional short summary shown above the quote.'],
        'content'    => ['label' => 'What they said', 'type' => 'textarea', 'rows' => 6, 'rules' => 'required|max_length[3000]', 'help' => 'Use their own words. Line breaks are kept. Hindi text is supported.'],
        'rating'     => ['label' => 'Rating', 'type' => 'select', 'options' => [5 => '★★★★★  5 stars', 4 => '★★★★  4 stars', 3 => '★★★  3 stars', 2 => '★★  2 stars', 1 => '★  1 star'], 'rules' => 'required|in_list[1,2,3,4,5]', 'col' => 4, 'section' => 'Display'],
        'sort_order' => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 4, 'help' => 'Lower numbers come first.'],
        'is_active'  => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 4, 'default' => 1],
    ];

    public function index(): string
    {
        $on          = model('TestimonialModel')->where('is_active', 1)->countAllResults();
        $this->intro = 'Customer quotes that rotate in the testimonials slider on the home page. ' . $on . ' shown · Only publish genuine customer feedback.';

        return parent::index();
    }

    /** Quote preview, star rating and each testimonial's position in the home-page slider (Home::index order). */
    protected function listRows(array $rows): array
    {
        $live = array_column(model('TestimonialModel')->select('id')->where('is_active', 1)->orderBy('sort_order')->findAll(), 'id');
        foreach ($rows as &$t) {
            $pos                = array_search($t['id'], $live);
            $t['quote_preview'] = trim(($t['title'] ? $t['title'] . ' — ' : '') . plain((string) $t['content'], 90));
            $t['stars']         = str_repeat('★', (int) $t['rating']) . str_repeat('☆', 5 - (int) $t['rating']);
            $t['slide_label']   = $pos === false ? 'Not shown' : ($pos + 1) . "\u{00A0}of\u{00A0}" . count($live);
        }

        return $rows;
    }
}
