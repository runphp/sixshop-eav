<?php

namespace SixShop\eav\Entity;

use SixShop\eav\Model\EvaEntityTypeModel;
use think\Entity;

class EvaEntityTypeEntity extends Entity
{
    protected function getOptions(): array
    {
        return [
            'modelClass' => EvaEntityTypeModel::class,
        ];
    }
}