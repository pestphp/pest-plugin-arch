<?php

use Pest\Arch\Factories\ObjectDescriptionFactory;
use Pest\Arch\Support\PhpCoreExpressions;
use PhpParser\Node\Name;

it('keeps only the nodes that locate a violation', function () {
    $object = ObjectDescriptionFactory::make(__DIR__.'/Fixtures/Misc/HasNativeFunctions.php');

    expect($object->name)->toBe('Tests\Fixtures\Misc\HasNativeFunctions')
        ->and($object->uses)->not->toBeEmpty()
        ->and($object->stmts)->not->toBeEmpty();

    foreach ($object->stmts as $node) {
        expect($node::class)->toBeIn([Name::class, Name\FullyQualified::class, ...PhpCoreExpressions::$ENABLED]);
    }
});
