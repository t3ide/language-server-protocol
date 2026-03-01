<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator;

use T3IDE\LanguageServerProtocolGenerator\Version\VersionComparator;

class SchemaVersionFilter
{
    public function __construct(
        private readonly VersionComparator $versionComparator = new VersionComparator()
    ) {
    }

    /**
     * @param array<string,mixed> $json
     * @return array<string,mixed>
     */
    public function filter(array $json, string $maxVersion): array
    {
        $filtered = $json;

        $originalStructures = $json['structures'] ?? [];
        $originalEnumerations = $json['enumerations'] ?? [];
        $originalTypeAliases = $json['typeAliases'] ?? [];

        $filtered['structures'] = $this->filterStructures($originalStructures, $maxVersion);
        $filtered['enumerations'] = $this->filterEnumerations($originalEnumerations, $maxVersion);
        $filtered['typeAliases'] = $this->filterTopLevel($originalTypeAliases, $maxVersion);
        $filtered['requests'] = $this->filterTopLevel($json['requests'] ?? [], $maxVersion);
        $filtered['notifications'] = $this->filterTopLevel($json['notifications'] ?? [], $maxVersion);

        return $this->ensureTypeDependencies(
            $filtered,
            $originalStructures,
            $originalEnumerations,
            $originalTypeAliases,
            $maxVersion
        );
    }

    /**
     * @param list<array<string,mixed>> $structures
     * @return list<array<string,mixed>>
     */
    private function filterStructures(array $structures, string $maxVersion): array
    {
        $ret = [];
        foreach ($structures as $structure) {
            if (!$this->shouldKeep($structure, $maxVersion)) {
                continue;
            }
            $ret[] = $this->filterStructureProperties($structure, $maxVersion);
        }

        return $ret;
    }

    /**
     * @param array<string,mixed> $structure
     * @return array<string,mixed>
     */
    private function filterStructureProperties(array $structure, string $maxVersion): array
    {
        if (!isset($structure['properties']) || !is_array($structure['properties'])) {
            return $structure;
        }

        $structure['properties'] = array_values(array_filter(
            $structure['properties'],
            fn(array $property): bool => $this->shouldKeep($property, $maxVersion)
        ));

        return $structure;
    }

    /**
     * @param list<array<string,mixed>> $enumerations
     * @return list<array<string,mixed>>
     */
    private function filterEnumerations(array $enumerations, string $maxVersion): array
    {
        $ret = [];
        foreach ($enumerations as $enumeration) {
            if (!$this->shouldKeep($enumeration, $maxVersion)) {
                continue;
            }

            if (isset($enumeration['values']) && is_array($enumeration['values'])) {
                $enumeration['values'] = array_values(array_filter(
                    $enumeration['values'],
                    fn(array $value): bool => $this->shouldKeep($value, $maxVersion)
                ));
            }

            $ret[] = $enumeration;
        }

        return $ret;
    }

    /**
     * @param list<array<string,mixed>> $items
     * @return list<array<string,mixed>>
     */
    private function filterTopLevel(array $items, string $maxVersion): array
    {
        return array_values(array_filter($items, fn(array $item): bool => $this->shouldKeep($item, $maxVersion)));
    }

    /**
     * @param array<string,mixed> $item
     */
    private function shouldKeep(array $item, string $maxVersion): bool
    {
        $since = isset($item['since']) && is_string($item['since']) ? $item['since'] : null;
        $sinceTags = isset($item['sinceTags']) && is_array($item['sinceTags']) ? $item['sinceTags'] : null;

        return $this->versionComparator->isAllowed($since, $sinceTags, $maxVersion);
    }

    /**
     * @param array<string,mixed> $json
     * @param list<array<string,mixed>> $originalStructures
     * @param list<array<string,mixed>> $originalEnumerations
     * @param list<array<string,mixed>> $originalTypeAliases
     * @return array<string,mixed>
     */
    private function ensureTypeDependencies(
        array $json,
        array $originalStructures,
        array $originalEnumerations,
        array $originalTypeAliases,
        string $maxVersion
    ): array {
        $sourceByName = $this->mapByName($originalStructures);
        $sourceByName = array_replace($sourceByName, $this->mapByName($originalEnumerations));
        $sourceByName = array_replace($sourceByName, $this->mapByName($originalTypeAliases));

        $filteredStructures = $this->normalizeItems($json['structures'] ?? null);
        $filteredEnumerations = $this->normalizeItems($json['enumerations'] ?? null);
        $filteredTypeAliases = $this->normalizeItems($json['typeAliases'] ?? null);

        $filteredByName = $this->mapByName($filteredStructures);
        $filteredByName = array_replace($filteredByName, $this->mapByName($filteredEnumerations));
        $filteredByName = array_replace($filteredByName, $this->mapByName($filteredTypeAliases));

        do {
            $added = false;

            foreach ($this->collectReferences($json) as $referenceName) {
                if (isset($filteredByName[$referenceName])) {
                    continue;
                }
                if (!isset($sourceByName[$referenceName])) {
                    continue;
                }

                $candidate = $sourceByName[$referenceName];
                $type = $this->detectTopLevelType($candidate);
                if ($type === null) {
                    continue;
                }

                if ($type === 'structures') {
                    $candidate = $this->filterStructureProperties($candidate, $maxVersion);
                    $filteredStructures[] = $candidate;
                } elseif ($type === 'enumerations') {
                    if (isset($candidate['values']) && is_array($candidate['values'])) {
                        $candidate['values'] = array_values(array_filter(
                            $candidate['values'],
                            fn(array $value): bool => $this->shouldKeep($value, $maxVersion)
                        ));
                    }
                    $filteredEnumerations[] = $candidate;
                } else {
                    $filteredTypeAliases[] = $candidate;
                }

                $filteredByName[$referenceName] = $candidate;
                $added = true;
            }

            $json['structures'] = $filteredStructures;
            $json['enumerations'] = $filteredEnumerations;
            $json['typeAliases'] = $filteredTypeAliases;
        } while ($added);

        return $json;
    }

