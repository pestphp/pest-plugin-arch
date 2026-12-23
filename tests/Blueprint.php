<?php

use Pest\Arch\Blueprint;
use Pest\Arch\Collections\Dependencies;
use Pest\Arch\Exceptions\ArchExpectationFailedException;
use Pest\Arch\Factories\LayerFactory;
use Pest\Arch\Options\LayerOptions;
use Pest\Arch\Repositories\ObjectsRepository;
use Pest\Arch\SingleArchExpectation;
use Pest\Arch\ValueObjects\Targets;
use Pest\Arch\ValueObjects\Violation;
use Tests\Fixtures\Models\Product;

it('locates a violation when the file disappears after being scanned', function () {
    $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.uniqid('pest-arch-', true);
    $file = $directory.DIRECTORY_SEPARATOR.'Product.php';

    mkdir($directory);
    copy(__DIR__.'/Fixtures/Models/Product.php', $file);

    $repository = new ObjectsRepository(['Tests\Fixtures\Models' => [$directory]]);
    $repository->allByNamespace(Product::class);

    unlink($file);
    rmdir($directory);

    $expectation = expect(Product::class);
    $options = LayerOptions::fromExpectation(SingleArchExpectation::fromExpectation($expectation, fn () => null));
    $blueprint = new Blueprint(
        new LayerFactory($repository),
        Targets::fromExpectation($expectation),
        Dependencies::fromExpectationInput([]),
    );

    expect(fn () => $blueprint->expectToOnlyUse(
        $options,
        fn (string $value, string $dependOn, string $use, ?Violation $violation) => throw new ArchExpectationFailedException($violation, $use),
    ))->toThrowArchitectureViolation('Tests\Fixtures\Contracts\Models\Barable', '/Product.php', 7);
});
