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
        $medicines = $this->medicineRepository->findAll();

        foreach ($medicines as $medicine) {
            $medicine->setStock($this->medicineRepository->getStock($medicine));
        }

        return $medicines;
    }
}
