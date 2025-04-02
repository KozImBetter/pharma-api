<?php

namespace App\Tests\Api\MedicinesCategory;

use App\Entity\MedicineCategory;
use App\Factory\MedicineCategoryFactory;
use App\Tests\Support\ApiTester;

class MedicinesCategoryGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'color' => 'string',
        ];
    }

    public function getAllCategories(ApiTester $apiTester): void
    {
        // 1. Arrange
        MedicineCategoryFactory::createMany(3);

        // 2. Act
        $apiTester->sendGet('/api/categories');

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseMatchesJsonType(['list' => [self::expectedProperties()]]);
    }

    public function getSingleCategory(ApiTester $apiTester): void
    {
        // 1. Arrange
        $category = MedicineCategoryFactory::createOne(['name' => 'Painkillers'])->_real();

        // 2. Act
        $apiTester->sendGet("/api/categories/{$category->getId()}");

        // 3. Assert
        $apiTester->seeResponseCodeIsSuccessful();
        $apiTester->seeResponseIsJson();
        $apiTester->seeResponseIsAnEntity(MedicineCategory::class,
            "/api/categories/{$category->getId()}");
        $apiTester->seeResponseMatchesJsonType(self::expectedProperties());
        $apiTester->seeResponseContainsJson(['name' => 'Painkillers']);
    }
}
