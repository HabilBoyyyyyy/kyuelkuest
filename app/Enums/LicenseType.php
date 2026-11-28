<?php

declare(strict_types=1);

namespace App\Enums;

enum LicenseType: string
{
    case OriginalSynthetic = 'original_synthetic';
    case Cc0 = 'cc0';
    case Mit = 'mit';
    case CcBy4 = 'cc_by_4';
}
