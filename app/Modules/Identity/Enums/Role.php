<?php

namespace App\Modules\Identity\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Verifier = 'verifier';
    case ListingModerator = 'listing_moderator';
    case Support = 'support';
    case Finance = 'finance';
    case Analyst = 'analyst';

    case OrgOwner = 'org_owner';
    case OrgManager = 'org_manager';
    case OrgStaff = 'org_staff';

    case InstAdmin = 'inst_admin';
    case InstOfficer = 'inst_officer';
    case InstModerator = 'inst_moderator';
    case InstAnalyst = 'inst_analyst';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super administrator',
            self::Verifier => 'Verification officer',
            self::ListingModerator => 'Listing moderator',
            self::Support => 'Support agent',
            self::Finance => 'Finance administrator',
            self::Analyst => 'Analyst (read only)',
            self::OrgOwner => 'Owner',
            self::OrgManager => 'Manager',
            self::OrgStaff => 'Staff',
            self::InstAdmin => 'Administrator',
            self::InstOfficer => 'Accommodation officer',
            self::InstModerator => 'Moderator',
            self::InstAnalyst => 'Analyst (read only)',
        };
    }

    /**
     * Where the role applies. Null means the whole platform.
     */
    public function workspaceType(): ?WorkspaceType
    {
        return match (true) {
            str_starts_with($this->value, 'org_') => WorkspaceType::Organisation,
            str_starts_with($this->value, 'inst_') => WorkspaceType::Institution,
            default => null,
        };
    }

    /**
     * Every workspace, and the platform, must always keep one of these.
     */
    public function isLead(): bool
    {
        return in_array($this, [self::SuperAdmin, self::OrgOwner, self::InstAdmin], true);
    }

    /**
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin => [
                Permission::UsersView, Permission::UsersSuspend, Permission::PlatformRolesManage, Permission::AuditView,
            ],
            self::Support => [Permission::UsersView, Permission::UsersSuspend],
            self::Verifier, self::ListingModerator, self::Finance => [Permission::UsersView],
            self::Analyst => [],

            self::OrgOwner => [Permission::OrganisationView, Permission::OrganisationStaffManage],
            self::OrgManager, self::OrgStaff => [Permission::OrganisationView],

            self::InstAdmin => [Permission::InstitutionView, Permission::InstitutionStaffManage],
            self::InstOfficer, self::InstModerator, self::InstAnalyst => [Permission::InstitutionView],
        };
    }

    /**
     * @return array<string, string>
     */
    public static function optionsFor(?WorkspaceType $type): array
    {
        $options = [];

        foreach (self::cases() as $role) {
            if ($role->workspaceType() === $type) {
                $options[$role->value] = $role->label();
            }
        }

        return $options;
    }
}
