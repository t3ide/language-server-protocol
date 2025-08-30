<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Utility;

/**
 * @phpstan-type PropertiesDefinition array<string,array{types?: class-string[], enum?: class-string, iterable?: bool}>
 */
class Deserializer
{
    public const PROPERTIES_DEFINITION = 'PROPERTIES_DEFINITION';
    public const PROPERTY_CANDIDATES = 'types';
    public const PROPERTY_ENUMERATION = 'enum';
    public const PROPERTY_ITERABLE = 'iterable';
    public const PROPERTY_REQUIRED = 'required';

    /**
     * @template T of object
     *
     * @param class-string<T> $className name of the class to instantiate,
     *                                   must not be empty and not start with a backslash
     * @param array<string,mixed> $array the array to deserialize
     *
     * @return array<string,mixed>|T the created instance or the original array
     */
    public static function tryFromArray(string $className, array $array, bool $allowUnknownKeys = false): object|array
    {
        if (!class_exists($className)) {
            return $array;
        }
        /** @var PropertiesDefinition $propertiesDefinition */
        $propertiesDefinition = constant($className . '::' . self::PROPERTIES_DEFINITION);
        if ($allowUnknownKeys) {
            $array = array_intersect_key($array, $propertiesDefinition);
        } elseif (array_diff_key($array, $propertiesDefinition)) {
            return $array;
        }

        return new $className(...static::mapArrayToProperties(
            $array,
            $propertiesDefinition,
            $allowUnknownKeys
        ));
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $className name of the class to instantiate,
     *                                   must not be empty and not start with a backslash
     * @param array<string,mixed> $array the array to deserialize
     *
     * @return T the created instance
     */
    public static function fromArray(string $className, array $array, bool $allowUnknownKeys = false): object
    {
        /** @var PropertiesDefinition $propertiesDefinition */
        $propertiesDefinition = constant($className . '::' . self::PROPERTIES_DEFINITION);
        if (!$allowUnknownKeys && ($unknownParameters = array_diff_key($array, $propertiesDefinition))) {
            throw new \RuntimeException(
                sprintf(
                    'Unknown parameter' . (count($unknownParameters) > 1 ? 's' : '') . ' "%s" on class "%s". Known parameters: %s',
                    implode(', ', array_keys($unknownParameters)),
                    '\\' . $className,
                    implode(', ', array_keys($propertiesDefinition))
                )
            );
        }

        $instance = static::tryFromArray($className, $array, $allowUnknownKeys);
        if ($instance instanceof $className) {
            return $instance;
        }
        throw new \RuntimeException(sprintf('Could not create instance of class "%s"', '\\' . $className));
    }

    /**
     * @param array<string,mixed> $array
     * @param PropertiesDefinition $propertiesDefinition
     *
     * @return array<string,mixed>
     */
    protected static function mapArrayToProperties(
        array $array,
        array $propertiesDefinition,
        bool $allowUnknownKeys
    ): array {
        foreach ($array as $key => &$value) {
            if (empty($propertiesDefinition[$key] ?? null)) {
                continue;
            }

            // This should be mapped as enum
            if ($propertiesDefinition[$key][self::PROPERTY_ENUMERATION] ?? null) {
                $value = static::mapEnumeration(
                    $propertiesDefinition[$key][self::PROPERTY_ENUMERATION],
                    $value,
                    $propertiesDefinition[$key][self::PROPERTY_ITERABLE] ?? false
                );
                continue;
            }

            // We are only interested in arrays which should be transformed into objects
            if (
                !is_array($value) ||
                empty($propertiesDefinition[$key][self::PROPERTY_CANDIDATES] ?? null)
            ) {
                continue;
            }

            $candidates = $propertiesDefinition[$key][self::PROPERTY_CANDIDATES];

            if ($propertiesDefinition[$key][self::PROPERTY_ITERABLE] ?? false) {
                $value = array_map(function ($object) use ($candidates, $allowUnknownKeys) {
                    if (!is_array($object)) {
                        return $object;
                    }

                    return self::createFromCandidates(
                        static::sortCandidatesByBestMatching($candidates, $object),
                        $object,
                        $allowUnknownKeys
                    ) ?: $object;
                }, $value);
                continue;
            }

            $value = self::createFromCandidates(
                static::sortCandidatesByBestMatching($candidates, $value),
                $value,
                $allowUnknownKeys
            ) ?: $value;
        }
        return $array;
    }

    /**
     * @param class-string $enumerationName
     * @param int|int[]|string|string[] $value
     *
     * @phpstan-ignore missingType.return
     */
    protected static function mapEnumeration(
        string $enumerationName,
        array|string|int $value,
        bool $iterable
    ) {
        if (!$iterable && !is_array($value)) {
            // @phpstan-ignore argument.type
            return call_user_func(['\\' . $enumerationName, 'tryFrom'], $value);
        }

        return array_map(
            /**
             * @param int|string $itemValue
             */
            function (string|int $itemValue) use ($enumerationName) {
                return self::mapEnumeration($enumerationName, $itemValue, false);
            },
            // @phpstan-ignore argument.type
            $value
        );
    }

    /**
     * @template T of object
     *
     * @param class-string<T>[] $classCandidates
     * @param array<string,mixed> $object
     */
    protected static function createFromCandidates(array $classCandidates, array $object, bool $allowUnknownKeys): ?object
    {
        if (empty($classCandidates)) {
            return null;
        }
        $lastException = null;
        foreach ($classCandidates as $className) {
            try {
                return static::fromArray($className, $object, $allowUnknownKeys);
            } catch (\Exception $exception) {
                $lastException = $exception;
                continue;
            }
        }
        if ($lastException) {
            throw $lastException;
        }
        return null;
    }

    /**
     * @param class-string[] $candidates
     * @param array<string,mixed> $object
     *
     * @return class-string[]
     */
    protected static function sortCandidatesByBestMatching(array $candidates, array $object): array
    {
        if (count($candidates) <= 1) {
            return $candidates;
        }
        $propertiesDefinitions = [];
        foreach ($candidates as $className) {
            $propertiesDefinitions[$className] = constant($className . '::PROPERTIES_DEFINITION');
        }
        $valid = array_filter($candidates, function ($className) use ($propertiesDefinitions, $object) {
            $allObjectKeysAvailable = empty(array_diff_key($object, $propertiesDefinitions[$className]));
            if (!$allObjectKeysAvailable) {
                return false;
            }
            foreach ($propertiesDefinitions[$className] as $key => $definition) {
                if (($definition[self::PROPERTY_REQUIRED] ?? false) && !isset($object[$key])) {
                    return false;
                }
            }
            return true;
        });
        if (count($valid) <= 1) {
            return $valid;
        }
        usort(
            $valid,
            function ($a, $b) use ($propertiesDefinitions, $object) {
                print_r([
                    count(array_intersect_key($object, $propertiesDefinitions[$a])),
                    count(array_intersect_key($object, $propertiesDefinitions[$b])),
                ]);
                return count(array_intersect_key($object, $propertiesDefinitions[$a])) -
                    count(array_intersect_key($object, $propertiesDefinitions[$b]));
            }
        );
        return $valid;
    }
}
