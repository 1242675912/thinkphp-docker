<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Order extends Model
{
    protected $name = 'orders';
    protected $autoWriteTimestamp = true;

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function statusText(): string
    {
        $map = [
            'pending_payment' => '待付款',
            'paid' => '已付款',
            'shipped' => '已发货',
            'delivered' => '已送达',
            'completed' => '已完成',
            'cancelled' => '已取消',
        ];
        return $map[$this->status] ?? '未知';
    }

    public static function generateOrderNo(): string
    {
        return 'AU' . date('YmdHis') . str_pad((string) mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
