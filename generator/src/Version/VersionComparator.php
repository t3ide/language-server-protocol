<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Version;

class VersionComparator
{
    /**
     * @param string[]|null $sinceTags
     */
    public function isAllowed(?string $since, ?array $sinceTags, string $maxVersion): bool
    {
        $target = $this->parseVersion($maxVersion);
        if ($target === null) {
            throw new \InvalidArgumentException(sprintf('Could not parse max version "%s"', $maxVersion));
        }

        $versions = [];
        if ($since) {
            $parsed = $this->parseVersion($since);
            if ($parsed !== null) {
                $versions[] = $parsed;
            }
        }

        foreach ($sinceTags ?? [] as $sinceTag) {
            $parsed = $this->parseVersion($sinceTag);
            if ($parsed !== null) {
                $versions[] = $parsed;
            }
        }

        if ($versions === []) {
            return true;
        }

        usort($versions, fn(string $a, string $b): int => version_compare($a, $b));
        $earliest = $versions[0];

        return version_compare($earliest, $target, '<=');
    }

    /**
     * @return non-empty-string|null
     */
    private function parseVersion(string $value): ?string
    {
        if (preg_match('/(\d+)\.(\d+)\.(\d+)/', $value, $matches) !== 1) {
            if (preg_match('/(\d+)\.(\d+)/', $value, $matches) !== 1) {
                return null;
            }
            return sprintf('%d.%d.0', (int)$matches[1], (int)$matches[2]);
        }

        return sprintf('%d.%d.%d', (int)$matches[1], (int)$matches[2], (int)$matches[3]);
    }
}
