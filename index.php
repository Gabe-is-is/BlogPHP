<?php

require_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '\src\config\Routes.php';

require_once __DIR__ . '\src\bootstrap\App.php';

use src\Bootstrap\App;

(new App())->execute();
