<?php

use Fixtures\UsesInternalClasses;
use PHPUnit\Framework\AssertionFailedError;
use Random\IntervalBoundary;
use Tests\Fixtures\Support\Collection;

$pdoNames = [PDO::class, 'pdo', '\PDO'];

it('detects usage of an explicitly forbidden internal class', function (string $class) {
    expect(fn () => expect(UsesInternalClasses::class)
        ->not->toUse($class))
        ->toThrow(AssertionFailedError::class, "not to use '$class'.");
})->with($pdoNames);

it('detects forbidden internal class usage in a target', function (string $class) {
    expect(fn () => expect($class)
        ->not->toBeUsedIn(UsesInternalClasses::class))
        ->toThrow(AssertionFailedError::class, "not to be used in 'Fixtures\UsesInternalClasses'.");
})->with([...$pdoNames, ArrayObject::class]);

it('detects forbidden internal class usage globally', function (string $class) {
    expect(fn () => expect($class)->not->toBeUsed())->toThrowArchitectureViolation(
        "Expecting 'PDO' not to be used on 'Fixtures\UsesInternalClasses'.",
        'fixtures/UsesInternalClasses.php',
        6
    );
})->with($pdoNames);

it('allows an internal class that is not used', function () {
    expect(UsesInternalClasses::class)
        ->not->toUse(DateTimeImmutable::class);
});

it('still ignores native dependencies in general dependency checks', function () {
    expect(UsesInternalClasses::class)
        ->toUseNothing();
});

it('supports positive expectations for internal classes', function (string $class) {
    expect(UsesInternalClasses::class)
        ->toUse($class);

    expect($class)->toBeUsedIn(UsesInternalClasses::class);
})->with($pdoNames);

it('does not resolve aliases of internal classes', function () {
    class_alias(PDO::class, 'PdoAlias');

    expect(UsesInternalClasses::class)->not->toUse('PdoAlias');
});

it('detects usage of an explicitly forbidden internal interface', function () {
    expect(fn () => expect(Collection::class)
        ->not->toUse(Countable::class))
        ->toThrow(AssertionFailedError::class, 'not to use');
});

it('respects ignored internal dependencies', function () {
    expect(UsesInternalClasses::class)
        ->not->toUse(PDO::class)
        ->ignoring(PDO::class);
});

it('supports positive expectations for internal enums', function () {
    expect(UsesInternalClasses::class)
        ->toUse(IntervalBoundary::class);
});

it('detects usage of an explicitly forbidden internal enum', function () {
    expect(fn () => expect(UsesInternalClasses::class)
        ->not->toUse(IntervalBoundary::class))
        ->toThrow(AssertionFailedError::class, 'not to use');
});