    /**
     * @param mixed $items
     * @return list<array<string,mixed>>
     */
    private function normalizeItems(mixed $items): array
    {
        if (!is_array($items)) {
            return [];
        }

        $ret = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            /** @var array<string,mixed> $item */
            $ret[] = $item;
        }

        return $ret;
    }

    /**
     * @param list<array<string,mixed>> $items
     * @return array<string,array<string,mixed>>
     */
    private function mapByName(array $items): array
    {
        $ret = [];
        foreach ($items as $item) {
            if (!isset($item['name']) || !is_string($item['name'])) {
                continue;
            }
            $ret[$item['name']] = $item;
        }
        return $ret;
    }

    /**
     * @param array<string,mixed> $item
     */
    private function detectTopLevelType(array $item): ?string
    {
        if (array_key_exists('properties', $item)) {
            return 'structures';
        }
        if (array_key_exists('values', $item)) {
            return 'enumerations';
        }
        if (array_key_exists('type', $item)) {
            return 'typeAliases';
        }

        return null;
    }

    /**
     * @param array<string,mixed> $json
     * @return string[]
     */
    private function collectReferences(array $json): array
    {
        $ret = [];

        foreach (($json['structures'] ?? []) as $structure) {
            foreach (($structure['properties'] ?? []) as $property) {
                $this->collectReferencesFromType($property['type'] ?? null, $ret);
            }
            foreach (($structure['extends'] ?? []) as $extendingType) {
                $this->collectReferencesFromType($extendingType, $ret);
            }
            foreach (($structure['mixins'] ?? []) as $mixinType) {
                $this->collectReferencesFromType($mixinType, $ret);
            }
        }

        foreach (($json['enumerations'] ?? []) as $enumeration) {
            $this->collectReferencesFromType($enumeration['type'] ?? null, $ret);
        }

        foreach (($json['typeAliases'] ?? []) as $typeAlias) {
            $this->collectReferencesFromType($typeAlias['type'] ?? null, $ret);
        }

        foreach (($json['requests'] ?? []) as $request) {
            foreach (['result', 'partialResult', 'params', 'registrationOptions', 'errorData'] as $field) {
                $this->collectReferencesFromType($request[$field] ?? null, $ret);
            }
        }

        foreach (($json['notifications'] ?? []) as $notification) {
            foreach (['params', 'registrationOptions'] as $field) {
                $this->collectReferencesFromType($notification[$field] ?? null, $ret);
            }
        }

        return array_keys($ret);
    }

    /**
     * @param array<string,mixed>|null $type
     * @param array<string,true> $references
     */
    private function collectReferencesFromType(?array $type, array &$references): void
    {
        if ($type === null) {
            return;
        }

        if (($type['kind'] ?? null) === 'reference' && isset($type['name']) && is_string($type['name'])) {
            $references[$type['name']] = true;
        }

        foreach (['element', 'key', 'value'] as $field) {
            if (isset($type[$field]) && is_array($type[$field])) {
                $this->collectReferencesFromType($type[$field], $references);
            }
        }

        if (isset($type['items']) && is_array($type['items'])) {
            foreach ($type['items'] as $item) {
                if (is_array($item)) {
                    $this->collectReferencesFromType($item, $references);
                }
            }
        }

        if (($type['kind'] ?? null) === 'literal' && isset($type['value']) && is_array($type['value'])) {
            $value = $type['value'];
            if (isset($value['properties']) && is_array($value['properties'])) {
                foreach ($value['properties'] as $property) {
                    if (!is_array($property)) {
                        continue;
                    }
                    if (!isset($property['type']) || !is_array($property['type'])) {
                        continue;
                    }
                    $this->collectReferencesFromType($property['type'], $references);
                }
            }
        }
    }
}
