<?php

namespace App\Tests\Api\Supplier;

use App\Factory\MedicineCategoryFactory;
use App\Factory\SupplierFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class SupplierPatchCest
{
    public function authenticatedUserCannotUpdateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $supplier = SupplierFactory::createOne([
            'email' => 'supplier1@example.com',
            'name' => 'Old Name',
            'phone' => '0606060606',
        ])->_real();

        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne([
            'email' => 'user@example.com',
            'firstname' => 'User',
            'lastname' => 'Test',
            'password' => 'test',
            'roles' => ['ROLE_USER'],
            'category' => $category,
        ])->_real();
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendPatch("/api/suppliers/{$supplier->getId()}", [
            'name' => 'New Name',
        ]);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function anonymousUserCannotUpdateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $supplier = SupplierFactory::createOne([
            'email' => 'supplier2@example.com',
            'name' => 'Old Name',
            'phone' => '0707070707',
        ])->_real();

        // 2. 'Act'
        $apiTester->sendPatch("/api/suppliers/{$supplier->getId()}", [
            'name' => 'New Name',
        ]);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedAdminCanUpdateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $supplier = SupplierFactory::createOne([
            'email' => 'supplier3@example.com',
            'name' => 'Old Name',
            'phone' => '0808080808',
        ])->_real();

        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne([
            'email' => 'batman@example.com',
            'firstname' => 'Bruce',
            'lastname' => 'Banner',
            'password' => 'test',
            'roles' => ['ROLE_ADMIN'],
            'category' => $category,
        ])->_real();
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendPatch("/api/suppliers/{$supplier->getId()}", [
            'name' => 'Updated Supplier Name',
        ]);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseContainsJson(['name' => 'Updated Supplier Name']);
    }
}
