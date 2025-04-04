<?php

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class UserPatchCest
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

    public function anonymousUserUnauthorizedToPatchUser(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne(['category' => $category]);

        // 2. 'Act'
        $apiTester->sendPatch("/api/users/{$user->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserForbiddenToPatchOtherUser(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $user2 = UserFactory::createOne(['category' => $category]);
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendPatch("/api/users/{$user2->getId()}");

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function authenticatedUserCanPatchOwnData(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $dataInit = [
            'lastname' => 'lastname1',
            'firstname' => 'firstname1',
            'category' => $category,
        ];

        $user = UserFactory::createOne($dataInit)->_real();
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $dataPatch = [
            'lastname' => 'lastname2',
            'firstname' => 'firstname2',
        ];
        $apiTester->sendPatch("/api/users/{$user->getId()}", $dataPatch);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(User::class, "/api/users/{$user->getId()}");
        $apiTester->seeResponseIsAnItem(self::expectedProperties(), $dataPatch);
    }
}
