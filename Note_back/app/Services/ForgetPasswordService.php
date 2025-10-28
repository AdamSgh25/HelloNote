<?php

namespace App\Services;

class ForgetPasswordService
{
    public function generateRandomPassword($length = 10,$email){
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return [
            'email'=>$email,
            'password'=>$password
        ];
    }
}
