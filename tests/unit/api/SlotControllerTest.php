<?php

namespace tests\unit\api;

use app\controllers\api\v1\SlotController;
use app\enums\slot\OrderStateEnum;
use app\exceptions\ValidationException;
use app\services\interfaces\slot\SlotServiceInterface;
use Codeception\Test\Unit;
use tests\unit\fixtures\QuestFixture;

class SlotControllerTest extends Unit
{
    public function _fixtures(): array
    {
        return [
            'quests' => QuestFixture::class,
        ];
    }

    /**
     * @throws ValidationException
     */
    public function testViewSlotsForQuestSuccess(): void
    {
        $questId = 1;
        $date = '2025-12-01';
        $fakeSlots = [
            [
                'questId' => $questId,
                'date' => $date,
                'time' => '09:00:00',
                'order_state' => OrderStateEnum::CREATED,
            ],
            [
                'questId' => $questId,
                'date' => $date,
                'time' => '10:00:00',
                'order_state' => OrderStateEnum::CREATED,
            ],
            [
                'questId' => $questId,
                'date' => $date,
                'time' => '11:00:00',
                'order_state' => OrderStateEnum::CREATED,
            ],
        ];
        $mockService = $this->createMock(SlotServiceInterface::class);
        $mockService
            ->expects($this->once())
            ->method('getSlotsByQuestAndDate')
            ->with($questId, $date)
            ->willReturn($fakeSlots);
        $controller = new SlotController('slot', null, $mockService);
        $response = $controller->actionView($questId, $date);
        $this->assertIsArray($response->getModels());
        $this->assertEquals($fakeSlots, $response->getModels());
    }
}
