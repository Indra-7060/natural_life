<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Model;

/** Items of one navigation menu (?menu=ID). Reached from Admin > Navigation. */
class MenuItems extends CrudController
{
    protected string $module    = 'content';
    protected string $modelName = 'MenuItemModel';
    protected string $path      = 'admin/menu-items';
    protected string $plural    = 'Menu items';
    protected string $singular  = 'Link';
    protected string $group     = 'Navigation';
    protected string $orderBy   = 'COALESCE(menu_items.parent_id, menu_items.id), menu_items.parent_id IS NOT NULL, menu_items.sort_order';
    protected string $orderDir  = '';
    protected int $perPage      = 100;
    protected array $columns    = ['label_tree' => 'Label', 'url' => 'Link', 'group_label' => 'Column heading', 'sort_order' => 'Order', 'is_active' => ['Active', 'toggle']];

    private function menu(): array
    {
        $id   = (int) ($this->request->getGet('menu') ?: $this->request->getPost('menu_id'));
        $menu = model('MenuModel')->find($id);
        if (! $menu) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $menu;
    }

    /** Edit/add screens: back link and breadcrumb name the menu, under Navigation. */
    protected function form(?array $row): string
    {
        $this->plural   = $this->menu()['name'];
        $this->singular = 'Link';
        $this->group    = 'Navigation';

        return parent::form($row);
    }

    protected function contextQuery(): string
    {
        return '?menu=' . $this->menu()['id'];
    }

    public function index(): string
    {
        $menu  = $this->menu();
        $items = model('MenuItemModel')->where('menu_id', $menu['id'])->orderBy('sort_order')->orderBy('id')->findAll();
        $tops  = array_values(array_filter($items, static fn ($i) => $i['parent_id'] === null));
        foreach ($tops as &$t) {
            $t['children'] = array_values(array_filter($items, static fn ($i) => (int) $i['parent_id'] === (int) $t['id']));
        }

        return $this->render('admin/menus/items', [
            'title'       => $menu['name'],
            'breadcrumbs' => [['Website content', null], ['Navigation', site_url('admin/menus')], [$menu['name'], null]],
            'menu'        => $menu,
            'where'       => Menus::LOCATIONS[$menu['location']] ?? ['', $menu['location']],
            'tops'        => $tops,
            'total'       => count($items),
            'hidden'      => count(array_filter($items, static fn ($i) => ! $i['is_active'])),
            'path'        => $this->path,
            'ctx'         => $this->contextQuery(),
        ]);
    }

    protected function listQuery(Model $model): void
    {
        $model->select('menu_items.*, IF(menu_items.parent_id IS NULL, menu_items.label, CONCAT("— ", menu_items.label)) AS label_tree', false)
            ->where('menu_items.menu_id', $this->menu()['id']);
    }

    protected function fields(?array $row = null): array
    {
        $menu    = $this->menu();
        $parents = model('MenuItemModel')->where(['menu_id' => $menu['id'], 'parent_id' => null])->orderBy('sort_order')->findAll();
        $options = ['' => '— Top level —'];
        foreach ($parents as $p) {
            if (! $row || (int) $p['id'] !== (int) $row['id']) {
                $options[$p['id']] = $p['label'];
            }
        }

        return [
            'label'        => ['label' => 'Label', 'type' => 'text', 'rules' => 'required|max_length[120]', 'col' => 6, 'section' => 'Link'],
            'url'          => ['label' => 'Link', 'type' => 'text', 'rules' => 'required|max_length[255]', 'col' => 6, 'help' => 'A path on this site (e.g. /shop) or a full https:// address.'],
            'parent_id'    => ['label' => 'Show inside', 'type' => 'select', 'options' => $options, 'rules' => 'permit_empty|is_natural_no_zero', 'col' => 6, 'section' => 'Placement', 'help' => 'Top level, or inside another item’s drop-down.'],
            'group_label'  => ['label' => 'Column heading in the drop-down', 'type' => 'text', 'rules' => 'permit_empty|max_length[80]', 'col' => 6, 'help' => 'Drop-down items with the same heading are grouped together.'],
            'description'  => ['label' => 'Short description', 'type' => 'text', 'rules' => 'permit_empty|max_length[160]', 'col' => 6, 'help' => 'Optional one-line note under the label in a drop-down.'],
            'sort_order'   => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 6, 'help' => 'Lower numbers come first.'],
            'open_new_tab' => ['label' => 'Open in a new tab', 'type' => 'checkbox', 'col' => 6],
            'is_active'    => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 6, 'default' => 1],
        ];
    }

    protected function beforeSave(array $data, ?int $id): array
    {
        $data['menu_id'] = $this->menu()['id'];

        return $data;
    }
}
