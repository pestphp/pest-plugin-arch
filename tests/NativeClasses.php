<?php

use PHPUnit\Framework\AssertionFailedError;
use Random\IntervalBoundary;
use Tests\Fixtures\Misc\UsesInternalClasses;
use Tests\Fixtures\Support\Collection;

it('detects usage of an explicitly forbidden internal class', function () {
    expect(fn () => expect(UsesInternalClasses::class)
        ->not->toUse(PDO::class))
        ->toThrow(AssertionFailedError::class, 'not to use');
});

it('detects forbidden internal class usage in a target', function () {
    expect(fn () => expect(ArrayObject::class)
        ->not->toBeUsedIn(UsesInternalClasses::class))
        ->toThrow(AssertionFailedError::class, 'not to be used');
});

it('detects forbidden internal class usage globally', function () {
    expect(fn () => expect(PDO::class)
        ->not->toBeUsed())
        ->toThrow(AssertionFailedError::class, 'not to be used');
});

it('allows an internal class that is not used', function () {
    expect(UsesInternalClasses::class)
        ->not->toUse(DateTimeImmutable::class);
});

it('still ignores native dependencies in general dependency checks', function () {
    expect(UsesInternalClasses::class)
        ->toUseNothing();
});

it('supports positive expectations for internal classes', function () {
    expect(UsesInternalClasses::class)
        ->toUse(PDO::class);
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
