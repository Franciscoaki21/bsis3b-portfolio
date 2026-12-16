<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\ProjectModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'title'    => 'Home',
            'members'  => (new MemberModel())->all(),
            'projects' => (new ProjectModel())->featured(3),
        ]);
    }

    public function about(): string
    {
        return view('about', ['title' => 'About us', 'members' => (new MemberModel())->all()]);
    }

    public function projects(): string
    {
        return view('projects', ['title' => 'Projects', 'projects' => (new ProjectModel())->all()]);
    }

    public function school(): string
    {
        return view('school', ['title' => 'Our school', 'site' => config('Site')]);
    }

    public function developers(): string
    {
        return view('developers', ['title' => 'Developer info', 'site' => config('Site'), 'members' => (new MemberModel())->all()]);
    }

    public function contact(): string
    {
        return view('contact', ['title' => 'Contact']);
    }

    /** Validates the form. Nothing is saved to a database. */
    public function sendMessage()
    {
        $rules = [
            'name'    => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('contact'))->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to(site_url('contact'))->with('sent', 'Thank you, ' . $this->request->getPost('name') . '! Your message was received.');
    }
}
