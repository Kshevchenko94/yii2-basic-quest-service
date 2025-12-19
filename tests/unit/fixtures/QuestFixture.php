<?php

namespace tests\unit\fixtures;

use yii\test\ActiveFixture;

class QuestFixture extends ActiveFixture
{
    public $modelClass = 'app\models\Quest';
    public $dataFile = '@app/tests/_data/quest.php';
}
