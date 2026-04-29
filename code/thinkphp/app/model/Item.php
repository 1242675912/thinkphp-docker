<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Item extends Model
{
    protected $name = 'items';
    protected $autoWriteTimestamp = true;
    protected $json = ['images'];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'item_id');
    }

    public function activeBids()
    {
        return $this->hasMany(Bid::class, 'item_id')->where('status', 'active');
    }

    public function order()
    {
        return $this->hasOne(Order::class, 'item_id');
    }

    public function watchlistUsers()
    {
        return $this->belongsToMany(User::class, 'watchlist', 'user_id', 'item_id');
    }

    public function isInWatchlist($userId): bool
    {
        return Watchlist::where('user_id', $userId)->where('item_id', $this->id)->count() > 0;
    }

    public function timeRemaining(): string
    {
        $now = time();
        $end = strtotime($this->end_time);
        $diff = $end - $now;

        if ($diff <= 0) return '已结束';

        $days = floor($diff / 86400);
        $hours = floor(($diff % 86400) / 3600);
        $minutes = floor(($diff % 3600) / 60);

        if ($days > 0) return "{$days}天{$hours}小时";
        if ($hours > 0) return "{$hours}小时{$minutes}分钟";
        return "{$minutes}分钟";
    }

    public function statusText(): string
    {
        $map = [
            'pending' => '待审核',
            'active' => '竞拍中',
            'sold' => '已成交',
            'ended' => '已结束',
            'cancelled' => '已取消',
        ];
        return $map[$this->status] ?? '未知';
    }

    public function imageList(): array
    {
        $images = $this->images;
        return is_array($images) ? $images : [];
    }

    public function firstImage(): string
    {
        $images = $this->imageList();
        return !empty($images) ? $images[0] : '/static/img/no-image.png';
    }
}
