<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Watchlist extends Model
{
    protected $name = 'watchlist';
    protected $autoWriteTimestamp = true;
    protected $updateTime = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
