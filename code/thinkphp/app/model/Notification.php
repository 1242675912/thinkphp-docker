<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Notification extends Model
{
    protected $name = 'notifications';
    protected $autoWriteTimestamp = true;
    protected $updateTime = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
