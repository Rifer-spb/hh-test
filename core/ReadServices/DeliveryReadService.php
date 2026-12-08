<?php

namespace Core\ReadServices;

use Core\Finders\DeliveryFinder;

class DeliveryReadService
{
    public function getList(): array
    {
        $deliveries = DeliveryFinder::getAll();

        return array_map(function ($delivery) {
            return [
                'id' => $delivery->id,
                'name' => $delivery->name,
            ];
        }, $deliveries);
    }
}
