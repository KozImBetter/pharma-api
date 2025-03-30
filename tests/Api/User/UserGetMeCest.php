<?php

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class UserGetMeCest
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

    public function anonymousMeIsUnauthorized(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        UserFactory::createOne(['category' => $category])->_real();

        // 2. 'Act'
        $apiTester->sendGet('/api/me');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserGetSimpleUserElementForOthers(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $user = UserFactory::createOne(['category' => $category])->_real();
        UserFactory::createOne(['category' => $category]);
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $apiTester->sendGet('/api/me');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(User::class, '/api/me');
        $apiTester->seeResponseIsAnItem(self::expectedProperties(), ['email' => $user->getEmail()]);
    }
}
