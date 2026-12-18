<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;

class Customers extends AdminController
{
    protected string $module = 'customers';

    public function index(): string
    {
        $model  = model('CustomerModel');
        $q      = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        $model->select('customers.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = customers.id) AS order_count,
            (SELECT COALESCE(SUM(o.grand_total),0) FROM orders o WHERE o.customer_id = customers.id AND o.payment_status = "paid") AS spent,
            (SELECT MAX(o.created_at) FROM orders o WHERE o.customer_id = customers.id) AS last_order_at', false);
        if ($q !== '') {
            $model->groupStart()->like('email', $q)->orLike('first_name', $q)->orLike('last_name', $q)->orLike('phone', $q)->groupEnd();
        }
        if ($status === 'active' || $status === 'disabled') {
            $model->where('is_active', $status === 'active' ? 1 : 0);
        }
        $rows = $model->orderBy('id', 'DESC')->paginate(20, 'admin');

        // Totals for the tabs above the table (all customers, ignoring the search).
        $counts = ['active' => 0, 'disabled' => 0];
        foreach (db_connect()->table('customers')->select('is_active, COUNT(*) AS n')->groupBy('is_active')->get()->getResultArray() as $r) {
            $counts[$r['is_active'] ? 'active' : 'disabled'] += (int) $r['n'];
        }

        return $this->render('admin/customers/index', [
            'title' => 'Customers', 'breadcrumbs' => [['Sales', null], ['Customers', null]],
            'rows' => $rows, 'pager' => $model->pager, 'q' => $q, 'status' => $status,
            'counts' => $counts, 'total' => $model->pager->getTotal('admin'),
        ]);
    }

    public function show(int $id): string
    {
        $customer = model('CustomerModel')->find($id);
        if (! $customer) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->render('admin/customers/show', [
            'title'       => trim($customer['first_name'] . ' ' . $customer['last_name']),
            'breadcrumbs' => [['Sales', null], ['Customers', site_url('admin/customers')], [$customer['email'], null]],
            'customer'    => $customer,
            'orders'      => model('OrderModel')->where('customer_id', $id)->orderBy('id', 'DESC')->findAll(50),
            'stats'       => db_connect()->table('orders')->where('customer_id', $id)
                ->select('COUNT(*) AS orders, SUM(CASE WHEN payment_status = "paid" THEN 1 ELSE 0 END) AS paid_orders, COALESCE(SUM(CASE WHEN payment_status = "paid" THEN grand_total ELSE 0 END), 0) AS spent, MIN(created_at) AS first_order_at, MAX(created_at) AS last_order_at', false)
                ->get()->getRowArray(),
            'addresses'   => model('CustomerAddressModel')->where('customer_id', $id)->orderBy('is_default', 'DESC')->findAll(),
        ]);
    }

    /** Enable or disable a customer's ability to sign in. */
    public function toggle(int $id)
    {
        $model    = model('CustomerModel');
        $customer = $model->find($id);
        if (! $customer) {
            throw PageNotFoundException::forPageNotFound();
        }
        $model->update($id, ['is_active' => $customer['is_active'] ? 0 : 1]);

        return redirect()->back()->with('success', $customer['is_active'] ? 'Customer account disabled.' : 'Customer account enabled.');
    }
}
