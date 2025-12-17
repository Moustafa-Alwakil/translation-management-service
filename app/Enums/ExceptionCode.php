<?php

declare(strict_types=1);

namespace App\Enums;

enum ExceptionCode: int
{
    /**
     * Important Note:
     * Each exception code is a 7-digit number.
     * The first three digits represent the HTTP status code.
     * The last four digits indicate the sequential (ordinal) number assigned to that specific exception.
     */
    case UNAUTHENTICATED = 4010001;
    case ALREADY_AUTHENTICATED = 4000001;
    case UNAUTHORIZED = 4030001;
    case ROUTE_NOT_FOUND = 4040001;
    case MODEL_NOT_FOUND = 4040002;
}
