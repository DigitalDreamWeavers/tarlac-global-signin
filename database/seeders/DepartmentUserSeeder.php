<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\Department;
use App\Enums\UserRole;

class DepartmentUserSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            Department::IT->value => 'pgoIT',
            Department::RECEIVING->value => 'pgoReceiving',
            Department::BARANGAY_AFFAIRS->value => 'pgoBarangayAffairs',
            Department::FINANCIAL_ASSISTANCE->value => 'pgoFinancialAssistance',
            Department::USE_OF_FACILITIES->value => 'pgoUseOfFacilities',
            Department::APPOINTMENT_MEETING->value => 'pgoAppointmentMeeting',
            Department::USE_OF_VEHICLE->value => 'pgoUseOfVehicle',
            Department::OTHER_REQUEST->value => 'pgoOtherRequest',
        ];

        foreach ($departments as $deptValue => $prefix) {
            User::updateOrCreate(
                ['email' => strtolower($prefix) . '@gmail.com'],
                [
                    'first_name' => 'PGO',
                    'last_name' => $deptValue,
                    'office' => 'pgo',
                    'role' => UserRole::ADMIN,
                    'department' => $deptValue,
                    'password' => Hash::make('123456'),
                    'status' => 'active',
                    'employee_id' => 'EMP-' . strtoupper(str_replace(' ', '', $deptValue)),
                    'position' => $deptValue . ' Head',
                ]
            );
        }
    }
}
