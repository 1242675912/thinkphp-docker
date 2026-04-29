<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

class Category extends Model
{
    protected $name = 'categories';
    protected $autoWriteTimestamp = true;

    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }

    public function activeItems()
    {
        return $this->hasMany(Item::class, 'category_id')->where('status', 'active');
    }
}
