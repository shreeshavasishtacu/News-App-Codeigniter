<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    public function index(): string
    {
        $role         = (string)session()->get('user_role');
        $userId       = (int)session()->get('user_id');
        $statusFilter = (string)($this->request->getGet('status') ?? 'all');
        $authorOnly   = $role === 'reporter' ? $userId : null;

        $articleModel = new ArticleModel();
        $articles     = $articleModel->adminListQuery($authorOnly, $statusFilter)->paginate(8, 'admin_articles');

        return view('admin/articles/index', [
            'pageTitle'    => 'Manage Articles',
            'articles'     => $articles,
            'pager'        => $articleModel->pager,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create()
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->orderBy('name', 'ASC')->findAll();

        if ($this->request->is('post')) {
            $rules = [
                'title'       => 'required|min_length[3]|max_length[220]',
                'category_id' => 'required|is_natural_no_zero',
                'summary'     => 'required|min_length[5]',
                'body'        => 'required|min_length[10]',
                'image'       => 'permit_empty|uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $role   = (string)session()->get('user_role');
            $status = in_array($role, ['editor', 'admin'], true) && $this->request->getPost('status') === 'published'
                ? 'published'
                : 'draft';

            $imageName = null;
            $file      = $this->request->getFile('image');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imageName = $file->getRandomName();
                $file->move(FCPATH . 'uploads', $imageName);
            }

            $articleModel = new ArticleModel();
            $title        = trim((string)$this->request->getPost('title'));

            $articleModel->insert([
                'category_id'  => (int)$this->request->getPost('category_id'),
                'author_id'    => (int)session()->get('user_id'),
                'title'        => $title,
                'slug'         => $articleModel->generateUniqueSlug($title),
                'summary'      => trim((string)$this->request->getPost('summary')),
                'body'         => trim((string)$this->request->getPost('body')),
                'image'        => $imageName,
                'status'       => $status,
                'published_at' => $status === 'published' ? date('Y-m-d H:i:s') : null,
            ]);

            return redirect()->to('/admin/articles')->with('success', 'Article saved as ' . $status . '.');
        }

        return view('admin/articles/form', [
            'pageTitle'  => 'New Article',
            'categories' => $categories,
            'article'    => null,
        ]);
    }

    public function edit(int $id)
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $article       = $articleModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (!$this->canModify($article)) {
            return $this->forbiddenResponse();
        }

        if ($this->request->is('post')) {
            $rules = [
                'title'       => 'required|min_length[3]|max_length[220]',
                'category_id' => 'required|is_natural_no_zero',
                'summary'     => 'required|min_length[5]',
                'body'        => 'required|min_length[10]',
                'image'       => 'permit_empty|uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $role   = (string)session()->get('user_role');
            $status = $article['status'];
            if (in_array($role, ['editor', 'admin'], true)) {
                $status = $this->request->getPost('status') === 'published' ? 'published' : 'draft';
            }

            $imageName = $article['image'];
            $file      = $this->request->getFile('image');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imageName = $file->getRandomName();
                $file->move(FCPATH . 'uploads', $imageName);
            }

            $title       = trim((string)$this->request->getPost('title'));
            $publishedAt = $article['published_at'];
            if ($status === 'published' && empty($publishedAt)) {
                $publishedAt = date('Y-m-d H:i:s');
            } elseif ($status === 'draft') {
                $publishedAt = null;
            }

            $articleModel->update($id, [
                'category_id'  => (int)$this->request->getPost('category_id'),
                'title'        => $title,
                'slug'         => $articleModel->generateUniqueSlug($title, $id),
                'summary'      => trim((string)$this->request->getPost('summary')),
                'body'         => trim((string)$this->request->getPost('body')),
                'image'        => $imageName,
                'status'       => $status,
                'published_at' => $publishedAt,
            ]);

            return redirect()->to('/admin/articles')->with('success', 'Article updated.');
        }

        return view('admin/articles/form', [
            'pageTitle'  => 'Edit Article',
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'article'    => $article,
        ]);
    }

    public function togglePublish(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        $newStatus = $article['status'] === 'published' ? 'draft' : 'published';
        $articleModel->update($id, [
            'status'       => $newStatus,
            'published_at' => $newStatus === 'published' ? date('Y-m-d H:i:s') : null,
        ]);

        return redirect()->to('/admin/articles')->with('success', 'Article marked as ' . $newStatus . '.');
    }

    public function delete(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (!$this->canModify($article)) {
            return $this->forbiddenResponse();
        }

        $articleModel->delete($id);
        return redirect()->to('/admin/articles')->with('success', 'Article deleted.');
    }

    private function canModify(array $article): bool
    {
        $role   = (string)session()->get('user_role');
        $userId = (int)session()->get('user_id');

        if (in_array($role, ['editor', 'admin'], true)) {
            return true;
        }

        return $role === 'reporter' && (int)$article['author_id'] === $userId;
    }

    private function forbiddenResponse()
    {
        return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
            'message' => 'Reporters can only edit or delete their own articles (IDOR protection).',
        ]));
    }
}
