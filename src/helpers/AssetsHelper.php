<?php

namespace src\Helpers;

use src\Config\App;

class AssetsHelper {
    public static function loadAsset(string $path) {
        return App::BASE_ASSETS . $path;
    }
}