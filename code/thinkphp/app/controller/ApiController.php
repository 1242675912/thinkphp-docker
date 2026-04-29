<?php
namespace app\controller;

use app\BaseController;

class ApiController extends BaseController
{
    public function index()
    {
        return json(["method" => request()->method(), "path" => request()->pathinfo(), "uri" => request()->url()]);
    }
}
