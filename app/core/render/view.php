<?php

namespace Core\Render;

use Core\Services\AuthentificationService;

class View {
    public function __construct(private AuthentificationService $authService) {}
    public function render(string $path, array $options = []){
        $foundUser = $this->authService->getUser();
        $options["authenticated"] = $foundUser !== null;
        $foundUser ? $options["role"] = $foundUser->getRole() : null;
        extract($options);
        require_once "./src/views/" . $path;
    }
}