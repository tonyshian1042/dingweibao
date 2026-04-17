<?php

namespace app\admin\model\book;

use think\Model;
use traits\model\SoftDelete;

class Customer extends Model
{

    use SoftDelete;

    

    // 表名
    protected $name = 'book_customer';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = false;
    protected $deleteTime = 'deletetime';

    // 追加属性
    protected $append = [
        'sex_text',
        'type_text',
        'lately_time_text'
    ];

    // 类型转换
    protected $type = [

    ];
    

    
    public function getSexList()
    {
        return ['0' => __('Sex 0'), '1' => __('Sex 1')];
    }

    public function getTypeList()
    {
        return ['1' => __('Type 1'), '2' => __('Type 2')];
    }


    public function getSexTextAttr($value, $data)
    {
        $value = $value ?: ($data['sex'] ?? '');
        $list = $this->getSexList();
        return $list[$value] ?? '';
    }


    public function getTypeTextAttr($value, $data)
    {
        $value = $value ?: ($data['type'] ?? '');
        $list = $this->getTypeList();
        return $list[$value] ?? '';
    }


    public function getLatelyTimeTextAttr($value, $data)
    {
        $value = $value ?: ($data['lately_time'] ?? '');
        return is_numeric($value) ? date("Y-m-d H:i:s", $value) : $value;
    }

    protected function setLatelyTimeAttr($value)
    {
        return $value === '' ? null : ($value && !is_numeric($value) ? strtotime($value) : $value);
    }


}
