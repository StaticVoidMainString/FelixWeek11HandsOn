<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('form');
    }

    public function submit()
    {
        $data['user_input'] = $this->request->getPost('username');
        return view('result', $data);
    }
}