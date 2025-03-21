<?php

namespace App\Factory;

use App\Entity\MedicineBox;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<MedicineBox>
 */
final class MedicineBoxFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return MedicineBox::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        $purchaseItem = PurchaseItemFactory::random();
        $arivalDate = $purchaseItem->getIdPurchase()->getPurchaseDate();
        $expirationDate = self::faker()->dateTimeBetween($arivalDate, $arivalDate->add(new \DateInterval('P1D')));

        return [
            'expirationDate' => $expirationDate,
            'idMed' => MedicineFactory::random(),
            'purchaseItem' => $purchaseItem,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(MedicineBox $medicineBox): void {})
        ;
    }
}
