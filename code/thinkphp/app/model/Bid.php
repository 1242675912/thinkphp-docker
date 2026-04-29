<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Bid extends Model
{
    protected $name = 'bids';
    protected $autoWriteTimestamp = true;

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bidder()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
