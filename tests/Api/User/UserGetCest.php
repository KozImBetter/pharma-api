<?php

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class UserGetCest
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

    public function anonymousUserGetSimpleUserElement(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $data = [
            'email' => 'user1@example.com',
            'firstname' => 'firstname1',
            'lastname' => 'lastname1',
            'tel' => '0606060606',
            'numeroRRPS' => '12345678901',
            'category' => $category,
        ];
        $user = UserFactory::createOne($data);

        // 2. 'Act'
        $apiTester->sendGet("/api/users/{$user->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(User::class, "/api/users/{$user->getId()}");
        $apiTester->seeResponseIsAnItem(self::expectedProperties(), $data);
    }

    public function authenticatedUserGetSimpleUserElementForOthers(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $data = [
            'email' => 'user1@example.com',
            'firstname' => 'firstname1',
            'lastname' => 'lastname1',
            'tel' => '0606060606',
            'numeroRRPS' => '12345678901',
            'category' => $category,
        ];
        $user = UserFactory::createOne(['category' => $category])->_real();
        $user2 = UserFactory::createOne($data);
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendGet("/api/users/{$user2->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(User::class, "/api/users/{$user->getId()}");
        // $apiTester->seeResponseIsAnItem(self::expectedProperties(), $data);
    }
}
