<?php

namespace App\Controllers;

use App\Filters\ApiAuthFilter;
use App\Models\ApiTokenModel;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class ApiController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $payload  = $this->request->getJSON(true) ?? $this->request->getPost();
        $email    = strtolower(trim((string)($payload['email'] ?? '')));
        $password = (string)($payload['password'] ?? '');

        if ($email === '' || $password === '') {
            return $this->failValidationErrors(['email' => 'Email and password are required.']);
        }

        $user = (new UserModel())->where('email', $email)->first();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return $this->failUnauthorized('Invalid email or password.');
        }

        $token = (new ApiTokenModel())->issueToken((int)$user['id'], (string)($payload['device'] ?? 'api-client'));

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'token_type' => 'Bearer',
                'token'      => $token,
                'user'       => [
                    'id'    => (int)$user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ],
            ],
        ]);
    }

    public function me()
    {
        $u = ApiAuthFilter::$currentUser;
        return $this->respond([
            'status' => 'success',
            'data'   => ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']],
        ]);
    }

    public function logout()
    {
        if (ApiAuthFilter::$currentToken !== null) {
            (new ApiTokenModel())->revokeToken(ApiAuthFilter::$currentToken);
        }
        return $this->respond(['status' => 'success', 'message' => 'Token revoked.']);
    }

    public function articles()
    {
        $page     = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage  = min(20, max(1, (int)($this->request->getGet('per_page') ?? 4)));
        $category = trim((string)($this->request->getGet('category') ?? ''));
        $search   = trim((string)($this->request->getGet('search') ?? ''));

        $model    = new ArticleModel();
        $articles = $model->publishedQuery($category ?: null, $search ?: null)->paginate($perPage, 'api_articles', $page);
        $pager    = $model->pager;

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
        ]);
    }

    public function showArticle(string $slug)
    {
        $article = (new ArticleModel())->findWithDetailsBySlug($slug);
        if (!$article || $article['status'] !== 'published') {
            return $this->failNotFound('Article not found.');
        }

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'article'  => $article,
                'comments' => (new CommentModel())->approvedForArticle((int)$article['id']),
            ],
        ]);
    }

    public function createArticle()
    {
        $user       = ApiAuthFilter::$currentUser;
        $payload    = $this->request->getJSON(true) ?? $this->request->getPost();
        $validation = service('validation');
        $validation->setRules([
            'title'       => 'required|min_length[3]|max_length[220]',
            'category_id' => 'required|is_natural_no_zero',
            'summary'     => 'required|min_length[5]',
            'body'        => 'required|min_length[10]',
        ]);

        if (!$validation->run($payload)) {
            return $this->respond(['status' => 'error', 'message' => 'Validation failed.', 'errors' => $validation->getErrors()], 422);
        }

        if (!(new CategoryModel())->find((int)$payload['category_id'])) {
            return $this->respond(['status' => 'error', 'message' => 'Validation failed.', 'errors' => ['category_id' => 'Category does not exist.']], 422);
        }

        $status = in_array($user['role'], ['editor', 'admin'], true) && ($payload['status'] ?? 'draft') === 'published'
            ? 'published'
            : 'draft';

        $model = new ArticleModel();
        $title = trim((string)$payload['title']);
        $id    = $model->insert([
            'category_id'  => (int)$payload['category_id'],
            'author_id'    => (int)$user['id'],
            'title'        => $title,
            'slug'         => $model->generateUniqueSlug($title),
            'summary'      => trim((string)$payload['summary']),
            'body'         => trim((string)$payload['body']),
            'status'       => $status,
            'published_at' => $status === 'published' ? date('Y-m-d H:i:s') : null,
        ], true);

        return $this->respondCreated(['status' => 'success', 'message' => 'Article created.', 'data' => $model->find($id)]);
    }

    public function updateArticle(int $id)
    {
        $user    = ApiAuthFilter::$currentUser;
        $model   = new ArticleModel();
        $article = $model->find($id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }
        if ($user['role'] === 'reporter' && (int)$article['author_id'] !== (int)$user['id']) {
            return $this->failForbidden('Reporters can only update their own articles.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data    = [];

        if (isset($payload['title'])) {
            $data['title'] = trim((string)$payload['title']);
            $data['slug']  = $model->generateUniqueSlug($data['title'], $id);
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
            $data['published_at'] = $status === 'published' ? ($article['published_at'] ?? date('Y-m-d H:i:s')) : null;
        }

        if (empty($data)) {
            return $this->failValidationErrors(['payload' => 'No updatable fields provided.']);
        }

        $model->update($id, $data);
        return $this->respond(['status' => 'success', 'message' => 'Article updated.', 'data' => $model->find($id)]);
    }

    public function deleteArticle(int $id)
    {
        $user    = ApiAuthFilter::$currentUser;
        $model   = new ArticleModel();
        $article = $model->find($id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }
        if ($user['role'] === 'reporter' && (int)$article['author_id'] !== (int)$user['id']) {
            return $this->failForbidden('Reporters can only delete their own articles.');
        }

        $model->delete($id);
        return $this->respondDeleted(['status' => 'success', 'message' => 'Article deleted.']);
    }

    public function categories()
    {
        return $this->respond(['status' => 'success', 'data' => (new CategoryModel())->getAllWithPublishedCounts()]);
    }

    public function comments(string $slug)
    {
        $article = (new ArticleModel())->where('slug', $slug)->where('status', 'published')->first();
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }
        return $this->respond(['status' => 'success', 'data' => (new CommentModel())->approvedForArticle((int)$article['id'])]);
    }

    public function createComment(string $slug)
    {
        $article = (new ArticleModel())->where('slug', $slug)->where('status', 'published')->first();
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $body    = trim((string)($payload['body'] ?? ''));
        if (strlen($body) < 2 || strlen($body) > 1000) {
            return $this->respond(['status' => 'error', 'message' => 'Validation failed.', 'errors' => ['body' => 'Comment must be 2-1000 characters.']], 422);
        }

        $user   = ApiAuthFilter::$currentUser;
        $status = in_array($user['role'], ['editor', 'admin'], true) ? 'approved' : 'pending';
        $model  = new CommentModel();
        $id     = $model->insert([
            'article_id'  => (int)$article['id'],
            'user_id'     => (int)$user['id'],
            'author_name' => $user['name'],
            'body'        => $body,
            'status'      => $status,
        ], true);

        return $this->respondCreated(['status' => 'success', 'message' => 'Comment saved.', 'data' => $model->find($id)]);
    }
}
