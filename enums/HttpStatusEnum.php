<?php

namespace app\enums;

enum HttpStatusEnum: int
{
    case OK = 200;
    case CREATED = 201;
    case NOT_FOUND = 404;
    case UNPROCESSABLE_ENTITY = 422;
    case INTERNAL_SERVER_ERROR = 500;
}
