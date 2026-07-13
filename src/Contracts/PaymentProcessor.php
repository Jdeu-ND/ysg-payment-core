<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\Contracts;

use Ysg\PaymentCore\DTOs\PaymentRequest;
use Ysg\PaymentCore\Responses\PaymentResponse;

interface PaymentProcessor
{
    public function initiatePayment(PaymentRequest $request): PaymentResponse;
}