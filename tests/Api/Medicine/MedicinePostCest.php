<?php

namespace App\Tests\Api\Medicine;

use App\Entity\Medicine;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class MedicinePostCest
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

    public function anonymousUserCannotCreateMedicine(ApiTester $apiTester): void
    {
        // 1. Act
        MedicineCategoryFactory::createOne()->_real();
        $apiTester->sendPost('/api/medicines', [
            'name' => 'Aspirin',
            'description' => 'Pain reliever',
            'priceUnit' => 5.99,
            'stock' => 100,
            'category' => 1,
        ]);

        // 2. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function nonAdminUserCannotCreateMedicine(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne(['roles' => ['ROLE_USER'], 'category' => $category])->_real();
        $apiTester->amLoggedInAs($user);

        // 2. Act
        $apiTester->sendPost('/api/medicines', [
            'name' => 'Ibuprofen',
            'description' => 'Anti-inflammatory',
            'priceUnit' => 7.49,
            'stock' => 50,
            'category' => 1,
        ]);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminUserCanCreateMedicine(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne()->_real();
        $admin = UserFactory::createOne(['roles' => ['ROLE_ADMIN'], 'category' => $category])->_real();
        $apiTester->amLoggedInAs($admin);

        // 2. Act
        $medicineData = [
            'name' => 'Paracetamol',
            'description' => 'Pain and fever reducer',
            'priceUnit' => 3.99,
            'stock' => 200,
            'category' => 1,
        ];
        $apiTester->sendPost('/api/medicines', $medicineData);

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseMatchesJsonType(self::expectedProperties());
        $apiTester->seeInRepository(Medicine::class, $medicineData);
    }
}
