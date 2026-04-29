<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Address extends Model
{
    protected $name = 'addresses';
    protected $autoWriteTimestamp = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
