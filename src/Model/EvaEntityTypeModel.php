<?php
declare(strict_types=1);
namespace SixShop\eav\Model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * Class SixShop\eav\Model\ExtensionEvaEntityTypeModel
 *
 * @property int $id
 * @property string $create_time
 * @property string $delete_time
 * @property string $entity_table 实体主表名
 * @property string $entity_type_code 实体类型编码
 * @property string $update_time
 * @method static \think\db\Query onlyTrashed()
 * @method static \think\db\Query withTrashed()
 */
class EvaEntityTypeModel extends Model
{
    protected $name = 'extension_eva_entity_type';
    protected $pk = 'id';
    use SoftDelete;
}