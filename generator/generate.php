<?php

declare(strict_types=1);

use T3IDE\LanguageServerProtocolGenerator\Generator\EnumGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\GeneratorInterface;
use T3IDE\LanguageServerProtocolGenerator\Generator\NotificationGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\RequestGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\StructureGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\TypeAliasGenerator;
use T3IDE\LanguageServerProtocolGenerator\Generator\VersionGenerator;
use T3IDE\LanguageServerProtocolGenerator\LspJsonLoader;

require_once __DIR__ . '/../vendor/autoload.php';

/** @var GeneratorInterface[] $generators */
$generators = [
    new VersionGenerator(),
    new EnumGenerator(),
    new StructureGenerator(),
    new TypeAliasGenerator(),
    new RequestGenerator(),
    new NotificationGenerator(),
];

$json = (new LspJsonLoader())->getContents();

array_walk($generators, fn(GeneratorInterface $generator) => $generator->load($json));
array_walk($generators, fn(GeneratorInterface $generator) => $generator->writeContentToFiles());
