<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @property string $hash
 */
abstract class AbstractIstatRecord
{

    public static function getPropertyList(): array
    {
        $properties = array_map(
            fn($prop) => $prop->getName(),
            new ReflectionClass(static::class)->getProperties()
        );

        return $properties;
    }

    public function __get(string $name)
    {
        if ($name == 'hash') {
            return $this->computeHash();
        }
    }

    final protected function computeHash()
    {
        $refClass = new ReflectionClass($this);
        $dataParts = [];

        foreach ($refClass->getProperties() as $property) {
            $attributes = $property->getAttributes(HashProperty::class);

            if (!empty($attributes)) {
                $property->setAccessible(true);
                $value = $property->getValue($this);
                $dataParts[$property->getName()] = (string)$value;
            }
        }

        if (empty($dataParts)) {
            throw new \RuntimeException("No properties have been defined for hash input");
        }

        $dataParts = array_map(fn($string) => mb_strtolower($string), $dataParts);
        $dataParts = array_map('trim', $dataParts);
        $dataString = implode('|', $dataParts);

        $hash = hash('xxh128', $dataString, true);
        $base64Hash = rtrim(strtr(base64_encode($hash), '+/', '-_'), '='); // 22 base64 chars

        return $base64Hash;
    }
}
