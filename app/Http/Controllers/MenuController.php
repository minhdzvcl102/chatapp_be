<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    //

    public function index()
    {
        $list = DB::table('tab_menu')->get()->map(function ($item) {
            return (array) $item;
        })->toArray();
        $data = $this->buildTree($list);
        return $this->renderSuccess($data);
    }
    function buildTree($list, $pid = 0)
    {
        $tree = [];

        foreach ($list as $menu) {

            if ($menu['pid'] == $pid) {
                $children = $this->buildTree($list, $menu['menu_id']);
                $menu['children'] = $children;
                $menu['meta'] = [
                    'isHideTab'=> $menu['is_hide'] == 1,
                    'title'=> $menu['title'],
                ];
                $tree[] = $menu;
            }
        }

        return $tree;
    }
}
