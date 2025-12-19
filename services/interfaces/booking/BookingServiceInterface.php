<?php

namespace app\services\interfaces\booking;

use app\models\QuestSlots;
use app\models\User;
use app\dto\booking\BookingDTO;

interface BookingServiceInterface
{
    public function createBooking(BookingDTO $bookingDTO): QuestSlots;
    public function getUserBookings(User $user): ?array;
    public function cancelBooking(User $user, int $slotId): bool;
}
