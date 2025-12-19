<?php

namespace app\enums\slot;

enum OrderStateEnum: string
{
    case CREATED = 'created';
    case CANCELLED = 'cancelled';
    case PAID = 'paid';
}
