<?php

namespace App\Enums;

enum FileDeletionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
