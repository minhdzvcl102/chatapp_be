<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function list(Request $request)
    {
     
    }
    public function info()
    {
        return $this->renderSuccess([
            "userId" => "3",
            "userName" => "User",
            "roles" => [
                "R_SUPER"
            ],
            "buttons" => [
                "B_CODE3"
            ],
            "email" => "art.design@gmail.com"
        ]);
    }
}
