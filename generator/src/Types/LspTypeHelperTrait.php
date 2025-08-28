<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

use Nette\PhpGenerator\Literal;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspType;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;

trait LspTypeHelperTrait
{
    protected TypeFactory $typeFactory;

    protected function lspTypeToPhpTypeOrNull(?LspType $type): ?Literal
    {
        if (!$type) {
            return null;
        }
        $mapped = $this->typeFactory->mapType($type);
        $phpType = $mapped->getPhpType();
        $phpType = preg_replace_callback(
            '/\\\\' . preg_quote(GeneratorConfig::NAMESPACE, '/') . '\\\\[a-z0-9\\\\]+/i',
            function ($match) {
                return $match[0] . '::class';
            },
            $phpType
        );
        if (!$phpType) {
            return null;
        }
        return $this->classStringToLiteral($phpType);
    }

    protected function classStringToLiteral(string $input): Literal
    {
        // Teile nach "::class" auf und baue die Stücke zusammen
        $pattern = '/(\\\\[A-Za-z0-9_\\\\]+::class)/';
        $parts = preg_split($pattern, $input, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $exprParts = [];
        foreach ($parts ?: [] as $part) {
            if (preg_match($pattern, $part)) {
                // ist ein Klassen-Token, also ohne Quotes übernehmen
                $exprParts[] = $part;
            } else {
                // ist normaler String, muss gequotet werden
                $exprParts[] = var_export($part, true);
            }
        }

        return new Literal(implode(' . ', $exprParts));
    }
}
