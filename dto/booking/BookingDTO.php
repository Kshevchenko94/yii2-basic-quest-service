<?php

namespace app\dto\booking;

use app\models\User;

final readonly class BookingDTO
{
    public function __construct(
        public User $user,
        public int $questId,
        public string $date,
        public string $time,
    ) {}
}
