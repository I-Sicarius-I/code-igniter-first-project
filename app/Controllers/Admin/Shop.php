<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
class Shop extends BaseController
{
    public function index(): void
    {
        echo '<h2>This is an Admin Shop Area</h2>';
    }

    public function product($type, $productId): void
    {
        echo '<h2>This is an admin product : '.$type.' with an id of '.$productId.'</h2>';
        //return view('product');
    }
}
