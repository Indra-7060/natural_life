<?php

namespace App\Controllers\Admin;

class Menus extends AdminController
{
    protected string $module = 'content';

    /** Where each menu location shows on the website: [area, description]. */
    public const LOCATIONS = [
        'primary'        => ['Header', 'Top of every page, and the mobile menu'],
        'footer_company' => ['Footer', '“Company” column'],
        'footer_learn'   => ['Footer', '“Low GI” column'],
        'footer_shop'    => ['Footer', '“Shop” column'],
        'legal'          => ['Footer', 'Bottom bar, next to the copyright'],
    ];

    public function index(): string
    {
        $db    = db_connect();
        $menus = $db->table('menus m')->select('m.*, (SELECT COUNT(*) FROM menu_items i WHERE i.menu_id = m.id) AS item_count, (SELECT COUNT(*) FROM menu_items i WHERE i.menu_id = m.id AND i.is_active = 0) AS hidden_count', false)->orderBy('m.id')->get()->getResultArray();
        $top   = $db->table('menu_items')->select('menu_id, label, is_active')->where('parent_id', null)->orderBy('sort_order')->get()->getResultArray();
        foreach ($menus as &$m) {
            $m['top'] = array_values(array_filter($top, static fn ($i) => (int) $i['menu_id'] === (int) $m['id']));
        }

        return $this->render('admin/menus/index', [
            'title' => 'Navigation', 'breadcrumbs' => [['Website content', null], ['Navigation', null]],
            'menus' => $menus,
        ]);
    }
}
