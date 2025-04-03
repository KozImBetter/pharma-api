<?php

namespace App\DataProvider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\MedicineRepository;

class MedicineDataProvider implements ProviderInterface
{
    private $medicineRepository;

    public function __construct(MedicineRepository $medicineRepository)
    {
        $this->medicineRepository = $medicineRepository;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array|object|null
    {
        $params = $context['request']->query;

        $value = $params->get('name') ?? '';
        $category = $params->get('category') ?? 0;
        $orderTarget = $params->get('orderTarget') ?? '';
        $orderBy = $params->get('orderBy') ?? 'ASC';

        $medicines = $this->medicineRepository->search($value, $category, $orderTarget, $orderBy);

        foreach ($medicines as $medicine) {
            $medicine->setStock($this->medicineRepository->getStock($medicine));
        }

        return $medicines;
    }
}
