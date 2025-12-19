<?php

namespace app\exceptions;

use Throwable;
use yii\web\HttpException;

class ConflictException extends HttpException
{
    public function __construct($message = null, $code = 0, ?Throwable $previous = null)
    {
        parent::__construct(409, $message, $code, $previous);
    }
}
