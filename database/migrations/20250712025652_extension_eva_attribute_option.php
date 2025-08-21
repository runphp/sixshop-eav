<?php

use think\migration\Migrator;
use think\migration\db\Column;

class ExtensionEvaAttributeOption extends Migrator
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-abstractmigration-class
     *
     * The following commands can be used in this method and Phinx will
     * automatically reverse them when rolling back:
     *
     *    createTable
     *    renameTable
     *    addColumn
     *    renameColumn
     *    addIndex
     *    addForeignKey
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change()
    {
        $table = $this->table('extension_eva_attribute_option', ['engine' => 'InnoDB', 'comment' => '属性选项表']);
        $table->addColumn(Column::integer('attribute_id')->setComment('属性ID'))
            ->addColumn(Column::string('label')->setComment('显示文本'))
            ->addColumn(Column::string('value')->setComment('选项值'))
            ->addColumn(Column::integer('sort')->setComment('排序'))
            ->addTimestamps()
            ->addSoftDelete()
            ->addIndex(['attribute_id'])
            ->create();
    }
}
