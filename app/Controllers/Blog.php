<?php

namespace App\Controllers;


class Blog extends BaseController
{
    public function index(): string
    {  
        $data = [
            'meta_title' => 'Codeigniter 4 Blog',
            'simple_title' => 'This is a Blog Page'
        ]; 

        $posts = ['Title 1', 'Title 2', 'Title 3'];
        $data['posts'] = $posts;


        return view('blog', $data);
    }

    public function post(){
        $data = [
            'meta_title' => 'Codeigniter 4 Single Post',
            'simple_title' => 'This is a Single Post Page'
        ]; 
        
        return view('single_post', $data);
    }
}
