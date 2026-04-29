<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;
use think\facade\Session;

class User extends Model
{
    protected $name = 'users';
    protected $autoWriteTimestamp = true;

    protected $hidden = ['password'];

    public function items()
    {
        return $this->hasMany(Item::class, 'seller_id');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'user_id');
    }

    public function watchlist()
    {
        return $this->belongsToMany(Item::class, 'watchlist', 'item_id', 'user_id');
    }

    public static function login(string $username, string $password): ?User
    {
        $user = self::where('username', $username)->where('status', 1)->find();
        if ($user && password_verify($password, $user->password)) {
            Session::set('user_id', $user->id);
            return $user;
        }
        return null;
    }

    public static function getLoginUser(): ?User
    {
        $userId = Session::get('user_id');
        if (!$userId) return null;
        return self::find($userId);
    }

    public static function isLoggedIn(): bool
    {
        return Session::has('user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function unreadNotificationCount(): int
    {
        return Notification::where('user_id', $this->id)->where('is_read', 0)->count();
    }
}
