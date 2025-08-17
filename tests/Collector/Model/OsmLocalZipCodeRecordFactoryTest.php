<?php

namespace App\Tests\Collector\Model;

use App\Collector\Model\OsmLocalZipCodeRecord;
use App\Collector\Model\OsmLocalZipCodeRecordFactory;
use PHPUnit\Framework\TestCase;

class OsmLocalZipCodeRecordFactoryTest extends TestCase
{
    /** @var OsmLocalZipCodeRecordFactory */
    private OsmLocalZipCodeRecordFactory $factory;

    protected function setUp(): void
    {
        $this->factory = new OsmLocalZipCodeRecordFactory();
    }

    public function testFactoryValidInput(): void
    {
        $zipCodeRaw = '12345,54321,67890';
        $cityNames = ['City A', 'City B'];

        $result = $this->factory->factory($zipCodeRaw, $cityNames);

        $this->assertInstanceOf(OsmLocalZipCodeRecord::class, $result);
        $this->assertEquals(['12345', '54321', '67890'], $result->zipCodes);
        $this->assertEquals(['City A', 'City B'], $result->cities);
    }

    public function testFactoryExpandsZipCodeSeries(): void
    {
        $zipCodeRaw = '12345-12347,54321';
        $cityNames = ['City A', 'City B', 'City C'];

        $result = $this->factory->factory($zipCodeRaw, $cityNames);

        $this->assertEquals(['12345', '12346', '12347', '54321'], $result->zipCodes);
    }

    public function testFactoryIgnoresInvalidZipCodes(): void
    {
        $zipCodeRaw = '12345,abcde,67890';
        $cityNames = ['City A', 'City B'];

        $result = $this->factory->factory($zipCodeRaw, $cityNames);

        $this->assertEquals(['12345', '67890'], $result->zipCodes);
    }

    public function testFactoryRemovesDuplicateZipCodes(): void
    {
        $zipCodeRaw = '12345,12345,54321';
        $cityNames = ['City A', 'City B'];

        $result = $this->factory->factory($zipCodeRaw, $cityNames);

        $this->assertEquals(['12345', '54321'], $result->zipCodes);
    }

    public function testFactoryTrimsCityNames(): void
    {
        $zipCodeRaw = '12345,67890';
        $cityNames = ['  City A  ', 'City B'];

        $result = $this->factory->factory($zipCodeRaw, $cityNames);

        $this->assertEquals(['City A', 'City B'], $result->cities);
    }

    public function testFactoryThrowsExceptionForTooFewCities(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Record has many zip codes, but too few cities.');

        $zipCodeRaw = '12345,54321,67890,98765';
        $cityNames = ['City A'];

        $this->factory->factory($zipCodeRaw, $cityNames);
    }

    public function testFactoryThrowsExceptionForNoZipCodes(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Record has no valid zipcodes.');

        $zipCodeRaw = 'abcde';
        $cityNames = ['City A'];

        $this->factory->factory($zipCodeRaw, $cityNames);
    }

    public function testFactoryThrowsExceptionForNoCities(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Record has no cities.');

        $zipCodeRaw = '12345,54321';
        $cityNames = [];

        $this->factory->factory($zipCodeRaw, $cityNames);
    }
}
