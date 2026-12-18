<?php

namespace App\Controllers\Admin;

class Coupons extends CrudController
{
    protected string $module    = 'catalogue';
    protected string $modelName = 'CouponModel';
    protected string $path      = 'admin/coupons';
    protected string $plural    = 'Coupons';
    protected string $singular  = 'Coupon';
    protected string $group     = 'Catalogue';
    protected string $intro     = 'Discount codes customers enter in the cart. A code works only while it is on, within its dates, under its usage limit and above its minimum order.';
    protected array $searchable = ['code', 'description'];
    protected array $columns    = ['code' => 'Code', 'discount_label' => 'Discount', 'min_label' => 'Minimum order', 'usage_label' => 'Used', 'dates_label' => 'Valid', 'state' => ['Status', 'badge'], 'is_active' => ['On', 'toggle']];
    protected array $listSub    = ['description', ''];
    protected array $fields     = [
        'code'         => ['label' => 'Code', 'type' => 'text', 'rules' => 'required|alpha_dash|max_length[40]|is_unique[coupons.code,id,{id}]', 'col' => 6, 'section' => 'Discount', 'help' => 'What customers type in the cart. Letters, numbers and dashes; saved in capitals.'],
        'description'  => ['label' => 'Internal note', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]', 'col' => 6, 'help' => 'Only shown in the admin, e.g. “Diwali newsletter”.'],
        'type'         => ['label' => 'Discount type', 'type' => 'select', 'options' => ['percent' => 'Percentage (%)', 'fixed' => 'Fixed amount (₹)'], 'rules' => 'required|in_list[percent,fixed]', 'col' => 6],
        'value'        => ['label' => 'Discount value', 'type' => 'number', 'step' => '0.01', 'rules' => 'required|greater_than[0]', 'col' => 6, 'help' => 'Percent (up to 100) or rupees, depending on the type.'],
        'min_subtotal' => ['label' => 'Minimum order (₹)', 'type' => 'number', 'step' => '0.01', 'rules' => 'permit_empty|greater_than_equal_to[0]', 'col' => 4, 'section' => 'Conditions', 'help' => 'Cart subtotal needed. Leave 0 for none.'],
        'max_discount' => ['label' => 'Maximum discount (₹)', 'type' => 'number', 'step' => '0.01', 'nullable' => true, 'rules' => 'permit_empty|greater_than[0]', 'col' => 4, 'help' => 'Optional cap for percentage coupons.'],
        'usage_limit'  => ['label' => 'Usage limit', 'type' => 'number', 'nullable' => true, 'rules' => 'permit_empty|is_natural_no_zero', 'col' => 4, 'help' => 'Total uses across all customers. Blank for unlimited.'],
        'starts_at'    => ['label' => 'Starts', 'type' => 'datetime', 'col' => 4, 'section' => 'Validity', 'help' => 'Blank to start immediately.'],
        'expires_at'   => ['label' => 'Expires', 'type' => 'datetime', 'col' => 4, 'help' => 'Blank for no expiry.'],
        'is_active'    => ['label' => 'Coupon is on', 'type' => 'checkbox', 'col' => 4, 'default' => 1],
    ];

    /** Plain-language columns for the list: "10% off · up to ₹200", "3 of 100" or "3 (no limit)", "Until 31 Dec 2026", and one status. */
    protected function listRows(array $rows): array
    {
        $now = date('Y-m-d H:i:s');
        foreach ($rows as &$c) {
            $value = rtrim(rtrim(number_format((float) $c['value'], 2, '.', ''), '0'), '.');
            $c['discount_label'] = $c['type'] === 'percent'
                ? $value . '% off' . ($c['max_discount'] !== null ? ' · up to ' . money($c['max_discount']) : '')
                : money($c['value']) . ' off';
            $c['min_label']   = (float) $c['min_subtotal'] > 0 ? money($c['min_subtotal']) : 'None';
            $c['usage_label'] = (int) $c['used_count'] . ($c['usage_limit'] !== null ? ' of ' . (int) $c['usage_limit'] : ' (no limit)');
            $fmt              = static fn ($d) => date('j M Y', strtotime((string) $d));
            $c['dates_label'] = match (true) {
                $c['starts_at'] && $c['expires_at'] => $fmt($c['starts_at']) . ' – ' . $fmt($c['expires_at']),
                (bool) $c['expires_at']             => 'Until ' . $fmt($c['expires_at']),
                (bool) $c['starts_at']              => 'From ' . $fmt($c['starts_at']),
                default                             => 'No end date',
            };
            // Same checks as the cart (CartService::validCoupon), minus the per-order minimum.
            $c['state'] = match (true) {
                ! $c['is_active']                                                            => 'inactive',
                $c['expires_at'] && $c['expires_at'] < $now                                  => 'expired',
                $c['usage_limit'] !== null && (int) $c['used_count'] >= (int) $c['usage_limit'] => 'used_up',
                $c['starts_at'] && $c['starts_at'] > $now                                    => 'scheduled',
                default                                                                      => 'active',
            };
        }

        return $rows;
    }

    protected function beforeSave(array $data, ?int $id): array
    {
        $data['code'] = strtoupper((string) $data['code']);
        if ($data['type'] === 'percent') {
            $data['value'] = min(100, (float) $data['value']);
        }

        return $data;
    }
}
