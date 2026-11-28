<?php

declare(strict_types=1);

namespace App\Enums;

enum GameType: string
{
    case Detective = 'detective';
    case Timed = 'timed';
    case Boss = 'boss';
}
