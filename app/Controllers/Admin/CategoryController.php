<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->select('categories.*, COUNT(a.id) AS total_articles')
            ->join('articles a', 'a.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();

        return view('admin/categories/index', [
            'pageTitle'  => 'Manage Categories',
            'categories' => $categories,
        ]);
    }

    public function store()
    {
        if (!$this->validate(['name' => 'required|min_length[2]|max_length[100]|is_unique[categories.name]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $name          = trim((string)$this->request->getPost('name'));

        $categoryModel->insert([
            'name' => $name,
            'slug' => $categoryModel->generateUniqueSlug($name),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Category created.');
    }

    public function delete(int $id)
    {
        $articleModel = new ArticleModel();
        if ($articleModel->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/categories')->with('error', 'Cannot delete a category with existing articles.');
        }

        $categoryModel = new CategoryModel();
        $categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Category deleted.');
    }
}
