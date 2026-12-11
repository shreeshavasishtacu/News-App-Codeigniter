<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $role   = (string)session()->get('user_role');
        $userId = (int)session()->get('user_id');

        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $commentModel  = new CommentModel();
        $userModel     = new UserModel();

        if ($role === 'reporter') {
            $totalArticles     = $articleModel->where('author_id', $userId)->countAllResults();
            $publishedArticles = $articleModel->where('author_id', $userId)->where('status', 'published')->countAllResults();
            $draftArticles     = $articleModel->where('author_id', $userId)->where('status', 'draft')->countAllResults();
        } else {
            $totalArticles     = $articleModel->countAllResults();
            $publishedArticles = $articleModel->where('status', 'published')->countAllResults();
            $draftArticles     = $articleModel->where('status', 'draft')->countAllResults();
        }

        return view('admin/dashboard', [
            'pageTitle' => 'Editorial Dashboard',
            'stats'     => [
                'articles'         => $totalArticles,
                'published'        => $publishedArticles,
                'drafts'           => $draftArticles,
                'categories'       => $categoryModel->countAllResults(),
                'pending_comments' => $commentModel->where('status', 'pending')->countAllResults(),
                'users'            => $userModel->countAllResults(),
            ],
        ]);
    }
}
