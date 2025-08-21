<?php
declare(strict_types=1);
namespace SixShop\eav\Controller;

use SixShop\Core\Helper;
use SixShop\Core\Request;
use SixShop\eav\Entity\EvaEntityTypeEntity;
use think\Response;

class EntityTypeController
{
    public function index(EvaEntityTypeEntity $entityTypeEntity): Response
    {
        return Helper::success_response($entityTypeEntity->select());
    }

    public function read(int $id, EvaEntityTypeEntity $entity): Response
    {
        return Helper::success_response($entity->find($id));
    }
    public function save(Request $request, EvaEntityTypeEntity $entity): Response
    {
        $data = $request->post();
        $entityObject = $entity->withTrashed()
            ->where('entity_type_code', $data['entity_type_code'])
            ->findOrEmpty();
        if (!$entityObject->isEmpty()) {
            $entityObject->restore();
            $data['id'] = $entityObject['id'];
        }
        return Helper::success_response($entityObject->save($data));
    }

    public function update(int $id, Request $request, EvaEntityTypeEntity $entity): Response
    {
        return Helper::success_response($entity->update($request->post(), ['id' => $id]));
    }
    public function delete(int $id, EvaEntityTypeEntity $entity): Response
    {
        return Helper::success_response($entity->destroy($id));
    }
}