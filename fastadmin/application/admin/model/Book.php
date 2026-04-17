<?php

namespace app\admin\model;

use think\Model;
use traits\model\SoftDelete;

class Book extends Model
{

    use SoftDelete;

    

    // 表名
    protected $name = 'book';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = 'updatetime';
    protected $deleteTime = 'deletetime';

    // 追加属性
    protected $append = [
        'type_text',
        'sex_text',
        'book_time_text',
        'is_message_text',
        'is_lock_text'
    ];

    // 类型转换
    protected $type = [

    ];
    

    
    public function getTypeList()
    {
        return ['1' => __('Type 1'), '2' => __('Type 2')];
    }

    public function getSexList()
    {
        return ['0' => __('Sex 0'), '1' => __('Sex 1')];
    }

    public function getIsMessageList()
    {
        return ['0' => __('Is_message 0'), '1' => __('Is_message 1')];
    }

    public function getIsLockList()
    {
        return ['0' => __('Is_lock 0'), '1' => __('Is_lock 1')];
    }


    public function getTypeTextAttr($value, $data)
    {
        $value = $value ?: ($data['type'] ?? '');
        $list = $this->getTypeList();
        return $list[$value] ?? '';
    }


    public function getSexTextAttr($value, $data)
    {
        $value = $value ?: ($data['sex'] ?? '');
        $list = $this->getSexList();
        return $list[$value] ?? '';
    }


    public function getBookTimeTextAttr($value, $data)
    {
        $value = $value ?: ($data['book_time'] ?? '');
        return is_numeric($value) ? date("Y-m-d H:i:s", $value) : $value;
    }


    public function getIsMessageTextAttr($value, $data)
    {
        $value = $value ?: ($data['is_message'] ?? '');
        $list = $this->getIsMessageList();
        return $list[$value] ?? '';
    }


    public function getIsLockTextAttr($value, $data)
    {
        $value = $value ?: ($data['is_lock'] ?? '');
        $list = $this->getIsLockList();
        return $list[$value] ?? '';
    }

    protected function setBookTimeAttr($value)
    {
        return $value === '' ? null : ($value && !is_numeric($value) ? strtotime($value) : $value);
    }


}
