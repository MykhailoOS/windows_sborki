<?php
declare(strict_types=1);

use App\Core\App;

session_start();

require __DIR__.'/app/bootstrap.php';

App::run();
