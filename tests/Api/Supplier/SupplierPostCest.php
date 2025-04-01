<?php

namespace App\Tests\Api\Supplier;

use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class SupplierPostCest
{
    public function anonymousUserCannotCreateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $data = [
            'email' => 'supplier@example.com',
            'name' => 'New Supplier',
            'phone' => '0606060606',
        ];

        // 2. 'Act'
        $apiTester->sendPost('/api/suppliers', $data);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCannotCreateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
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

        $data = [
            'email' => 'supplier@example.com',
            'name' => 'New Supplier',
            'phone' => '0707070707',
        ];

        // 2. 'Act'
        $apiTester->sendPost('/api/suppliers', $data);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function authenticatedAdminCanCreateSupplier(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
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

        $data = [
            'email' => 'supplier@example.com',
            'name' => 'Valid Supplier',
            'phone' => '0808080808',
        ];

        // 2. 'Act'
        $apiTester->sendPost('/api/suppliers', $data);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::CREATED);
        $apiTester->seeResponseContainsJson(['email' => 'supplier@example.com', 'name' => 'Valid Supplier']);
    }
}
