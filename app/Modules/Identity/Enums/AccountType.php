<?php

namespace App\Modules\Identity\Enums;

/**
 * What someone registers as. It decides what is set up for them and grants
 * nothing afterwards: access comes from roles.
 */
enum AccountType: string
{
    case Student = 'student';
    case Landlord = 'landlord';

    /** Arrived through an invitation, and gets a role by accepting it. */
    case Staff = 'staff';
}
