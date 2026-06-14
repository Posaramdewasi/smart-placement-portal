<?php

namespace App\Enums;

enum RoleType: string
{
    case SuperAdmin = 'super_admin';
    case PlacementOfficer = 'placement_officer';
    case Faculty = 'faculty';
    case Student = 'student';
    case CompanyHr = 'company_hr';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::PlacementOfficer => 'Placement Officer',
            self::Faculty => 'Faculty',
            self::Student => 'Student',
            self::CompanyHr => 'Company HR',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
