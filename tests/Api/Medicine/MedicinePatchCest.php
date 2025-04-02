<?php

namespace App\Tests\Api\Medicine;

use App\Entity\Medicine;
use App\Factory\MedicineCategoryFactory;
use App\Factory\MedicineFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class MedicinePatchCest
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

    public function anonymousUserCannotPatchMedicine(ApiTester $apiTester): void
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
        $apiTester->sendPatch("/api/medicines/{$medicine->getId()}", ['priceUnit' => 19.99]);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function nonAdminUserCannotPatchMedicine(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $data = [
            'category' => $category,
            'name' => 'test',
            'description' => 'test',
            'priceUnit' => 10.00,
        ];
        $user = UserFactory::createOne(['roles' => ['ROLE_USER'], 'category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        $medicine = MedicineFactory::createOne($data)->_real();

        // 2. Act
        $apiTester->sendPatch("/api/medicines/{$medicine->getId()}", ['priceUnit' => 19.99]);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminUserCanPatchMedicine(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $data = [
            'category' => $category,
            'name' => 'test',
            'description' => 'test',
            'priceUnit' => 10.00,
        ];
        $admin = UserFactory::createOne(['roles' => ['ROLE_ADMIN'], 'category' => $category])->_real();
        $apiTester->amLoggedInAs($admin);
        $medicine = MedicineFactory::createOne($data)->_real();

        // 2. Act
        $updatedData = ['priceUnit' => 19.99];
        $apiTester->sendPatch("/api/medicines/{$medicine->getId()}", $updatedData);

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseMatchesJsonType(self::expectedProperties());
        $apiTester->seeInRepository(Medicine::class, ['id' => $medicine->getId(), 'priceUnit' => 19.99]);
    }
}
