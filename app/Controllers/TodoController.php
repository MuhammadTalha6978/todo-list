<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TodoModel;

class TodoController extends BaseController
{
    public function index()
    {
        $model = new TodoModel();
        $userId = session()->get('user_id');

        // Filter tasks by user_id. If no user is logged in, show tasks where user_id is NULL.
        $query = $model->orderBy('created_at', 'DESC');
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('user_id', null);
        }

        $data['todos'] = $query->findAll();
        return view('todo_list', $data);
    }

    public function create()
    {
        $model = new TodoModel();
        $title = $this->request->getPost('title');
        $userId = session()->get('user_id');

        if ($title) {
            $model->insert([
                'title'   => $title,
                'user_id' => $userId // Will be null if guest
            ]);
        }

        return redirect()->to('/todo-home');
    }

    public function toggle($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'You must be logged in to edit tasks.');
        }

        $model = new TodoModel();
        // Ensure the task belongs to the current user
        $todo = $model->where('id', $id)->where('user_id', $userId)->first();
        
        if ($todo) {
            $model->update($id, ['is_completed' => !$todo['is_completed']]);
        }
        return redirect()->to('/todo-home');
    }

    public function update($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'You must be logged in to edit tasks.');
        }

        $model = new TodoModel();
        // Ensure the task belongs to the current user
        $todo = $model->where('id', $id)->where('user_id', $userId)->first();

        $title = $this->request->getPost('title');
        if ($todo && $title) {
            $model->update($id, ['title' => $title]);
        }
        return redirect()->to('/todo-home');
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'You must be logged in to delete tasks.');
        }

        $model = new TodoModel();
        // Ensure the task belongs to the current user
        $todo = $model->where('id', $id)->where('user_id', $userId)->first();

        if ($todo) {
            $model->delete($id);
        }
        return redirect()->to('/todo-home');
    }
}
