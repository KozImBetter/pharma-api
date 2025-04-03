<?php

namespace App\Tests\Api\Adresse;

use App\Entity\Adresse;
use App\Factory\AdresseFactory;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class AdresseGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'adresse' => 'string',
            'zipcode' => 'string',
            'city' => 'string',
        ];
    }

    public function anonymousUserCannotAccessAdresses(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        AdresseFactory::createOne(['user' => $user])->_real();

        // 2. 'Act'
        $apiTester->sendGet('/api/adresses');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCanGetHisOwnAdresses(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        $adresse = AdresseFactory::createOne(['user' => $user])->_real();

        // 2. 'Act'
        $apiTester->sendGet('/api/adresses');

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();

        $apiTester->seeResponseMatchesJsonType([
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $apiTester->seeResponseContainsJson([
            'member' => [[
                'id' => $adresse->getId(),
                'adresse' => $adresse->getAdresse(),
                'zipcode' => $adresse->getZipcode(),
                'city' => $adresse->getCity(),
            ]],
        ]);
    }

    public function authenticatedUserCanSeeSpecificAddress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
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
