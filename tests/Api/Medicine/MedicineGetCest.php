<?php

namespace App\Tests\Api\Medicine;

use App\Entity\Medicine;
use App\Factory\MedicineCategoryFactory;
use App\Factory\MedicineFactory;
use App\Tests\Support\ApiTester;

class MedicineGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'description' => 'string',
            'priceUnit' => 'float',
            'dosage' => 'string',
            'quantity' => 'integer',
            'type' => 'string',
            'category' => [],
        ];
    }

    public function getAllMedicines(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $data = [
            'category' => $category,
            'name' => 'test',
            'description' => 'test',
        ];
        MedicineFactory::createMany(3, $data);

        // 2. Act
        $apiTester->sendGet('/api/medicines');

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseMatchesJsonType(['*' => self::expectedProperties()]);
    }

    public function getMedicineById(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $data = [
            'category' => $category,
            'name' => 'test',
            'description' => 'test',
        ];
        $medicine = MedicineFactory::createOne($data)->_real();

        // 2. Act
        $apiTester->sendGet("/api/medicines/{$medicine->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(Medicine::class, "/api/medicines/{$medicine->getId()}");
        $apiTester->seeResponseMatchesJsonType(self::expectedProperties());
    }
}
