<?php

namespace App\Controllers\Admin;

use CodeIgniter\Model;

class Users extends CrudController
{
    protected string $module    = 'users';
    protected string $modelName = 'AdminUserModel';
    protected string $path      = 'admin/users';
    protected string $plural    = 'Admin users';
    protected string $singular  = 'Admin user';
    protected string $group     = 'Configuration';
    protected string $orderBy   = 'admin_users.name';
    protected string $orderDir  = 'ASC';
    protected string $intro     = 'People who can sign in to this admin. Each person gets their own account; never share a login.';
    protected array $searchable = ['admin_users.name', 'admin_users.email'];
    protected array $columns    = ['name' => 'Name', 'role_name' => 'Role', 'role_access' => 'Can manage', 'last_login_at' => ['Last sign-in', 'date'], 'state' => ['Status', 'badge'], 'is_active' => ['Can sign in', 'toggle']];
    protected array $listSub    = ['email', ''];

    protected function listQuery(Model $model): void
    {
        $model->select('admin_users.*, roles.name AS role_name, roles.description AS role_access')->join('roles', 'roles.id = admin_users.role_id');
    }

    protected function listRows(array $rows): array
    {
        foreach ($rows as &$u) {
            $u['name']  .= (int) $u['id'] === (int) $this->admin['id'] ? ' (you)' : '';
            $u['state'] = ! $u['is_active'] ? 'disabled' : ($u['must_change_password'] ? 'must_change' : 'active');
        }

        return $rows;
    }

    protected function fields(?array $row = null): array
    {
        return [
            'name'      => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|max_length[120]', 'col' => 6, 'section' => 'Account'],
            'email'     => ['label' => 'Email (used to sign in)', 'type' => 'email', 'rules' => 'required|valid_email|max_length[190]|is_unique[admin_users.email,id,{id}]', 'col' => 6],
            'password'  => ['label' => $row ? 'New password' : 'Password', 'type' => 'password', 'rules' => 'required|min_length[10]|max_length[72]', 'col' => 6, 'help' => ($row ? 'Leave blank to keep the current password. ' : '') . 'At least 10 characters. The person is asked to choose their own at first sign-in.'],
            'role_id'   => ['label' => 'Role', 'type' => 'select', 'options' => array_column(model('RoleModel')->orderBy('id')->findAll(), 'name', 'id'), 'rules' => 'required|is_natural_no_zero', 'col' => 6, 'section' => 'Access', 'help' => implode(' ', array_map(static fn ($r) => $r['name'] . ': ' . rtrim((string) $r['description'], '.') . '.', model('RoleModel')->orderBy('id')->findAll()))],
            'is_active' => ['label' => 'Can sign in', 'type' => 'checkbox', 'col' => 6, 'default' => 1, 'help' => 'Turn off to block access without deleting the account.'],
        ];
    }

    protected function beforeSave(array $data, ?int $id): array
    {
        $data['email'] = strtolower((string) $data['email']);
        if (isset($data['password_hash']) && $id !== (int) $this->admin['id']) {
            $data['must_change_password'] = 1;
        }
        // Never let the last active super admin be demoted or deactivated.
        if ($id && $this->isLastSuperAdmin($id) && (! $data['is_active'] || (int) $data['role_id'] !== $this->superRoleId())) {
            $data['is_active'] = 1;
            $data['role_id']   = $this->superRoleId();
            session()->setFlashdata('info', 'The last Super Admin must stay active with full access.');
        }

        return $data;
    }

    protected function blockDelete(array $row): ?string
    {
        if ((int) $row['id'] === (int) $this->admin['id']) {
            return 'You cannot delete your own account.';
        }

        return $this->isLastSuperAdmin((int) $row['id']) ? 'The last Super Admin cannot be deleted.' : null;
    }

    public function toggle(int $id, string $field)
    {
        if ($id === (int) $this->admin['id'] || $this->isLastSuperAdmin($id)) {
            return redirect()->back()->with('error', 'This account must stay active.');
        }

        return parent::toggle($id, $field);
    }

    private function superRoleId(): int
    {
        return (int) model('RoleModel')->where('slug', 'super-admin')->first()['id'];
    }

    private function isLastSuperAdmin(int $id): bool
    {
        $supers = model('AdminUserModel')->where(['role_id' => $this->superRoleId(), 'is_active' => 1])->findColumn('id') ?? [];

        return count($supers) === 1 && (int) $supers[0] === $id;
    }
}
