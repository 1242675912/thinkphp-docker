<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Category;
use app\model\Item;
use app\model\User;
use think\facade\View;

class IndexController extends BaseController
{
    public function index()
    {
        $categories = Category::order('sort_order', 'asc')->select();
        $activeItems = Item::where('status', 'active')
            ->where('end_time', '>', date('Y-m-d H:i:s'))
            ->order('end_time', 'asc')
            ->limit(8)
            ->select();

        $hotItems = Item::where('status', 'active')
            ->order('view_count', 'desc')
            ->limit(8)
            ->select();

        $user = User::getLoginUser();

        View::assign([
            'categories' => $categories,
            'activeItems' => $activeItems,
            'hotItems' => $hotItems,
            'user' => $user,
        ]);

        return view();
    }
}
