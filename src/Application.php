<?php

declare(strict_types=1);

namespace App;

use Exception;

class Application
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function run(string $class)
    {
        $instance = $this->container->build($class);
        if (! method_exists($instance, 'handle')) {
            throw new Exception("Target [$class] does not have a handle method.");
        }

        return $instance->handle();
    }
}
