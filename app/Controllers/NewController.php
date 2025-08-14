<?php

namespace App\Controllers;
use App\Models\UsersModel;
use App\Models\ProdiModel;

class NewController extends BaseController
{
    public function index()
    {
        return view ('index');
    }
}