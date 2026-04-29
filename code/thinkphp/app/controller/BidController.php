<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Bid;
use app\model\Item;
use app\model\Notification;
use app\model\User;
use think\facade\Db;

class BidController extends BaseController
{
    public function place()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return json(['code' => 1, 'msg' => '请先登录']);
        }

        $itemId = (int) $this->request->param('item_id');
        $amount = (float) $this->request->param('amount');

        $item = Item::find($itemId);
        if (!$item || $item->status !== 'active') {
            return json(['code' => 1, 'msg' => '该拍品不在竞拍中']);
        }

        if (strtotime($item->end_time) <= time()) {
            $item->status = 'ended';
            $item->save();
            return json(['code' => 1, 'msg' => '竞拍已结束']);
        }

        if ($item->seller_id == $user->id) {
            return json(['code' => 1, 'msg' => '不能对自己发布的拍品出价']);
        }

        $minBid = $item->current_price + $item->increment_amount;
        if ($amount < $minBid) {
            return json(['code' => 1, 'msg' => "最低出价为 ¥{$minBid}"]);
        }

        if ($item->reserve_price > 0 && $amount < $item->reserve_price) {
            return json(['code' => 1, 'msg' => "未达到保留价，当前保留价为 ¥{$item->reserve_price}"]);
        }

        Db::startTrans();
        try {
            // Mark previous active bids as outbid
            Bid::where('item_id', $itemId)
                ->where('user_id', '<>', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'outbid']);

            $bid = new Bid();
            $bid->item_id = $itemId;
            $bid->user_id = $user->id;
            $bid->amount = $amount;
            $bid->status = 'active';
            $bid->save();

            $item->current_price = $amount;
            $item->bid_count++;
            $item->save();

            Db::commit();

            // Notify seller
            $notification = new Notification();
            $notification->user_id = $item->seller_id;
            $notification->title = '新出价';
            $notification->content = "您的拍品「{$item->title}」收到新出价 ¥{$amount}";
            $notification->type = 'bid';
            $notification->save();

            return json(['code' => 0, 'msg' => '出价成功']);
        } catch (\Exception $e) {
            Db::rollback();
            return json(['code' => 1, 'msg' => '出价失败，请重试']);
        }
    }

    public function history($itemId)
    {
        $bids = Bid::with('user')
            ->where('item_id', $itemId)
            ->order('amount', 'desc')
            ->limit(50)
            ->select();

        return json(['code' => 0, 'data' => $bids]);
    }
}
