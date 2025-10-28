<?php

namespace App\Services;
use App\Mail\PasswordMail;
use Illuminate\Support\Facades\Mail;
class EmailService
{
    protected $forgetpasswser;

    public function __construct(ForgetPasswordService $forgetpasswser){
        $this->forgetpasswser=$forgetpasswser;
    }
    public function sendemail($email){
        $data=$this->forgetpasswser->generateRandomPassword(11,$email);
        Mail::to($data['email'])->send(new PasswordMail($data['password']));
        return $data['password'];
    }
}
