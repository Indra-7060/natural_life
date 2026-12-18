<?php

namespace App\Controllers\Admin;

class Team extends CrudController
{
    protected string $module      = 'content';
    protected string $modelName   = 'TeamMemberModel';
    protected string $path        = 'admin/team';
    protected string $plural      = 'Team members';
    protected string $singular    = 'Team member';
    protected string $group       = 'Website content';
    protected string $orderBy     = 'sort_order';
    protected string $orderDir    = 'ASC';
    protected string $mediaFolder = 'team';
    protected array $searchable   = ['name', 'designation', 'group'];
    protected array $columns      = ['image' => ['Photo', 'image'], 'name' => 'Name', 'designation' => 'Designation', 'group' => 'Group', 'sort_order' => 'Order', 'is_active' => ['On website', 'toggle']];
    protected string $publicUrl   = 'team';

    /** Grouped like the website's Team page (Page::show, pages/team.php): groups in order of their first member. */
    public function index(): string
    {
        $q    = trim((string) $this->request->getGet('q'));
        $list = model('TeamMemberModel')->orderBy('sort_order')->orderBy('id');
        if ($q !== '') {
            $list->groupStart()->like('name', $q)->orLike('designation', $q)->orLike('group', $q)->groupEnd();
        }
        $rows   = $list->findAll();
        $groups = [];
        foreach ($rows as $r) {
            $groups[$r['group']][] = $r;
        }
        $all = model('TeamMemberModel')->select('is_active')->findAll();

        return $this->render('admin/team/index', [
            'title'       => $this->plural,
            'breadcrumbs' => [[$this->group, null], [$this->plural, null]],
            'groups'      => $groups,
            'q'           => $q,
            'total'       => count($all),
            'shown'       => count(array_filter($all, static fn ($r) => $r['is_active'])),
            'found'       => count($rows),
            'path'        => $this->path,
        ]);
    }

    protected function fields(?array $row = null): array
    {
        $existing = array_column(db_connect()->table('team_members')->select('`group`', false)->groupBy('group')->orderBy('MIN(sort_order)', '', false)->get()->getResultArray(), 'group');

        return [
            'name'        => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|max_length[120]', 'col' => 6, 'section' => 'Person'],
            'designation' => ['label' => 'Designation', 'type' => 'text', 'rules' => 'permit_empty|max_length[160]', 'col' => 6, 'help' => 'e.g. Founder & Managing Director'],
            'image'       => ['label' => 'Photo', 'type' => 'image', 'col' => 6, 'help' => 'Portrait, at least 500 × 575 px.'],
            'bio'         => ['label' => 'Short bio', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[1000]', 'col' => 6, 'help' => 'Optional. Shown under the name on the Team page.'],
            'group'       => ['label' => 'Group heading', 'type' => 'text', 'rules' => 'required|max_length[60]', 'col' => 6, 'default' => 'Key People', 'section' => 'Team page', 'help' => 'People with the same heading are shown together; the first group is shown largest.' . ($existing ? ' Current groups: ' . implode(', ', $existing) . '.' : '')],
            'sort_order'  => ['label' => 'Display order', 'type' => 'number', 'rules' => 'permit_empty|integer', 'col' => 3, 'help' => 'Lower numbers first.'],
            'is_active'   => ['label' => 'Show on the website', 'type' => 'checkbox', 'col' => 3, 'default' => 1],
        ];
    }
}
