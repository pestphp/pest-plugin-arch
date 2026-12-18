<?php

declare(strict_types=1);

namespace Pest\Arch\Factories;

use Pest\Arch\Layer;
use Pest\Arch\Objects\VendorObjectDescription;
use Pest\Arch\Options\LayerOptions;
use Pest\Arch\Repositories\ObjectsRepository;
use PHPUnit\Architecture\Asserts\Dependencies\Elements\ObjectUses;
use PHPUnit\Architecture\Elements\ObjectDescription;
use PHPUnit\Architecture\Enums\ObjectType;
use ReflectionClass;

/**
 * @internal
 */
final class LayerFactory
{
    /**
     * Creates a new Layer Factory instance.
     */
    public function __construct(
        private readonly ObjectsRepository $objectsStorage,
    ) {
        // ...
    }

    /**
     * Make a new Layer using the given name.
     */
    public function make(LayerOptions $options, string $name, bool $onlyUserDefinedUses = true, bool $resolveInternalClasses = false): Layer
    {
        $descriptions = $this->objectsStorage->allByNamespace($name, $onlyUserDefinedUses);

        if ($descriptions === [] && $resolveInternalClasses) {
            $internalClass = $this->internalClassDescription($name);

            if ($internalClass instanceof ObjectDescription) {
                $name = $internalClass->name;
                $descriptions = [$internalClass];
            }
        }

        $objects = array_map(function (ObjectDescription $object) use ($options): ObjectDescription {

            if ($object instanceof VendorObjectDescription) {
                return $object;
            }

            if ($options->exclude === []) {
                return $object;
            }

            $object = clone $object;

            /** @var \ArrayIterator<int, string> $uses */
            $uses = $object->uses->getIterator();

            $object->uses = new ObjectUses(array_values(
                array_filter(iterator_to_array($uses), function (string $use) use ($options): bool {
                    foreach ($options->exclude as $exclude) {
                        if (str_starts_with($use, $exclude)) {
                            return false;
                        }
                    }

                    return true;
                }))
            );

            return $object;
        }, $descriptions);

        $layer = str_contains($name, '*')
            ? Layer::fromBase($objects)->leaveByNameRegex('/'.strtr(preg_quote($name, '/'), ['\\*' => '[^\\\\]+']).'/')
            : Layer::fromBase($objects)->leaveByNameStart($name);

        foreach ($options->exclude as $exclude) {
            $layer = $layer->excludeByNameStart($exclude);
        }

        foreach ($options->excludeCallbacks as $callback) {
            $layer = $layer->exclude($callback);
        }

        return $layer;
    }

    /**
     * Describe an explicitly named internal PHP class or interface.
     */
    private function internalClassDescription(string $name): ?ObjectDescription
    {
        if (! class_exists($name, false) && ! interface_exists($name, false)) {
            return null;
        }

        $reflection = new ReflectionClass($name);

        if (! $reflection->isInternal() || strcasecmp($reflection->getName(), ltrim($name, '\\')) !== 0) {
            return null;
        }

        $description = new ObjectDescription;
        $description->name = $reflection->getName();
        $description->reflectionClass = $reflection;
        $description->path = '';
        $description->stmts = [];
        $description->uses = new ObjectUses([]);
        $description->type = match (true) {
            $reflection->isEnum() => ObjectType::_ENUM,
            $reflection->isInterface() => ObjectType::_INTERFACE,
            default => ObjectType::_CLASS,
        };

        return $description;
    }
}
