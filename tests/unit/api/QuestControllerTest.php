<?php

namespace unit\api;

use app\controllers\api\v1\QuestController;
use Codeception\Test\Unit;
use tests\unit\fixtures\QuestFixture;
use Yii;
use yii\web\NotFoundHttpException;

class QuestControllerTest extends Unit
{
    /** @var QuestController  */
    private QuestController $controller;

    /**
     * @return void
     */
    public function _before(): void
    {
        $this->controller = new QuestController('quest', Yii::$app);
    }

    /**
     * @return class-string[]
     */
    public function _fixtures(): array
    {
        return [
            'quests' => QuestFixture::class,
        ];
    }

    /**
     * @return void
     */
    public function testListQuestsSuccess(): void
    {
        $quests = $this->controller->actionList()->getModels();
        $this->assertCount(5, $quests);
        $this->assertEquals('Quest 1', $quests[0]->title);
        $this->assertEquals('Quest 2', $quests[1]->title);
        $this->assertEquals('Quest 3', $quests[2]->title);
        $this->assertEquals('Quest 4', $quests[3]->title);
        $this->assertEquals('Quest 5', $quests[4]->title);
    }

    /**
     * @return void
     * @throws NotFoundHttpException
     */
    public function testViewQuestsSuccess (): void
    {
        $quest = $this->controller->actionView(1);
        $this->assertCount(9, $quest);
        $this->assertEquals('Quest 1', $quest->title);
    }

    /**
     * @return void
     * @throws NotFoundHttpException
     */
    public function testViewQuestNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $quest = $this->controller->actionView(100);
        $this->assertEquals('Not Found', $quest['name']);
        $this->assertEquals('Квест не найден.', $quest['message']);
        $this->assertEquals(404, $quest['status']);
    }
}
