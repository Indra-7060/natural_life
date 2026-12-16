<?php

namespace App\Libraries;

/** Connect the design's product keys and templates to the published catalogue. */
final class Storefront
{
    public static function catalogue(): array
    {
        $design = json_decode(file_get_contents(APPPATH . 'Config/storefront.json'), true, 512, JSON_THROW_ON_ERROR);
        $packs = [];
        foreach (db_connect()->table('product_variations')->where('is_active', 1)->orderBy('sort_order')->get()->getResultArray() as $pack) {
            $packs[$pack['product_id']][] = $pack;
        }

        $items = [];
        foreach (model('ProductModel')->catalogue()->findAll() as $row) {
            $item = $design[$row['slug']] ?? [
                'id' => 'product-' . $row['id'], 'template' => null, 'name' => $row['name'],
                'cat' => $row['category_slug'], 'category' => $row['category_name'],
                'label' => $row['pack_label'], 'keywords' => $row['tagline'],
            ];
            $variable = $row['type'] === 'variable';
            $variants = [];
            foreach ($variable ? ($packs[$row['id']] ?? []) : [$row] as $v) {
                $regular = (float) $v['regular_price'];
                $price = min($regular, (float) ($v['sale_price'] ?? $regular));
                $variants[] = [
                    'variationId' => $variable ? (int) $v['id'] : null,
                    'label' => $variable ? preg_replace('/(\d)\s*(kg|g)$/i', '$1 $2', $v['label']) : $item['label'],
                    'price' => $price, 'was' => $regular > $price ? $regular : null,
                    'available' => $v['stock_status'] === 'in_stock',
                ];
            }
            if (!$variants) {
                continue;
            }
            $prices = array_column($variants, 'price');
            $item['range'] = money(min($prices)) . (min($prices) < max($prices) ? ' – ' . money(max($prices)) : '');
            $items[$item['id']] = $item + [
                'sourceCategory' => $row['category_slug'],
                'productId' => (int) $row['id'], 'slug' => $row['slug'],
                'url' => '/product/' . $row['slug'], 'image' => media_url($row['image'], 'md'),
                'inStock' => in_array(true, array_column($variants, 'available'), true),
                'variants' => $variants,
            ];
        }
        $order = array_flip(array_keys($design));
        foreach ($items as $key => $entry) {
            $items[$key]['order'] = $order[$entry['slug']] ?? 99;
        }
        uasort($items, static fn ($a, $b) => $a['order'] <=> $b['order']);
        return $items;
    }
}
