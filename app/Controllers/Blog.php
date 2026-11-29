<?php

namespace App\Controllers;

use App\Models\BlogModel;
use App\Models\CustomModel;


class Blog extends BaseController
{
    public function index(): string
    {  
        $db = db_connect();
        $model = new CustomModel($db);
        echo '<pre>';
         print_r($model->getPosts());
        echo '<pre>';

        $data = [
            'meta_title' => 'Codeigniter 4 Blog',
            'simple_title' => 'This is a Blog Page'
        ]; 

        $posts = ['Title 1', 'Title 2', 'Title 3'];
        $data['posts'] = $posts;


        return view('blog', $data);
    }

    public function post($id){
        
        $model = new BlogModel();
        $post = $model->find($id);
    
        if($post){
            $data = [
                'meta_title' => $post['post_title'],
                'simple_title' => $post['post_content'],
                'post' => $post
            ]; 
        } else {
            $data = [
                'meta_title' => 'Post Not Found',
                'simple_title' => 'Post Not Found',
                'post' => null
            ];
        }

        
        return view('single_post', $data);
    }

    public function new(): string
    {
        $data = [
            'meta_title' => 'New Post',
            'simple_title' => 'Create new Post'
        ]; 
        if($this->request->is('POST')){
            $model = new BlogModel();
            $model->save($_POST);

            
        }
        return view('new_post', $data);
    }

    public function delete($id){
        $model = new BlogModel();
        $post = $model->find($id);

        if($post){
            $model->delete($id);
            return redirect()->to('/blog');
        }
    }

    public function edit($id): string
    {
        $model = new BlogModel();
        $post = $model->find($id);

        $data = [
            'meta_title' => $post['post_title'],
            'simple_title' => $post['post_content'],
        ]; 

        if($this->request->is('POST')){
            $model = new BlogModel();
            $_POST['post_id'] = $id;
            $model->save($_POST);
            $post = $model->find($id);
            
        }
        $data['post'] = $post;
        return view('edit_post', $data);
    }
}
