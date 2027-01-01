<?php

namespace App\Modules\Identity\Enums;

/**
 * Each milestone adds the permissions its features need.
 * See docs/PERMISSIONS_MATRIX.md.
 */
enum Permission: string
{
    case UsersView = 'users.view';
    case UsersSuspend = 'users.suspend';
    case PlatformRolesManage = 'platform_roles.manage';
    case AuditView = 'audit.view';

    case OrganisationView = 'organisation.view';
    case OrganisationStaffManage = 'organisation.staff.manage';

    case InstitutionView = 'institution.view';
    case InstitutionStaffManage = 'institution.staff.manage';
}
