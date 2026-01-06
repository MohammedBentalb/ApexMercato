<?php

namespace Core\Render;

class View {
    public static function render(string $path, array $options = []){
        extract($options);
        require_once "./src/views/" . $path;
    }
}