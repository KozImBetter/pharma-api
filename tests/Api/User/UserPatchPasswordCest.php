<?php

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\MedicineCategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

class UserPatchPasswordCest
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

    public function authenticatedUserCanChangeHisPassword(ApiTester $apiTester): void
    {
        // 1. 'Arrange'
        $category = MedicineCategoryFactory::createOne()->_real();
        $dataInit = [
            'email' => 'test@example.com',
            'password' => 'password',
            'category' => $category,
        ];
        $user = UserFactory::createOne($dataInit)->_real();
        $apiTester->amLoggedInAs($user);

        // 2. 'Act'
        $dataPatch = ['password' => 'newPassword'];
        $apiTester->sendPatch("/api/users/{$user->getId()}", $dataPatch);

        // 3. 'Assert'
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(User::class, "/api/users/{$user->getId()}");
        $apiTester->seeResponseIsAnItem(self::expectedProperties());

        $apiTester->amOnPage('/logout');
        // Don't check response code since homepage is not configured (404)
        // $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->amOnPage('/login');
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->submitForm(
            'form',
            ['_email' => 'test@example.com', '_password' => 'newPassword'],
            'Authentification'
        );
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeAuthentication();
    }
}
