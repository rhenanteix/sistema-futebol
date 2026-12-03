<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class FootballApiException extends RuntimeException 
{
    public function __construct(
        string $message,
        public readonly ?int $status = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $status ?? 0, $previous);
    }

    public static function unavailable(?Throwable $previous = null): self
    {
        return new self('API de futebol indisponível no momento.', 503, $previous);
    }

    public static function fromStatus(int $status): self 
    {
        return match(true) {
            $status === 429 => new self('Limite de requisições da API atingido. Tente novamente em instantes.', 429),
            in_array($status, [401, 403]) => new self('Token inválido ou sem permissão para este recurso.', $status),
            $status === 404 => new self('Recurso não encontrado na API externa.', 404),
            default => new self('Erro inesperado na API externa (HTTP {$status}).', $status),

        };
    }
}