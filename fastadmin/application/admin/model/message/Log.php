<?php

namespace app\admin\model\message;

use think\Model;


class Log extends Model
{

    

    

    // 表名
    protected $name = 'message_log';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = false;
    protected $deleteTime = false;

    // 追加属性
    protected $append = [
        'type_text',
        'message_type_text'
    ];

    // 类型转换
    protected $type = [

    ];
    

    
    public function getTypeList()
    {
        return ['0' => __('Type 0'), '1' => __('Type 1')];
    }

    public function getMessageTypeList()
    {
        return ['1' => __('Message_type 1'), '2' => __('Message_type 2')];
    }


    public function getTypeTextAttr($value, $data)
    {
        $value = $value ?: ($data['type'] ?? '');
        $list = $this->getTypeList();
        return $list[$value] ?? '';
    }


    public function getMessageTypeTextAttr($value, $data)
    {
        $value = $value ?: ($data['message_type'] ?? '');
        $list = $this->getMessageTypeList();
        return $list[$value] ?? '';
    }




}
