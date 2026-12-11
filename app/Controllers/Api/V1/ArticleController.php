<?php

namespace App\Controllers\Api\V1;

use App\Libraries\ApiAuthContext;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use CodeIgniter\RESTful\ResourceController;

class ArticleController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $page     = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage  = min(20, max(1, (int)($this->request->getGet('per_page') ?? 4)));
        $category = trim((string)($this->request->getGet('category') ?? ''));
        $search   = trim((string)($this->request->getGet('search') ?? ''));

        $articleModel = new ArticleModel();
        $articles     = $articleModel->publishedQuery($category ?: null, $search ?: null)
            ->paginate($perPage, 'api_articles', $page);
        $pager = $articleModel->pager;

        return $this->respond([
            'status' => 'success',
            'data'   => $articles,
            'meta'   => [
                'page'        => $pager->getCurrentPage('api_articles'),
                'per_page'    => $perPage,
                'total'       => $pager->getTotal('api_articles'),
                'total_pages' => $pager->getPageCount('api_articles'),
                'has_more'    => $pager->getCurrentPage('api_articles') < $pager->getPageCount('api_articles'),
            ],
        ], 200);
    }

    public function show($slug = null)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->findWithDetailsBySlug((string)$slug);

        if (!$article || $article['status'] !== 'published') {
            return $this->failNotFound('Article not found.');
        }

        $comments = (new CommentModel())->approvedForArticle((int)$article['id']);

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'article'  => $article,
                'comments' => $comments,
            ],
        ], 200);
    }

    public function create()
    {
        $user    = ApiAuthContext::user();
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();

        $validation = service('validation');
        $validation->setRules([
            'title'       => 'required|min_length[3]|max_length[220]',
            'category_id' => 'required|is_natural_no_zero',
            'summary'     => 'required|min_length[5]',
            'body'        => 'required|min_length[10]',
        ]);

        if (!$validation->run($payload)) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => $validation->getErrors(),
            ], 422);
        }

        $category = (new CategoryModel())->find((int)$payload['category_id']);
        if (!$category) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => ['category_id' => 'Category does not exist.'],
            ], 422);
        }

        $status = in_array($user['role'], ['editor', 'admin'], true) && ($payload['status'] ?? 'draft') === 'published'
            ? 'published'
            : 'draft';

        $articleModel = new ArticleModel();
        $title        = trim((string)$payload['title']);
        $id           = $articleModel->insert([
            'category_id'  => (int)$payload['category_id'],
            'author_id'    => (int)$user['id'],
            'title'        => $title,
            'slug'         => $articleModel->generateUniqueSlug($title),
            'summary'      => trim((string)$payload['summary']),
            'body'         => trim((string)$payload['body']),
            'status'       => $status,
            'published_at' => $status === 'published' ? date('Y-m-d H:i:s') : null,
        ], true);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Article created.',
            'data'    => $articleModel->find($id),
        ]);
    }

    public function update($id = null)
    {
        $user         = ApiAuthContext::user();
        $articleModel = new ArticleModel();
        $article      = $articleModel->find((int)$id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        if ($user['role'] === 'reporter' && (int)$article['author_id'] !== (int)$user['id']) {
            return $this->failForbidden('Reporters can only update their own articles.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data    = [];

        if (isset($payload['title'])) {
            if (strlen(trim((string)$payload['title'])) < 3) {
                return $this->respond([
                    'status'  => 'error',
                    'message' => 'Validation failed.',
                    'errors'  => ['title' => 'Title must be at least 3 characters.'],
                ], 422);
            }
            $data['title'] = trim((string)$payload['title']);
            $data['slug']  = $articleModel->generateUniqueSlug($data['title'], (int)$id);
        }
        if (isset($payload['category_id'])) {
            $data['category_id'] = (int)$payload['category_id'];
        }
        if (isset($payload['summary'])) {
            $data['summary'] = trim((string)$payload['summary']);
        }
        if (isset($payload['body'])) {
            $data['body'] = trim((string)$payload['body']);
        }
        if (isset($payload['status']) && in_array($user['role'], ['editor', 'admin'], true)) {
            $status               = $payload['status'] === 'published' ? 'published' : 'draft';
            $data['status']       = $status;
            $data['published_at'] = $status === 'published'
                ? ($article['published_at'] ?? date('Y-m-d H:i:s'))
                : null;
        }

        if (empty($data)) {
            return $this->failValidationErrors(['payload' => 'No updatable fields provided.']);
        }

        $articleModel->update((int)$id, $data);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Article updated.',
            'data'    => $articleModel->find((int)$id),
        ], 200);
    }

    public function delete($id = null)
    {
        $user         = ApiAuthContext::user();
        $articleModel = new ArticleModel();
        $article      = $articleModel->find((int)$id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        if ($user['role'] === 'reporter' && (int)$article['author_id'] !== (int)$user['id']) {
            return $this->failForbidden('Reporters can only delete their own articles.');
        }

        $articleModel->delete((int)$id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'Article deleted.',
        ]);
    }
}
