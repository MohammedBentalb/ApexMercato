<?php

namespace Core\Validation;

class AuthValidation {
    public function validateEmail(string $email): string | null{
        $email = trim($email);
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return null;
        }
        $pieces = explode('@', $email);
        $user = $pieces[0];
        $domain = strtolower($pieces[1]);
        return "$user@$domain";
    }

    public function validatePassword(string $password, ?string $hash = null): bool {
        if($hash) return password_verify($password, $hash);
        return trim($password);
    }
}