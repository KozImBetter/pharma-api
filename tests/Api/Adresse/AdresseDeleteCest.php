<?php

namespace App\Tests\Api\Adresse;

use App\Entity\Adresse;
use App\Factory\AdresseFactory;
use App\Factory\MedicineCategoryFactory;
use App\Factory\OrderFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class AdresseDeleteCest
{
    public function anonymousUserCannotDeleteAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $adress = AdresseFactory::createOne(['user' => $user])->_real();

        // 2. Act
        $apiTester->sendDelete("/api/adresses/{$adress->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::UNAUTHORIZED);
    }

    public function authenticatedUserCanDeleteOwnAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        $adress = AdresseFactory::createOne(['user' => $user])->_real();

        // 2. Act
        $apiTester->sendDelete("/api/adresses/{$adress->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->dontSeeInRepository(Adresse::class, ['id' => $adress->getId()]);
    }

    public function authenticatedUserCannotDeleteOtherUserAdress(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user1 = UserFactory::createOne(['category' => $category])->_real();
        $user2 = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user1);
        $adress = AdresseFactory::createOne(['user' => $user2])->_real();

        // 2. Act
        $apiTester->sendDelete("/api/adresses/{$adress->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::FORBIDDEN);
        $apiTester->seeInRepository(Adresse::class, ['id' => $adress->getId()]);
    }

    public function userCannotDeleteAdressLinkedToAnOrder(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne();
        $user = UserFactory::createOne(['category' => $category])->_real();
        $apiTester->amLoggedInAs($user);
        $adress = AdresseFactory::createOne(['user' => $user])->_real();
        OrderFactory::createOne(['deliveryAdresse' => $adress, 'idUser' => $user]);

        // 2. Act
        $apiTester->sendDelete("/api/adresses/{$adress->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIs(HttpCode::BAD_REQUEST);
        $apiTester->seeInRepository(Adresse::class, ['id' => $adress->getId()]);
    }
}
