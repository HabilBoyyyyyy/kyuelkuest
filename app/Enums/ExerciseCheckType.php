<?php

declare(strict_types=1);

namespace App\Enums;

enum ExerciseCheckType: string
{
    case SelectResult = 'select_result';
    case DmlState = 'dml_state';
}
