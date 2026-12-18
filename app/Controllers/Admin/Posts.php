<?php

namespace App\Controllers\Admin;

use CodeIgniter\Model;

class Posts extends CrudController
{
    protected string $module      = 'blog';
    protected string $modelName   = 'BlogPostModel';
    protected string $path        = 'admin/posts';
    protected string $plural      = 'Blog posts';
    protected string $singular    = 'Post';
    protected string $group       = 'Blog';
    protected string $orderBy     = 'published_at';
    protected string $mediaFolder = 'blog';
    protected array $searchable   = ['title', 'excerpt'];
    protected array $columns      = ['image' => ['Image', 'image'], 'title' => 'Title', 'published_at' => ['Published', 'date'], 'is_published' => ['Live', 'toggle']];

    /** List with Published / Scheduled / Drafts tabs, matching what the blog shows (Blog::index: published and dated in the past). */
    public function index(): string
    {
        $q      = trim((string) $this->request->getGet('q'));
        $show   = (string) $this->request->getGet('show');
        $cat    = (int) $this->request->getGet('category');
        $now    = date('Y-m-d H:i:s');
        $model  = model('BlogPostModel')->select('blog_posts.*, blog_categories.name AS category_name')
            ->join('blog_categories', 'blog_categories.id = blog_posts.category_id', 'left');
        if ($q !== '') {
            $model->groupStart()->like('blog_posts.title', $q)->orLike('blog_posts.excerpt', $q)->orLike('blog_posts.author_name', $q)->groupEnd();
        }
        if ($cat) {
            $model->where('blog_posts.category_id', $cat);
        }
        match ($show) {
            'live'      => $model->where('blog_posts.is_published', 1)->where('blog_posts.published_at <=', $now),
            'scheduled' => $model->where('blog_posts.is_published', 1)->where('blog_posts.published_at >', $now),
            'draft'     => $model->where('blog_posts.is_published', 0),
            default     => null,
        };
        $rows   = $model->orderBy('blog_posts.published_at', 'DESC')->orderBy('blog_posts.id', 'DESC')->paginate($this->perPage, 'admin');
        $counts = db_connect()->query('SELECT COUNT(*) all_n, SUM(is_published = 1 AND published_at <= ?) live, SUM(is_published = 1 AND published_at > ?) scheduled, SUM(is_published = 0) draft FROM blog_posts', [$now, $now])->getRowArray();

        return $this->render('admin/posts/index', [
            'title'       => $this->plural,
            'breadcrumbs' => [[$this->group, null], [$this->plural, null]],
            'rows'        => $rows,
            'pager'       => $model->pager,
            'counts'      => array_map('intval', $counts),
            'categories'  => model('BlogCategoryModel')->orderBy('name')->findAll(),
            'q'           => $q, 'show' => $show, 'cat' => $cat, 'now' => $now,
            'found'       => $model->pager->getTotal('admin'),
        ]);
    }

    protected function fields(?array $row = null): array
    {
        $cats = array_column(model('BlogCategoryModel')->orderBy('name')->findAll(), 'name', 'id');

        return [
            'title'            => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max_length[220]', 'section' => 'Article'],
            'slug'             => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'rules' => 'permit_empty|max_length[240]|is_unique[blog_posts.slug,id,{id}]', 'help' => 'The address is /blog/your-slug. Leave blank to create it from the title. Changing it breaks existing links unless you add a redirect.'],
            'excerpt'          => ['label' => 'Summary', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[600]', 'help' => 'One or two sentences shown on the blog listing and in “related posts”.'],
            'content'          => ['label' => 'Article', 'type' => 'richtext', 'rules' => 'required'],
            'category_id'      => ['label' => 'Category', 'type' => 'select', 'options' => ['' => '— None —'] + $cats, 'rules' => 'permit_empty|is_natural_no_zero', 'col' => 6, 'section' => 'Details'],
            'author_name'      => ['label' => 'Author', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]', 'col' => 6],
            'image'            => ['label' => 'Cover image', 'type' => 'image', 'col' => 6, 'help' => 'Shown at the top of the post and on the blog. Square images work best.'],
            'published_at'     => ['label' => 'Publish date', 'type' => 'datetime', 'col' => 6, 'section' => 'Publishing', 'help' => 'Blank means now. A future date schedules the post: it appears on the blog from that date.'],
            'is_published'     => ['label' => 'Published (untick to keep as a draft)', 'type' => 'checkbox', 'col' => 6, 'default' => 1],
            'meta_title'       => ['label' => 'SEO title', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]', 'section' => 'Search engines', 'help' => 'Optional. Uses the post title when blank. Aim for 50–60 characters.'],
            'meta_description' => ['label' => 'SEO description', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[320]', 'help' => 'Optional. Uses the summary when blank. Aim for 140–160 characters.'],
        ];
    }

    /** "View on website" on the edit page, only once the post is actually on the blog. */
    protected function publicLink(array $row): ?string
    {
        return $row['is_published'] && $row['published_at'] && $row['published_at'] <= date('Y-m-d H:i:s') ? site_url('blog/' . rawurlencode($row['slug'])) : null;
    }

    protected function beforeSave(array $data, ?int $id): array
    {
        $data['published_at'] = $data['published_at'] ?: date('Y-m-d H:i:s');

        return $data;
    }
}
