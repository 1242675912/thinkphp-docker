<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Address;
use app\model\Item;
use app\model\Notification;
use app\model\Order;
use app\model\User;
use think\facade\View;

class OrderController extends BaseController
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

    public function index()
    {
        $user = User::getLoginUser();
        $status = $this->request->param('status', '');

        $query = Order::with(['item', 'buyer', 'seller'])
            ->where('buyer_id', $user->id);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->order('create_time', 'desc')->paginate(10);

        View::assign(['orders' => $orders, 'user' => $user, 'status' => $status]);
        return view();
    }

    public function create()
    {
        $user = User::getLoginUser();
        $itemId = (int) $this->request->param('item_id');

        $item = Item::with('seller')->find($itemId);
        if (!$item) {
            return json(['code' => 1, 'msg' => '拍品不存在']);
        }

        if ($item->status !== 'active') {
            return json(['code' => 1, 'msg' => '该拍品已结束']);
        }

        if (strtotime($item->end_time) > time()) {
            return json(['code' => 1, 'msg' => '竞拍还未结束']);
        }

        // Find the winner (highest bidder)
        $highestBid = $item->bids()->where('status', 'active')->order('amount', 'desc')->find();
        if (!$highestBid || $highestBid->user_id != $user->id) {
            return json(['code' => 1, 'msg' => '您不是最高出价者']);
        }

        // Check if order already exists
        $existingOrder = Order::where('item_id', $itemId)->find();
        if ($existingOrder) {
            return json(['code' => 1, 'msg' => '订单已存在']);
        }

        // Get default address
        $address = Address::where('user_id', $user->id)->where('is_default', 1)->find();
        if (!$address) {
            $address = Address::where('user_id', $user->id)->order('id', 'asc')->find();
        }

        $order = new Order();
        $order->order_no = Order::generateOrderNo();
        $order->item_id = $itemId;
        $order->buyer_id = $user->id;
        $order->seller_id = $item->seller_id;
        $order->amount = $highestBid->amount;
        $order->status = 'pending_payment';
        $order->address_id = $address ? $address->id : 0;
        $order->save();

        $item->status = 'sold';
        $item->winner_id = $user->id;
        $item->save();

        // Notify seller
        $notification = new Notification();
        $notification->user_id = $item->seller_id;
        $notification->title = '商品已售出';
        $notification->content = "您的拍品「{$item->title}」已以 ¥{$highestBid->amount} 的价格售出";
        $notification->type = 'order';
        $notification->save();

        return json(['code' => 0, 'msg' => '订单创建成功', 'data' => ['order_id' => $order->id]]);
    }

    public function pay()
    {
        $user = User::getLoginUser();
        $orderId = (int) $this->request->param('order_id');

        $order = Order::with('item')->find($orderId);
        if (!$order || $order->buyer_id != $user->id) {
            return json(['code' => 1, 'msg' => '订单不存在']);
        }

        if ($order->status !== 'pending_payment') {
            return json(['code' => 1, 'msg' => '订单状态不正确']);
        }

        if ($user->balance < $order->amount) {
            return json(['code' => 1, 'msg' => '余额不足']);
        }

        $user->balance -= $order->amount;
        $user->save();

        // Add balance to seller
        $seller = User::find($order->seller_id);
        if ($seller) {
            $seller->balance += $order->amount;
            $seller->save();
        }

        $order->status = 'paid';
        $order->payment_time = date('Y-m-d H:i:s');
        $order->save();

        return json(['code' => 0, 'msg' => '支付成功']);
    }

    public function confirm()
    {
        $user = User::getLoginUser();
        $orderId = (int) $this->request->param('order_id');

        $order = Order::find($orderId);
        if (!$order || $order->buyer_id != $user->id) {
            return json(['code' => 1, 'msg' => '订单不存在']);
        }

        if ($order->status !== 'delivered') {
            return json(['code' => 1, 'msg' => '订单状态不正确']);
        }

        $order->status = 'completed';
        $order->save();

        return json(['code' => 0, 'msg' => '已确认收货']);
    }

    public function detail($id)
    {
        $user = User::getLoginUser();
        $order = Order::with(['item', 'buyer', 'seller', 'address'])->find($id);
        if (!$order || ($order->buyer_id != $user->id && $order->seller_id != $user->id)) {
            return redirect('/user/orders');
        }

        View::assign(['order' => $order, 'user' => $user]);
        return view();
    }
}
