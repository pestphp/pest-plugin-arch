<?php

namespace Tests\Fixtures\Misc;

use ArrayObject;
use PDO;
use Random\IntervalBoundary;

class UsesInternalClasses
{
    /**
     * @return list<object>
     */
    public function dependencies(): array
    {
        return [
            new PDO('sqlite::memory:'),
            new ArrayObject([]),
        ];
    }

    public function boundary(IntervalBoundary $boundary): IntervalBoundary
    {
        return $boundary;
    }
}
