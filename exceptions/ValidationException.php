<?php

namespace app\exceptions;

use Throwable;
use yii\web\HttpException;

final class ValidationException extends HttpException
{
    public function __construct($message = null, $code = 0, ?Throwable $previous = null)
    {
        parent::__construct(400, $message, $code, $previous);
    }
}
