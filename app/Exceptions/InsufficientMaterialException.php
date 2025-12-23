<?php

namespace App\Exceptions;

use Exception;

class InsufficientMaterialException extends Exception
{
    /**
     * @var array<int, array{material_name:string,required:string|float,available:string|float}>
     */
    protected array $details;

    /**
     * @param string $message
     * @param array<int, array{material_name:string,required:string|float,available:string|float}> $details
     */
    public function __construct(string $message, array $details = [])
    {
        parent::__construct($message);
        $this->details = $details;
    }

    /**
     * Get per-material insufficiency details.
     *
     * @return array<int, array{material_name:string,required:string|float,available:string|float}>
     */
    public function getDetails(): array
    {
        return $this->details;
    }
}


