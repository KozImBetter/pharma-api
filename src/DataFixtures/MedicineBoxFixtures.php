<?php

namespace App\DataFixtures;

use App\Factory\MedicineBoxFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MedicineBoxFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        MedicineBoxFactory::createMany(50);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PurchaseItemFixtures::class,
            MedicineFixtures::class,
        ];
    }
}
