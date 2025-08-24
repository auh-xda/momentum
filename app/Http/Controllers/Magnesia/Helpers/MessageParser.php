<?php

namespace App\Http\Controllers\Magnesia\Helpers;

class MessageParser {

    private array $parsed;

    public function parse($message) : static
    {
        $this->parsed = $message;

        foreach ($message as $key => $value) {
            $this->set($key, $value);
        }

        return $this;
    }

    public function getParsed() : array
    {
        return $this->parsed;
    }

    private function set(string $key, $value) : void
    {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $this->set($key.".".$k, $v);
            }
        } else {
            $this->parsed[$key] = $value;
        }
    }

    public function value(string $key, array $ignore = [])
    {
        $nested = explode(".", $key);

        $p = $this->parsed;

        foreach ($nested as $n) {
            if (isset($p[$n])) {
                $p = $p[$n];
            } else {
                return 'n/a';
            }
        }

        foreach ($ignore as $keyToIgnore) {
            unset($p[$keyToIgnore]);
        }

        return $p;
    }
}
