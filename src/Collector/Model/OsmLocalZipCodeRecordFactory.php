<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class OsmLocalZipCodeRecordFactory extends AbstractIstatRecord
{
    /**
     * @param string $zipCodeRaw
     * @param mixed $cityNames
     * @return OsmLocalZipCodeRecord
     */
    public function factory(string $zipCodeRaw, $cityNames): OsmLocalZipCodeRecord
    {
        $zipCodeRaw = $this->expandZipCodeSeries($zipCodeRaw);
        $zipCodeRaw = preg_replace('/\s/', '', $zipCodeRaw);
        $zipCodes = explode(',', $zipCodeRaw);

        $osmLocalZipCode = new OsmLocalZipCodeRecord();

        // build zipcode list
        foreach ($zipCodes as $zc) {
            if (preg_match('/^\d{5}$/', $zc)) {
                $osmLocalZipCode->zipCodes[] = $zc;
            }
        }
        $osmLocalZipCode->zipCodes = array_values(array_unique($osmLocalZipCode->zipCodes));

        // build city name list
        foreach ($cityNames as $city) {
            $city = mb_trim($city);
            if ($city) {
                $osmLocalZipCode->cities[] = $city;
            }
        }

        // check aberrations
        if (count($osmLocalZipCode->zipCodes) > 3 && count($osmLocalZipCode->cities) < 3) {
            throw new \RuntimeException("Record has many zip codes, but too few cities.");
        }
        if (!count($osmLocalZipCode->zipCodes)) {
            throw new \RuntimeException("Record has no valid zipcodes.");
        }
        if (!count($osmLocalZipCode->cities)) {
            throw new \RuntimeException("Record has no cities.");
        }

        return $osmLocalZipCode;
    }

    /**
     * Normalizes various zipcode formats originating from the OSM files, to a comma separated enumeration
     * eg: 123456-123459,123890 -> 123456,123457,123458,123459,123890
     *     123456               -> 123456
     * @param string $zipCode
     * @return string
     */
    protected function expandZipCodeSeries(string $zipCode): string
    {
        if (preg_match_all('/(\d{5})-(\d{5})/', $zipCode, $matches, PREG_SET_ORDER)) {
            $sequence = implode(',', range($matches[0][1], $matches[0][2]));
            $zipCode = str_replace($matches[0][0], ",{$sequence},", $zipCode);

            $zipCode = trim(preg_replace('/,+/', ',', $zipCode), ',');
        }

        return $zipCode;
    }
}
