<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();

        return view('admin/users/index', [
            'pageTitle' => 'Manage Users & Roles',
            'users'     => $userModel->orderBy('id', 'ASC')->findAll(),
            'roles'     => UserModel::ROLES,
        ]);
    }

    public function updateRole(int $id)
    {
        $role = (string)$this->request->getPost('role');
        if (!in_array($role, UserModel::ROLES, true)) {
            return redirect()->to('/admin/users')->with('error', 'Invalid role selected.');
        }

        if ($id === (int)session()->get('user_id') && $role !== 'admin') {
            return redirect()->to('/admin/users')->with('error', 'You cannot demote your own active admin account.');
        }

        $userModel = new UserModel();
        $userModel->update($id, ['role' => $role]);

        return redirect()->to('/admin/users')->with('success', 'User role updated.');
    }
}
