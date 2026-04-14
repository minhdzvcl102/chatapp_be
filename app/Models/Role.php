<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

#[Table(key: 'id')]
#[Fillable(['role_name',  'role_code', 'permissions'])]
class Role extends Model
{

    public $table = 'tab_role';

    public function list($request)
    {
        $params = $request->post();
        $where = [];
        if (isset($params['code']) && $params['code'] !== '') {
            $where[] = ['role_code', 'like', '%' . $params['code'] . '%'];
        }
        $list = $this->where($where)
            ->select()
            ->get()
            ->toArray();

        return $list;
    }
    public function create($params)
    {
        $data = [
            'role_code' => $params['role_code'],
            'role_name' => $params['role_name']
        ];
        $list = $this->insert($data);
        return $list;
    }

    
    
}
