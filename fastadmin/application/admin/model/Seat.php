<?php

namespace app\admin\model;

use think\Model;
use traits\model\SoftDelete;

class Seat extends Model
{

    use SoftDelete;

    

    // 表名
    protected $name = 'seat';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = false;
    protected $deleteTime = 'deletetime';

    // 追加属性
    protected $append = [
        'is_lock_text'
    ];

    // 类型转换
    protected $type = [

    ];
    

    
    public function getIsLockList()
    {
        return ['0' => __('Is_lock 0'), '1' => __('Is_lock 1')];
    }


    public function getIsLockTextAttr($value, $data)
    {
        $value = $value ?: ($data['is_lock'] ?? '');
        $list = $this->getIsLockList();
        return $list[$value] ?? '';
    }




}
