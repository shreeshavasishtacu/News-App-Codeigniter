<?php

namespace App\Controllers\Api\V1;

use App\Libraries\ApiAuthContext;
use App\Models\ArticleModel;
use App\Models\CommentModel;
use CodeIgniter\RESTful\ResourceController;

class CommentController extends ResourceController
{
    protected $format = 'json';

    public function index(string $slug)
    {
        $article = (new ArticleModel())->where('slug', $slug)->where('status', 'published')->first();
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $comments = (new CommentModel())->approvedForArticle((int)$article['id']);

        return $this->respond([
            'status' => 'success',
            'data'   => $comments,
        ], 200);
    }

    public function create(string $slug)
    {
        $article = (new ArticleModel())->where('slug', $slug)->where('status', 'published')->first();
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $body    = trim((string)($payload['body'] ?? ''));

        if (strlen($body) < 2 || strlen($body) > 1000) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => ['body' => 'Comment must be between 2 and 1000 characters.'],
            ], 422);
        }

        $user   = ApiAuthContext::user();
        $status = in_array($user['role'], ['editor', 'admin'], true) ? 'approved' : 'pending';

        $commentModel = new CommentModel();
        $id           = $commentModel->insert([
            'article_id'  => (int)$article['id'],
            'user_id'     => (int)$user['id'],
            'author_name' => $user['name'],
            'body'        => $body,
            'status'      => $status,
        ], true);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => $status === 'approved' ? 'Comment published.' : 'Comment submitted for moderation.',
            'data'    => $commentModel->find($id),
        ]);
    }
}
