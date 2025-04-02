<?php

namespace App\Tests\Api\User;

use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class UserPatchDataValidationCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'email' => 'string',
            'firstname' => 'string',
            'lastname' => 'string',
            'tel' => 'string',
            'numeroRRPS' => 'string',
            'category' => [],
        ];
    }

    public function loginUnicityTest(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne(['email' => 'user1@example.com', 'category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        UserFactory::createOne(['email' => 'user2@example.com', 'category' => $category]);

        // 2. Act
        $apiTester->sendPatch("/api/users/{$user->getId()}", ['email' => 'user2@example.com']);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
    }
}
