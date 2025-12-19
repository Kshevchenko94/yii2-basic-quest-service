<?php

namespace app\services\interfaces\slot;

interface SlotServiceInterface
{
    /**
     * @param int $questId
     * @param string $date
     * @return array
     */
    public function getSlotsByQuestAndDate(int $questId, string $date): array;
}
