<?php

declare(strict_types=1);

namespace Componenta\Arrayable\Tests;

use Componenta\Arrayable\Arrayable;
use ReflectionMethod;

it('requires a public instance method returning an array without mandatory arguments', function (): void {
    $method = new ReflectionMethod(Arrayable::class, 'toArray');

    expect($method->isPublic())->toBeTrue()
        ->and($method->isStatic())->toBeFalse()
        ->and($method->getNumberOfRequiredParameters())->toBe(0)
        ->and((string) $method->getReturnType())->toBe('array');
});

it('defines an object to array conversion contract', function (): void {
    $value = new class implements Arrayable {
        /** @return array{id: int} */
        public function toArray(): array
        {
            return ['id' => 1];
        }
    };

    expect($value->toArray())->toBe(['id' => 1]);
});
