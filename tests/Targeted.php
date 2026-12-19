<?php

use Pest\Arch\Expectations\Targeted;
use Tests\Fixtures\Controllers\ProductController;
use Tests\Fixtures\Misc\IgnoredOnLine;
use Tests\Fixtures\Misc\IgnoredOnNextLine;

it('reports the declaration line when no line is found', function () {
    expect(fn () => Targeted::make(expect(ProductController::class), fn (): bool => false, 'to have a line', fn (string $path): int => 0))
        ->toThrowArchitectureViolation(
            "Expecting 'tests/Fixtures/Controllers/ProductController.php' to have a line.",
            'tests/Fixtures/Controllers/ProductController.php',
            9,
        );
});

it('ignores a violation without a line', function (string $target) {
    Targeted::make(expect($target), fn (): bool => false, 'to have a line', fn (string $path): int => 0);
})->with([
    'next-line comment' => IgnoredOnNextLine::class,
    'line comment' => IgnoredOnLine::class,
]);
