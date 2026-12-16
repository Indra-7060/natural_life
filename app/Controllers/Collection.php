<?php

namespace App\Controllers;

final class Collection extends BaseController
{
    public const PAGES = [
        'our-story' => 'Our Story',
        'recipes' => 'Recipes & Lifestyle',
        'recipe-details' => 'Soft everyday phulkas',
        'recipe-atta-halwa' => 'Slow-roasted atta halwa',
        'recipe-til-gul-ladoo' => 'Til-gul ladoos with jaggery',
        'recipe-masala-chai' => 'Ginger and cardamom masala chai',
        'product-category' => 'Product categories',
    ];

    public function show(string $name): string
    {
        return $this->render('design/' . $name, [], $this->seo(['title' => self::PAGES[$name]]));
    }
}
