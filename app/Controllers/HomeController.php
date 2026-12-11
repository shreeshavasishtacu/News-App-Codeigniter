<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $articles = $articleModel->publishedQuery()->paginate(4, 'news');

        return view('public/home', [
            'pageTitle'  => 'Latest Technology News',
            'articles'   => $articles,
            'pager'      => $articleModel->pager,
            'categories' => $categoryModel->getAllWithPublishedCounts(),
        ]);
    }

    public function category(string $slug): string
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->where('slug', $slug)->first();

        if (!$category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $articleModel = new ArticleModel();
        $articles     = $articleModel->publishedQuery($slug)->paginate(4, 'news');

        return view('public/category', [
            'pageTitle'  => $category['name'],
            'category'   => $category,
            'articles'   => $articles,
            'pager'      => $articleModel->pager,
            'categories' => $categoryModel->getAllWithPublishedCounts(),
        ]);
    }

    public function search(): string
    {
        $q             = trim((string)$this->request->getGet('q'));
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $articles = [];
        $pager    = null;
        if ($q !== '') {
            $articles = $articleModel->publishedQuery(null, $q)->paginate(4, 'news');
            $pager    = $articleModel->pager;
        }

        return view('public/search', [
            'pageTitle'   => $q !== '' ? 'Search: ' . $q : 'Search News',
            'searchQuery' => $q,
            'articles'    => $articles,
            'pager'       => $pager,
            'categories'  => $categoryModel->getAllWithPublishedCounts(),
        ]);
    }

    public function article(string $slug): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $commentModel  = new CommentModel();

        $article = $articleModel->findWithDetailsBySlug($slug);
        $role    = session()->get('user_role');
        $canViewDraft = in_array($role, ['editor', 'admin'], true)
            || ($role === 'reporter' && (int)($article['author_id'] ?? 0) === (int)session()->get('user_id'));

        if (!$article || ($article['status'] !== 'published' && !$canViewDraft)) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        return view('public/article', [
            'pageTitle'  => $article['title'],
            'article'    => $article,
            'comments'   => $commentModel->approvedForArticle((int)$article['id']),
            'categories' => $categoryModel->getAllWithPublishedCounts(),
        ]);
    }

    public function liveFeed(): string
    {
        $categoryModel = new CategoryModel();

        return view('public/live_feed', [
            'pageTitle'  => 'Live REST API Feed',
            'categories' => $categoryModel->getAllWithPublishedCounts(),
        ]);
    }
}
