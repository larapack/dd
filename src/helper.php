<?php

if (!function_exists('dd')) {
    /**
     * Dump the given variables and end the script.
     *
     * Symfony VarDumper 4.1+ ships its own `dd()`, which is used when available.
     *
     * @param mixed ...$vars
     */
    function dd(...$vars)
    {
        foreach ($vars as $var) {
            dump($var);
        }

        exit(1);
    }
}

if (!function_exists('d')) {
    /**
     * Dump the given variables and keep the script running.
     *
     * @param mixed ...$vars
     */
    function d(...$vars)
    {
        foreach ($vars as $var) {
            dump($var);
        }
    }
}
