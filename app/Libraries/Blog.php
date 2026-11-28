<?php namespace App\Libraries;

class Blog{
    
    public function postItem($params): string
    {
        return view('components/post_item', $params);
    }
}


?>