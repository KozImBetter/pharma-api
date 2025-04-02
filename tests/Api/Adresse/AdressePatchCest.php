<?php

namespace App\Tests\Api\Adresse;

use App\Entity\Adresse;
use App\Factory\AdresseFactory;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class AdressePatchCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'adresse' => 'string',
            'zipcode' => 'string',
            'city' => 'string',
            'firstname' => 'string',
            'lastname' => 'string',
            'tel' => 'string',
        ];
    }

    public function anonymousUserCannotPatchAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $adress = AdresseFactory::createOne(['user' => $user])->_real();
        $dataPatch = ['adresse' => '789 Boulevard Haussmann'];

        // 2. Act
        $apiTester->sendPatch("/api/adresses/{$adress->getId()}", $dataPatch);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCanPatchOwnAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        $adress = AdresseFactory::createOne(['user' => $user])->_real();

        $dataPatch = [
            'adresse' => '789 Boulevard Haussmann',
            'zipcode' => '75008',
        ];

        // 2. Act
        $apiTester->sendPatch("/api/adresses/{$adress->getId()}", $dataPatch);

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseContainsJson($dataPatch);
        $apiTester->seeResponseIsAnEntity(Adresse::class, "/api/adresses/{$adress->getId()}");
    }

    public function authenticatedUserCannotPatchOtherUserAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user1 = UserFactory::createOne(['category' => $category])->_real();
        $user2 = UserFactory::createOne(['category' => $category])->_real();
        $adress = AdresseFactory::createOne(['user' => $user2])->_real();
        $apiTester->amLoggedInAs($user1);

        $dataPatch = ['adresse' => '999 Rue Interdite'];

        // 2. Act
        $apiTester->sendPatch("/api/adresses/{$adress->getId()}", $dataPatch);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adressUnicityTest(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        AdresseFactory::createOne([
            'user' => $user,
            'adresse' => '123 Rue Dupont',
            'zipcode' => '75001',
            'city' => 'Paris',
        ]);

        $dataPatch = [
            'adresse' => '123 Rue Dupont',
            'zipcode' => '75001',
            'city' => 'Paris',
        ];

        // 2. Act
        $apiTester->sendPatch('/api/adresses/1', $dataPatch);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
    }
}
