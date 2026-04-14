<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Exception;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public $model;
    public function __construct()
    {
        $this->model = new Role();
    }
    public function roleList(Request $request)
    {
        $data = $this->model->list($request);
        return $this->renderSuccess($data);
    }

    public function createRole(Request $request)
    {
        try {
            $params = $request->post();
            $data = $this->model->create($params);
            return $this->renderSuccess(['code' => 200, 'msg' => 'success']);
        } catch (Exception $err) {
            return $this->renderError($err->getMessage());
        }
    }
    public function destroy(Request $request)
    {
        try {
            $params = $request->post('id');
            $data = $this->model->where('id', '=', $params)->delete($params);
            return $this->renderSuccess(['code' => 200, 'msg' => 'success']);
        } catch (Exception $err) {
            return $this->renderError($err->getMessage());
        }
    }

    public function permissionList(Request $request)
    {
        $params = $request->post('id');

        $role = $this->model->select()->where('id', '=', $params)->first();
        dd($role);
        return $this->renderSuccess($role);
    }
}
