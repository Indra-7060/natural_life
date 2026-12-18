<?php

namespace App\Controllers\Admin;

use CodeIgniter\Model;

class BlogCategories extends CrudController
{
    protected string $module    = 'blog';
    protected string $modelName = 'BlogCategoryModel';
    protected string $path      = 'admin/blog-categories';
    protected string $plural    = 'Blog categories';
    protected string $singular  = 'Blog category';
    protected string $group     = 'Blog';
    protected string $orderBy   = 'name';
    protected string $orderDir  = 'ASC';
    protected string $intro     = 'Topics for grouping blog posts. Each has its own page on the blog, and filter buttons appear above the posts once there are two or more categories. Deleting a category keeps its posts, without a category.';
    protected array $searchable = ['name', 'slug'];
    protected array $columns    = ['name' => 'Category', 'post_count' => ['Posts', 'number'], 'live_count' => ['On the blog', 'number']];
    protected array $listSub    = ['slug', '/blog/category/'];
    protected string $publicUrl = 'blog/category/{slug}';
    protected array $fields     = [
        'name' => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|max_length[120]', 'col' => 6, 'help' => 'Shown as the page heading and on each post, e.g. “Recipes”.'],
        'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'rules' => 'permit_empty|max_length[140]|is_unique[blog_categories.slug,id,{id}]', 'col' => 6, 'help' => 'The address is /blog/category/your-slug. Leave blank to create it from the name.'],
    ];

    /** Post counts per category; "on the blog" uses the blog's own rule (published and dated in the past). */
    protected function listQuery(Model $model): void
    {
        $now = db_connect()->escape(date('Y-m-d H:i:s'));
        $model->select('blog_categories.*, (SELECT COUNT(*) FROM blog_posts p WHERE p.category_id = blog_categories.id) AS post_count, (SELECT COUNT(*) FROM blog_posts p WHERE p.category_id = blog_categories.id AND p.is_published = 1 AND p.published_at <= ' . $now . ') AS live_count', false);
    }
}
