<?php

namespace app\admin\model;

use think\Model;
use traits\model\SoftDelete;

class Store extends Model
{

    use SoftDelete;

    

    // 表名
    protected $name = 'store';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = 'updatetime';
    protected $deleteTime = 'deletetime';

    // 追加属性
    protected $append = [
        'rulelist_text',
        'status_text'
    ];

    // 类型转换
    protected $type = [

    ];
    

    protected static function init()
    {
        self::afterInsert(function ($row) {
            if (!$row['weigh']) {
                $pk = $row->getPk();
                $row->getQuery()->where($pk, $row[$pk])->update(['weigh' => $row[$pk]]);
            }
        });
    }

    
    public function getRulelistList()
    {
        return ['1' => __('Rulelist 1'), '2' => __('Rulelist 2'), '3' => __('Rulelist 3'), '4' => __('Rulelist 4'), '5' => __('Rulelist 5'), '6' => __('Rulelist 6'), '7' => __('Rulelist 7'), '8' => __('Rulelist 8')];
    }

    public function getStatusList()
    {
        return ['0' => __('Status 0'), '1' => __('Status 1')];
    }


    public function getRulelistTextAttr($value, $data)
    {
        $value = $value ?: ($data['rulelist'] ?? '');
        $valueArr = explode(',', $value);
        $list = $this->getRulelistList();
        return implode(',', array_intersect_key($list, array_flip($valueArr)));
    }


    public function getStatusTextAttr($value, $data)
    {
        $value = $value ?: ($data['status'] ?? '');
        $list = $this->getStatusList();
        return $list[$value] ?? '';
    }

    protected function setRulelistAttr($value)
    {
        return is_array($value) ? implode(',', $value) : $value;
    }


}
