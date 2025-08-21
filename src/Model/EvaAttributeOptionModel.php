<?php
declare(strict_types=1);

namespace SixShop\eav\Model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * Class SixShop\eav\Model\ExtensionEvaAttributeOptionModel
 *
 * @property int $attribute_id 属性ID
 * @property int $id
 * @property int $sort 排序
 * @property string $create_time
 * @property string $delete_time
 * @property string $label 显示文本
 * @property string $update_time
 * @property string $value 选项值
 * @method static \think\db\Query onlyTrashed()
 * @method static \think\db\Query withTrashed()
 */
class EvaAttributeOptionModel extends Model
{
    protected $name = 'extension_eva_attribute_option';
    protected $pk = 'id';
    use SoftDelete;
}