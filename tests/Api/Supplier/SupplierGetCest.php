<?php

namespace App\Tests\Api\Supplier;

use App\Entity\Supplier;
use App\Factory\MedicineCategoryFactory;
use App\Factory\SupplierFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class SupplierGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'email' => 'string',
            'name' => 'string',
            'phone' => 'string',
            'purchases' => [],
        ];
    }

    public function anonymousUserGetSimpleSupplierElement(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $data = [
            'email' => 'supplier1@example.com',
            'name' => 'name1',
            'phone' => '0606060606',
        ];

        $supplier = SupplierFactory::createOne($data)->_real();

        // 2. 'Act'
        $apiTester->sendGet("/api/suppliers/{$supplier->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserGetSimpleSupplierElement(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $data = [
            'email' => 'supplier1@example.com',
            'name' => 'name1',
            'phone' => '0606060606',
        ];

        $supplier = SupplierFactory::createOne($data)->_real();
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne([
            'email' => 'batman@example.com',
            'firstname' => 'Bruce',
            'lastname' => 'Banner',
            'password' => 'test',
            'roles' => ['ROLE_USER'],
            'category' => $category,
        ])->_real();
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendGet("/api/suppliers/{$supplier->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function authenticatedAdminGetSimpleSupplierElement(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $data = [
            'email' => 'supplier1@example.com',
            'name' => 'name1',
            'phone' => '0606060606',
        ];

        $supplier = SupplierFactory::createOne($data)->_real();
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
        $apiTester->sendGet("/api/suppliers/{$supplier->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(Supplier::class, "/api/suppliers/{$supplier->getId()}");
        $apiTester->seeResponseIsAnItem(self::expectedProperties(), $data);
    }
}
