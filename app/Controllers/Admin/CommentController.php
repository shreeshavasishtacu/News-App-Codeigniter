<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommentModel;

class CommentController extends BaseController
{
    public function index(): string
    {
        $status       = (string)($this->request->getGet('status') ?? 'all');
        $commentModel = new CommentModel();
        $comments     = $commentModel->moderationList($status)->paginate(10, 'admin_comments');

        return view('admin/comments/index', [
            'pageTitle' => 'Moderate Comments',
            'comments'  => $comments,
            'pager'     => $commentModel->pager,
            'status'    => $status,
        ]);
    }

    public function moderate(int $id, string $decision)
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return redirect()->to('/admin/comments')->with('error', 'Invalid moderation action.');
        }

        $commentModel = new CommentModel();
        $commentModel->update($id, ['status' => $decision]);

        return redirect()->to('/admin/comments')->with('success', 'Comment marked as ' . $decision . '.');
    }

    public function delete(int $id)
    {
        $commentModel = new CommentModel();
        $commentModel->delete($id);

        return redirect()->to('/admin/comments')->with('success', 'Comment deleted.');
    }
}
