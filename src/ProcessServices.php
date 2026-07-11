<?php

namespace App;

use SplObjectStorage;
use SplObserver;
use SplSubject;

final class ProcessServices implements SplSubject
{

    public SplObjectStorage $observers;
 private static $instance;
    private function __construct()
    {
        $this->observers = new SplObjectStorage;
    }

    public function attach(SplObserver $observer): void
    {
        $this->observers->offsetSet($observer);
    }
    public function detach(SplObserver $observer): void
    {
        $this->observers->offsetUnset($observer);
    }
    public function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
    public static function getInstance(): self
    {
        if(self::$instance === null) {
            self::$instance = new self;
        }
        return self::$instance;
    }
}