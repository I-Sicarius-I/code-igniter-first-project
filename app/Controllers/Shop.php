<?php namespace App\Controllers;

class Shop extends BaseController
{
    public function index(): string
    {
        return view('shop');
    }

    public function product($type = 'laptop', $productId = 'Dell'): void
    {
        echo '<h2>This is a product : '.$type.' with an id of '.$productId.'</h2>';
        //return view('product');
    }
}
