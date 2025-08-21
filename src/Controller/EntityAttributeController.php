<?php
declare(strict_types=1);
namespace SixShop\eav\Controller;

use SixShop\Core\Helper;
use SixShop\Core\Request;
use SixShop\eav\Entity\EvaAttributeEntity;
use think\Response;

class EntityAttributeController
{
    public function index(Request $request, EvaAttributeEntity $entity): Response
    {
        $entityTypeID = $request->get('entity_type_id/d');
        return Helper::success_response($entity->where('entity_type_id', $entityTypeID)->select());
    }

    public function save(Request $request, EvaAttributeEntity $entity): Response
    {
        $data = $request->post();
        $entityObject = $entity->withTrashed()->where([
            'entity_type_id' => $data['entity_type_id'],
            'attribute_code' => $data['attribute_code'
            ]])->findOrEmpty();
        if (!$entityObject->isEmpty()) {
            $entityObject->restore();
            $data['id'] = $entityObject['id'];
        }
        return Helper::success_response($entityObject->save($data));
    }

    public function update(int $id, Request $request, EvaAttributeEntity $entity): Response
    {
        $data = $request->post();
        return Helper::success_response($entity->where('id', $id)->update($data));
    }

    public function delete(int $id, EvaAttributeEntity $entity): Response
    {
        return Helper::success_response($entity->destroy($id));
    }
}