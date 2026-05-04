<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tenantId = DB::table('tenants')->where('domain', 'local')->value('id');

        if (!$tenantId) {
            return;
        }

        $now = now();

        $fields = [
            // Student fields
            [
                'tenant_id'        => $tenantId,
                'name'             => 'emergency_contact',
                'label'            => 'Emergency Contact',
                'type'             => 'text',
                'category'         => 'student',
                'required'         => true,
                'sort_order'       => 1,
                'options'          => null,
                'placeholder'      => 'Parent/Guardian name and phone',
                'help_text'        => 'Enter emergency contact information for the student',
                'validation_rules' => json_encode(['max:255']),
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'medical_conditions',
                'label'            => 'Medical Conditions',
                'type'             => 'textarea',
                'category'         => 'student',
                'required'         => false,
                'sort_order'       => 2,
                'options'          => null,
                'placeholder'      => 'List any medical conditions or allergies',
                'help_text'        => 'Important medical information that staff should be aware of',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'grade_level',
                'label'            => 'Grade Level',
                'type'             => 'select',
                'category'         => 'student',
                'required'         => true,
                'sort_order'       => 3,
                'options'          => json_encode(['Kindergarten', '1st Grade', '2nd Grade', '3rd Grade', '4th Grade', '5th Grade', '6th Grade', '7th Grade', '8th Grade', '9th Grade', '10th Grade', '11th Grade', '12th Grade']),
                'placeholder'      => null,
                'help_text'        => 'Select the current grade level',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'bus_route',
                'label'            => 'Bus Route',
                'type'             => 'select',
                'category'         => 'student',
                'required'         => false,
                'sort_order'       => 4,
                'options'          => json_encode(['Route A', 'Route B', 'Route C', 'Route D', 'No Bus']),
                'placeholder'      => null,
                'help_text'        => 'Select the bus route if applicable',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // Staff fields
            [
                'tenant_id'        => $tenantId,
                'name'             => 'department',
                'label'            => 'Department',
                'type'             => 'select',
                'category'         => 'staff',
                'required'         => true,
                'sort_order'       => 1,
                'options'          => json_encode(['Administration', 'Teaching', 'Support Staff', 'Maintenance', 'IT', 'HR', 'Finance']),
                'placeholder'      => null,
                'help_text'        => 'Select the department where the staff member works',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'employee_id',
                'label'            => 'Employee ID',
                'type'             => 'text',
                'category'         => 'staff',
                'required'         => true,
                'sort_order'       => 2,
                'options'          => null,
                'placeholder'      => 'Enter employee identification number',
                'help_text'        => 'Unique employee identifier for payroll and records',
                'validation_rules' => json_encode(['max:50']),
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'hire_date',
                'label'            => 'Hire Date',
                'type'             => 'date',
                'category'         => 'staff',
                'required'         => true,
                'sort_order'       => 3,
                'options'          => null,
                'placeholder'      => null,
                'help_text'        => 'Date when the staff member was hired',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'certifications',
                'label'            => 'Certifications',
                'type'             => 'textarea',
                'category'         => 'staff',
                'required'         => false,
                'sort_order'       => 4,
                'options'          => null,
                'placeholder'      => 'List any relevant certifications or licenses',
                'help_text'        => 'Teaching certificates, professional licenses, etc.',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // General fields
            [
                'tenant_id'        => $tenantId,
                'name'             => 'address',
                'label'            => 'Address',
                'type'             => 'textarea',
                'category'         => 'general',
                'required'         => false,
                'sort_order'       => 1,
                'options'          => null,
                'placeholder'      => 'Street address, city, state, zip code',
                'help_text'        => 'Complete mailing address',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'date_of_birth',
                'label'            => 'Date of Birth',
                'type'             => 'date',
                'category'         => 'general',
                'required'         => false,
                'sort_order'       => 2,
                'options'          => null,
                'placeholder'      => null,
                'help_text'        => 'Date of birth for age verification',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'tenant_id'        => $tenantId,
                'name'             => 'emergency_phone',
                'label'            => 'Emergency Phone',
                'type'             => 'text',
                'category'         => 'general',
                'required'         => false,
                'sort_order'       => 3,
                'options'          => null,
                'placeholder'      => '(555) 123-4567',
                'help_text'        => 'Emergency contact phone number',
                'validation_rules' => null,
                'active'           => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];

        DB::table('dynamic_fields')->insertOrIgnore($fields);
    }

    public function down(): void
    {
        DB::table('dynamic_fields')->whereIn('name', [
            'emergency_contact',
            'medical_conditions',
            'grade_level',
            'bus_route',
            'department',
            'employee_id',
            'hire_date',
            'certifications',
            'address',
            'date_of_birth',
            'emergency_phone',
        ])->delete();
    }
};
