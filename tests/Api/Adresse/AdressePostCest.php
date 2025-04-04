<?php

namespace App\Tests\Api\Adresse;

use App\Factory\AdresseFactory;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class AdressePostCest
{
    public function anonymousUserCannotCreateAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $data = [
            'adresse' => '123 Rue de Paris',
            'zipcode' => '75001',
            'city' => 'Paris',
        ];

        // 2. Act
        $apiTester->sendPost('/api/adresses', $data);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCanCreateAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);

        $data = [
            'adresse' => '456 Avenue des Champs',
            'zipcode' => '75008',
            'city' => 'Paris',
        ];

        // 2. Act
        $apiTester->sendPost('/api/adresses', $data);

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseContainsJson($data);
        $apiTester->seeResponseMatchesJsonType([
            '@context' => 'string',
            '@type' => 'string',
            '@id' => 'string',
            'id' => 'integer',
            'adresse' => 'string',
            'zipcode' => 'string',
            'city' => 'string',
            'user' => 'string',
            'orders' => 'array',
        ]);

        $response = json_decode($apiTester->grabResponse(), true);
        $apiTester->assertArrayHasKey('user', $response);
        $apiTester->assertEquals('/api/me', $response['user']);
    }

    public function authenticatedUserCannotCreateDuplicateAdress(ApiTester $apiTester): void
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

        $data = [
            'adresse' => '123 Rue Dupont',
            'zipcode' => '75001',
            'city' => 'Paris',
        ];

        // 2. Act
        $apiTester->sendPost('/api/adresses', $data);

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
    }
}
