<?php

namespace App\Tests\Api\Adresse;

use App\Entity\Adresse;
use App\Factory\AdresseFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class AdresseGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'user_id' => 'integer',
            'adresse' => 'string',
            'zipcode' => 'string',
            'city' => 'string',
            'firstname' => 'string',
            'lastname' => 'string',
            'tel' => 'string',
        ];
    }

    public function anonymousUserCannotAccessAdresses(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        AdresseFactory::createOne();

        // 2. 'Act'
        $apiTester->sendGet('/api/adresses');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCanGetHisOwnAdresses(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $user = UserFactory::createOne()->_real();
        $apiTester->amLoggedInAs($user);
        AdresseFactory::createOne(['user_id' => $user->getId()]);

        // 2. 'Act'
        $apiTester->sendGet('/api/adresses');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseContainsJson([
            'id' => 1,
            'firstname' => $user->getFirstname(),
            'lastname' => $user->getLastname(),
        ]);
    }

    public function authenticatedUserCanSeeSpecificAddress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $user = UserFactory::createOne()->_real();
        $apiTester->amLoggedInAs($user);
        $address = AdresseFactory::createOne(['user' => $user])->_real();

        // 2. Act
        $apiTester->sendGet("/api/adresses/{$address->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(Adresse::class, "/api/adresses/{$address->getId()}");
        $apiTester->seeResponseIsAnItem(self::expectedProperties());
    }
}
