<?php

namespace app\Services\Api\Exceptions;

class StatusException
{
    public static function error(int $code, string $message)
    {
        throw new \Exception($message, $code);
    }
}
