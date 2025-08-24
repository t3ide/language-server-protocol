<?php

declare(strict_types=1);

use T3IDE\LanguageServerProtocolGenerator\Generator\EnumGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\StructureGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\TypeAliasGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\VersionGenerator;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\LspJsonLoader;

require_once __DIR__ . '/../vendor/autoload.php';

$json = new LspJsonLoader()->getContents();

$versionGenerator = new VersionGenerator();
$enumerationGenerator = new EnumGenerator();
$structureGenerator = new StructureGenerator();
$typeAliasGenerator = new TypeAliasGenerator();

$versionGenerator->load($json);
$enumerationGenerator->load($json);
$structureGenerator->load($json);
$typeAliasGenerator->load($json);

$versionGenerator->writeContentToFile();

foreach (GeneratorConfig::getStructures() as $structure) {
    if (str_starts_with($structure->name, '_')) {
        continue;
    }
    $structureGenerator->writeContentToFile($structure);
}
foreach (GeneratorConfig::getEnumerations() as $enumeration) {
    $enumerationGenerator->writeContentToFile($enumeration);
}
