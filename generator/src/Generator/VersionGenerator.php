<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\PhpFile;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;

class VersionGenerator implements GeneratorInterface
{
    public function __construct()
    {
        if (!file_exists(GeneratorConfig::PATH_PROTOCOL)) {
            mkdir(GeneratorConfig::PATH_PROTOCOL, 0o777, true);
        }
    }
    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void
    {
        GeneratorConfig::setSince($json['metaData']['version']);
    }

    public function writeContentToFiles(): void
    {
        file_put_contents(
            rtrim(GeneratorConfig::PATH_PROTOCOL, '/') . '/Version.php',
            $this->generate()
        );
    }

    private function generate(): string
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(GeneratorConfig::NAMESPACE);
        $class = $namespace->addClass('Version');

        $class->addConstant('VERSION', GeneratorConfig::getSince());
        $class->addConstant('RELEASE', GeneratorConfig::getTagName());
        $class->addConstant('COMMIT', GeneratorConfig::getCommit());

        return (string)$file;
    }
}
