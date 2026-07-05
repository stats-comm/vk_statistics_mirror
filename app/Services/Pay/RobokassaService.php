<?php

namespace App\Services;

class RobokassaService
{
    protected string $merchantLogin;

    protected string $pass1;

    protected string $pass2;

    protected bool $testMode;

    protected string $resultUrl;

    protected string $successUrl;

    protected string $failUrl;

    public function __construct()
    {
        $this->merchantLogin = config('robokassa.merchant_login');
        $this->pass1 = config('robokassa.pass1');
        $this->pass2 = config('robokassa.pass2');
        $this->testMode = config('robokassa.test_mode', false);
        $this->resultUrl = route('robokassa.result');
        $this->successUrl = route('robokassa.success');
        $this->failUrl = route('robokassa.fail');
    }

    public function generateSignature() {

    }

    public function verifyResult() {
        
    }

    public function verifySuccess() {

    }

    public function paymentUrl() {

    }

    public function parseNotification() {

    }
    
}
