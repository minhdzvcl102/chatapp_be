<?php

namespace App\Http\Controllers;

use App\Models\User;
use Symfony\Component\HttpFoundation\Request;

abstract class Controller
{
    //
    public function renderSuccess(array $data)
    {
        $result = ['code' => 200, 'msg' => 'success', 'data' => $data];
        return $result;
    }

    public function renderError(string $msg)
    {
        $result = ['code' => 400, 'msg' => $msg, 'data' => $msg];
        return $result;
    }
}
