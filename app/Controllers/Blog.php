<?php

namespace App\Controllers;


class Blog extends BaseController
{
    public function index(): void
    {  
        $data = [
            'meta_title' => 'Codeigniter 4 Blog',
            'simple_title' => 'This is a Blog Page'
        ]; 

        $posts = ['Title 1', 'Title 2', 'Title 3'];
        $data['posts'] = $posts;


        echo view('templates/header', $data);
        echo view('blog', $data);
        echo view('templates/footer');
    }

    public function post(){
        $data = [
            'meta_title' => 'Codeigniter 4 Single Post',
            'simple_title' => 'This is a Single Post Page'
        ]; 
        echo view('templates/header', $data);
        echo view('single_post', $data);
        echo view('templates/footer');
    }
}
