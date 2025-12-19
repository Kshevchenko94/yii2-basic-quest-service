<?php

namespace app\services\slot;

use app\enums\slot\OrderStateEnum;
use app\models\Quest;
use app\models\QuestSlots;
use app\services\interfaces\slot\SlotServiceInterface;
use DateMalformedStringException;
use DateTimeImmutable;
use yii\web\NotFoundHttpException;

class SlotService implements SlotServiceInterface
{
    /**
     * @param int $questId
     * @param string $date
     * @return array
     * @throws NotFoundHttpException|DateMalformedStringException
     */
    public function getSlotsByQuestAndDate(int $questId, string $date): array
    {
        $quest = Quest::findOne($questId);

        if (!$quest) {
            throw new NotFoundHttpException('Квест не найден');
        }

        $slots = QuestSlots::find()
            ->where(['quest_id' => $questId])
            ->andWhere(['date' => $date])
            ->andWhere(['order_state' => OrderStateEnum::PAID])
            ->orderBy(['time' => SORT_ASC])
            ->all();

        $availableSlots = $this->generateAvailableSlots($quest, $date, $slots);

        return [$slots, ...$availableSlots];
    }

    /**
     * @param Quest $quest
     * @param string $date
     * @param array $existingSlots
     * @return array
     * @throws DateMalformedStringException
     */
    private function generateAvailableSlots(
        Quest $quest,
        string $date,
        array $existingSlots
    ): array
    {
        $slots = [];
        $start = new DateTimeImmutable($date . ' ' . $quest->work_hours_from);
        $end = new DateTimeImmutable($date . ' ' . $quest->work_hours_to);

        if ($quest->is_night_schedule && $end < $start) {
            $end = $end->modify('+1 day');
        }

        $current = clone $start;
        $duration = $quest->quest_duration;

        while ($current < $end) {
            $slotTime = $current->format('H:i:s');
            $existingSlot = null;
            foreach ($existingSlots as $existing) {
                if ($existing->time === $slotTime) {
                    $existingSlot = $existing;
                    break;
                }
            }


            if (!$existingSlot) {
                $slot = new QuestSlots();
                $slot->quest_id = $quest->id;
                $slot->date = $date;
                $slot->time = $slotTime;
                $slot->order_state = OrderStateEnum::CREATED;
                $slots[] = $slot;
            }

            $current = $current->modify('+' . $duration . ' minutes');
        }

        return $slots;
    }
}
