<?php

namespace src\Helpers;

class AssetsHelper {
    public static function loadAsset(string $path) {
        return BASE_ASSETS . $path;
    }
}