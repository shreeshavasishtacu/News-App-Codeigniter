<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CommentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CommentController extends BaseController
{
    public function store(string $slug)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->where('slug', $slug)->where('status', 'published')->first();

        if (!$article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (!$this->validate(['body' => 'required|min_length[2]|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role   = (string)session()->get('user_role');
        $status = in_array($role, ['editor', 'admin'], true) ? 'approved' : 'pending';

        $commentModel = new CommentModel();
        $commentModel->insert([
            'article_id'  => (int)$article['id'],
            'user_id'     => (int)session()->get('user_id'),
            'author_name' => (string)session()->get('user_name'),
            'body'        => trim((string)$this->request->getPost('body')),
            'status'      => $status,
        ]);

        $msg = $status === 'approved'
            ? 'Comment published.'
            : 'Comment submitted and awaiting editor moderation.';

        return redirect()->to('/article/' . $article['slug'] . '#comments')->with('success', $msg);
    }
}
