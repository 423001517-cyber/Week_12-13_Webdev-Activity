<?php

namespace App\Controllers;

use App\Models\UserModel; // Required to prevent "Class not found" errors

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        // Load the forms and URL helpers globally for this controller
        helper(['form', 'url']);
    }

    public function index()
    {
        // 1. Get search keyword safely from the GET request
        $keyword = $this->request->getGet('search');

        $query = $this->userModel;
        
        // 2. If a search term exists, apply it to the query
        if ($keyword) {
            $query = $query->like('name', $keyword);
        }

        // 3. Paginate filtered results (5 users per page)
        $data = [
            'users' => $query->paginate(5), 
            'pager' => $this->userModel->pager
        ];

        return view('profile_view', $data);
    }

    public function upload()
    {
        // 1. Validate file is an image, check MIME type and size limit (2MB)
        $rules = [
            'avatar' => 'uploaded[avatar]' 
                . '|max_size[avatar,2048]' 
                . '|ext_in[avatar,png,jpg]' 
                . '|mime_in[avatar,image/png,image/jpeg]' 
        ];

        // Return with errors if validation fails
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('avatar');
        
        // 2. Ensure the file had no PHP upload errors and hasn't been moved yet
        if ($file->isValid() && ! $file->hasMoved()) { 
            // Generate a random secure name to prevent overwrites
            $newName = $file->getRandomName(); 
            
            // 3. Move to public/uploads/
            $file->move(FCPATH . 'uploads/', $newName); 

            // 4. Store the user's name and the new image path in database
            $name = $this->request->getPost('name');
            $this->userModel->insert([
                'name' => $name,
                'avatar' => 'uploads/' . $newName
            ]);

            return redirect()->to('/')->with('success', 'Profile created successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload file.');
    }
}