<?php

namespace App\Services;

use SplObserver;
use SplSubject;

abstract class BaseService implements SplObserver
{

public function update(SplSubject $subject): void
    {
        $this->handle($subject);
    }

    abstract public function handle(SplSubject $subject): void;
    
}