<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

interface GeneratorInterface
{
    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void;
    public function writeContentToFiles(): void;
}
