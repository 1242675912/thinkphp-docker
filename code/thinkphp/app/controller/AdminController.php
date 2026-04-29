<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Category;
use app\model\Item;
use app\model\Order;
use app\model\User;
use think\facade\View;

class AdminController extends BaseController
{
    protected function initialize()
    {
        parent::initialize();
        $user = User::getLoginUser();
        if (!$user || !$user->isAdmin()) {
            redirect('/auth/login')->send();
            exit;
        }
    }

    public function dashboard()
    {
        $user = User::getLoginUser();
        $stats = [
            'users' => User::count(),
            'items' => Item::count(),
            'activeItems' => Item::where('status', 'active')->count(),
            'orders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending_payment')->count(),
            'totalRevenue' => Order::where('status', 'paid')->sum('amount'),
        ];

        $recentItems = Item::with('seller')->order('create_time', 'desc')->limit(5)->select();
        $recentOrders = Order::with(['item', 'buyer'])->order('create_time', 'desc')->limit(5)->select();

        View::assign([
            'user' => $user,
            'stats' => $stats,
            'recentItems' => $recentItems,
            'recentOrders' => $recentOrders,
        ]);
        return view();
    }

    public function users()
    {
        $keyword = $this->request->param('keyword', '');
        $query = User::order('id', 'desc');

        if ($keyword) {
            $query->where('username|email', 'like', "%{$keyword}%");
        }

        $users = $query->paginate(15);
        View::assign(['users' => $users, 'keyword' => $keyword]);
        return view();
    }

    public function toggleUserStatus()
    {
        $id = (int) $this->request->param('id');
        $user = User::find($id);
        if (!$user) {
            return json(['code' => 1, 'msg' => '用户不存在']);
        }

        $user->status = $user->status ? 0 : 1;
        $user->save();

        return json(['code' => 0, 'msg' => '操作成功']);
    }

    public function items()
    {
        $status = $this->request->param('status', '');
        $keyword = $this->request->param('keyword', '');

        $query = Item::with(['seller', 'category']);
        if ($status) {
            $query->where('status', $status);
        }
        if ($keyword) {
            $query->where('title', 'like', "%{$keyword}%");
        }

        $items = $query->order('create_time', 'desc')->paginate(15);
        View::assign(['items' => $items, 'status' => $status, 'keyword' => $keyword]);
        return view();
    }

    public function updateItemStatus()
    {
        $id = (int) $this->request->param('id');
        $status = $this->request->param('status');

        $item = Item::find($id);
        if (!$item) {
            return json(['code' => 1, 'msg' => '拍品不存在']);
        }

        $item->status = $status;
        $item->save();

        return json(['code' => 0, 'msg' => '更新成功']);
    }

    public function orders()
    {
        $status = $this->request->param('status', '');
        $query = Order::with(['item', 'buyer', 'seller']);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->order('create_time', 'desc')->paginate(15);
        View::assign(['orders' => $orders, 'status' => $status]);
        return view();
    }

    public function updateOrderStatus()
    {
        $id = (int) $this->request->param('id');
        $status = $this->request->param('status');

        $order = Order::find($id);
        if (!$order) {
            return json(['code' => 1, 'msg' => '订单不存在']);
        }

        $order->status = $status;
        if ($status === 'shipped') {
            $order->delivery_time = date('Y-m-d H:i:s');
        }
        $order->save();

        return json(['code' => 0, 'msg' => '更新成功']);
    }

    public function categories()
    {
        $categories = Category::order('sort_order', 'asc')->select();
        View::assign(['categories' => $categories]);
        return view();
    }

    public function saveCategory()
    {
        $data = $this->request->param();

        $validate = new \think\Validate();
        $validate->rule(['name' => 'require']);

        if (!$validate->check($data)) {
            return json(['code' => 1, 'msg' => '请输入分类名称']);
        }

        if (!empty($data['id'])) {
            $cat = Category::find($data['id']);
            if ($cat) {
                $cat->save($data);
            }
        } else {
            Category::create($data);
        }

        return json(['code' => 0, 'msg' => '保存成功']);
    }

    public function deleteCategory()
    {
        $id = (int) $this->request->param('id');
        Category::destroy($id);
        return json(['code' => 0, 'msg' => '删除成功']);
    }
}
