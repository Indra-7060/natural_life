<?php

namespace App\Controllers\Admin;

class Faqs extends CrudController
{
    protected string $module    = 'content';
    protected string $modelName = 'FaqModel';
    protected string $path      = 'admin/faqs';
    protected string $plural    = 'FAQs';
    protected string $singular  = 'FAQ';
    protected string $group     = 'Website content';
    protected string $orderBy   = 'sort_order';
    protected string $orderDir  = 'ASC';
    protected array $searchable = ['question', 'answer'];
    protected array $columns    = ['question' => 'Question', 'where_label' => 'Shown on', 'sort_order' => ['Order', 'number'], 'show_on_home' => ['Home page', 'toggle'], 'is_active' => ['On website', 'toggle']];
    protected array $listSub    = ['answer_preview', ''];
    protected string $publicUrl = 'faq';
    protected array $fields     = [
        'question'     => ['label' => 'Question', 'type' => 'text', 'rules' => 'required|max_length[255]', 'section' => 'Question & answer', 'help' => 'Write it the way a customer would ask it.'],
        'answer'       => ['label' => 'Answer', 'type' => 'richtext', 'rules' => 'required'],
        'sort_order'   => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 4, 'section' => 'Display', 'help' => 'Lower numbers come first.'],
        'show_on_home' => ['label' => 'Also show on the home page', 'type' => 'checkbox', 'col' => 4, 'help' => 'The home page shows the first ' . self::HOME_LIMIT . ' of these.'],
        'is_active'    => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 4, 'default' => 1],
    ];

    /** How many FAQs the home page shows (Home::index). */
    private const HOME_LIMIT = 5;

    public function index(): string
    {
        $on   = model('FaqModel')->where('is_active', 1)->countAllResults();
        $home = min(self::HOME_LIMIT, model('FaqModel')->where(['is_active' => 1, 'show_on_home' => 1])->countAllResults());
        $this->intro = 'Questions on the FAQ page, in display order. ' . $on . ' shown on the website · ' . $home . ' of ' . self::HOME_LIMIT . ' home-page spots used.';

        return parent::index();
    }

    /** Answer preview, and where each FAQ appears (the home page takes the first five marked for it). */
    protected function listRows(array $rows): array
    {
        $homeIds = array_column(model('FaqModel')->select('id')->where(['is_active' => 1, 'show_on_home' => 1])->orderBy('sort_order')->findAll(self::HOME_LIMIT), 'id');
        foreach ($rows as &$f) {
            $f['answer_preview'] = plain(preg_replace('/<[^>]+>/', ' ', (string) $f['answer']), 110);
            $f['where_label']    = match (true) {
                ! $f['is_active']                     => 'Hidden',
                in_array($f['id'], $homeIds)          => 'FAQ + home page',
                (bool) $f['show_on_home']             => 'FAQ page (home full)',
                default                               => 'FAQ page',
            };
        }

        return $rows;
    }
}
