# YSG Payment Core

Core payment abstractions and contracts for Laravel payment integrations.

## Features

- Provider-agnostic payment contracts
- Immutable DTOs
- Shared payment responses
- Shared exceptions
- SOLID architecture
- Designed for extension

## Requirements

- PHP 8.3+
- Laravel 11+

## Installation

composer require ysg/payment-core

## Purpose

This package contains the shared abstractions used by payment provider implementations.

It intentionally contains no provider-specific code.

Provider packages (such as ysg/laravel-mpesa) implement the contracts defined here.

## Included

- PaymentProcessor contract
- PaymentRequest
- PaymentResponse
- Money
- Payer
- AccessToken
- Shared payment exceptions

## License

MIT
