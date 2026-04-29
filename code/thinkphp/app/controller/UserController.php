<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Bid;
use app\model\Notification;
use app\model\User;
use app\model\Watchlist;
use think\facade\View;

class UserController extends BaseController
{
    protected function initialize()
    {
        parent::initialize();
        $user = User::getLoginUser();
        if (!$user) {
            redirect('/auth/login')->send();
            exit;
        }
    }

    public function profile()
    {
        $user = User::getLoginUser();
        View::assign(['user' => $user]);
        return view();
    }

    public function updateProfile()
    {
        $user = User::getLoginUser();
        $data = $this->request->param();

        $updates = [];
        if (isset($data['phone'])) $updates['phone'] = $data['phone'];
        if (isset($data['email'])) {
            $exists = User::where('email', $data['email'])->where('id', '<>', $user->id)->find();
            if ($exists) {
                return json(['code' => 1, 'msg' => '邮箱已被使用']);
            }
            $updates['email'] = $data['email'];
        }
        if (isset($data['avatar'])) $updates['avatar'] = $data['avatar'];

        if (!empty($data['old_password']) && !empty($data['new_password'])) {
            if (!password_verify($data['old_password'], $user->password)) {
                return json(['code' => 1, 'msg' => '原密码错误']);
            }
            $updates['password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
        }

        if (!empty($updates)) {
            User::where('id', $user->id)->update($updates);
        }

        return json(['code' => 0, 'msg' => '更新成功']);
    }

    public function myBids()
    {
        $user = User::getLoginUser();
        $bids = Bid::with(['item' => function($query) {
            $query->field('id, title, current_price, end_time, status, images');
        }])->where('user_id', $user->id)
            ->order('create_time', 'desc')
            ->paginate(10);

        View::assign(['bids' => $bids, 'user' => $user]);
        return view();
    }

    public function watchlist()
    {
        $user = User::getLoginUser();
        $items = $user->belongsToMany(Item::class, 'watchlist', 'item_id', 'user_id')
            ->where('status', 'active')
            ->order('watchlist.create_time', 'desc')
            ->paginate(10);

        View::assign(['items' => $items, 'user' => $user]);
        return view();
    }

    public function toggleWatchlist()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return json(['code' => 1, 'msg' => '请先登录']);
        }

        $itemId = (int) $this->request->param('item_id');

        $existing = Watchlist::where('user_id', $user->id)->where('item_id', $itemId)->find();
        if ($existing) {
            $existing->delete();
            return json(['code' => 0, 'msg' => '已取消关注', 'data' => ['watchlisted' => false]]);
        }

        $watch = new Watchlist();
        $watch->user_id = $user->id;
        $watch->item_id = $itemId;
        $watch->save();

        return json(['code' => 0, 'msg' => '已添加关注', 'data' => ['watchlisted' => true]]);
    }

    public function notifications()
    {
        $user = User::getLoginUser();
        $notifications = Notification::where('user_id', $user->id)
            ->order('create_time', 'desc')
            ->paginate(10);

        // Mark as read
        Notification::where('user_id', $user->id)->where('is_read', 0)->update(['is_read' => 1]);

        View::assign(['notifications' => $notifications, 'user' => $user]);
        return view();
    }

    public function unreadCount()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return json(['code' => 1, 'count' => 0]);
        }
        $count = Notification::where('user_id', $user->id)->where('is_read', 0)->count();
        return json(['code' => 0, 'count' => $count]);
    }

    public function orders()
    {
        $user = User::getLoginUser();
        $status = $this->request->param('status', '');

        $query = \app\model\Order::with(['item'])
            ->where('buyer_id', $user->id);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->order('create_time', 'desc')->paginate(10);

        View::assign(['orders' => $orders, 'user' => $user, 'status' => $status]);
        return view();
    }
}
