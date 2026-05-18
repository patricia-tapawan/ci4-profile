<?php
namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // Paginated listing with optional search
    public function index()
    {
        $search  = $this->request->getGet('search');
        $builder = $this->model->builder();

        if ($search) {
            $builder->groupStart()
                    ->like('name',  $search)
                    ->orLike('email', $search)
                    ->groupEnd();
        }

        $data['users']  = $this->model->paginate(5, 'default');
        $data['pager']  = $this->model->pager;
        $data['search'] = $search;

        return view('users/index', $data);
    }

    // Show upload form
    public function edit(int $id)
    {
        $data['user'] = $this->model->findOrFail($id);
        return view('users/edit', $data);
    }

    // Handle file upload
    public function upload(int $id)
    {
        $user = $this->model->findOrFail($id);

        $rules = [
            'avatar' => [
                'rules'  => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/gif,image/webp]|max_size[avatar,2048]',
                'errors' => [
                    'uploaded' => 'Please choose a file.',
                    'is_image' => 'The file must be an image.',
                    'mime_in'  => 'Only JPG, PNG, GIF, or WEBP allowed.',
                    'max_size' => 'Image must be under 2 MB.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $file    = $this->request->getFile('avatar');
        $newName = $file->getRandomName();

        $file->move(ROOTPATH . 'public/uploads', $newName);

        if ($user['avatar'] && file_exists(ROOTPATH . 'public/uploads/' . $user['avatar'])) {
            unlink(ROOTPATH . 'public/uploads/' . $user['avatar']);
        }

        $this->model->update($id, ['avatar' => $newName]);

        return redirect()->to('/users')->with('success', 'Avatar updated for ' . esc($user['name']));
    }
}