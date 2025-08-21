<?php
declare(strict_types=1);
namespace SixShop\eav\Controller;

use SixShop\Core\Helper;
use SixShop\Core\Request;
use SixShop\eav\Entity\EvaAttributeOptionEntity;
use think\Response;
use think\response\Json;

class AttributeOptionController
{
    public function index(Request $request, EvaAttributeOptionEntity $entity): Response
    {
        $attributeId = $request->get('attribute_id/d');
        return Helper::success_response($entity->where(['attribute_id' =>$attributeId])->select());
    }

    public function save(Request $request, EvaAttributeOptionEntity $entity): Response
    {
        $data = $request->post();
        return Helper::success_response($entity->save($data));
    }
    public function update(int $id, Request $request, EvaAttributeOptionEntity $entity): Response
    {
        return Helper::success_response($entity->update($request->post(), ['id' => $id]));
    }
    public function delete(int $id, EvaAttributeOptionEntity $entity): Response
    {
        return Helper::success_response($entity->destroy($id));
    }
}