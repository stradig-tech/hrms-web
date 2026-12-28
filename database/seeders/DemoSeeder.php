<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeUser;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Models\Tl;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'Demo@12345';

    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $this->call(RoleSeeder::class);

        $passwordHash = Hash::make(self::DEMO_PASSWORD);

        // 1. Leave Types
        $annualLeave = LeaveType::updateOrCreate(
            ['name' => 'Annual Leave'],
            [
                'description'  => 'Paid annual vacation leave for planned time off and rest.',
                'days_allowed' => 14,
                'is_active'    => true,
            ]
        );

        $casualLeave = LeaveType::updateOrCreate(
            ['name' => 'Casual Leave'],
            [
                'description'  => 'Short-notice personal or family errands leave.',
                'days_allowed' => 10,
                'is_active'    => true,
            ]
        );

        $sickLeave = LeaveType::updateOrCreate(
            ['name' => 'Sick Leave'],
            [
                'description'  => 'Medical recovery, illness, and doctor appointments.',
                'days_allowed' => 10,
                'is_active'    => true,
            ]
        );

        // 2. Departments
        $engineering = Department::updateOrCreate(
            ['name' => 'Engineering'],
            ['description' => 'Software engineering, architecture, and platform delivery.', 'status' => 'active']
        );

        $product = Department::updateOrCreate(
            ['name' => 'Product & Design'],
            ['description' => 'Product management, UX research, and interface design.', 'status' => 'active']
        );

        $operations = Department::updateOrCreate(
            ['name' => 'People & Operations'],
            ['description' => 'Talent operations, workplace experience, and administration.', 'status' => 'active']
        );

        $qa = Department::updateOrCreate(
            ['name' => 'Quality Assurance'],
            ['description' => 'Test automation, release validation, and quality engineering.', 'status' => 'active']
        );

        // 3. Super Admin & HR Admin Accounts
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'         => 'Tanvir Ahmed',
                'position'     => 'Chief Executive Officer',
                'company_name' => 'Skills Hut Ltd',
                'phone'        => '01710000001',
                'password'     => $passwordHash,
                'role'         => 'super_admin',
            ]
        );
        $superAdmin->assignRole('Admin');

        $hrAdmin = HrAdmin::updateOrCreate(
            ['email' => 'hr@example.com'],
            [
                'name'     => 'Nusrat Jahan',
                'password' => $passwordHash,
                'role'     => 'hr_admin',
            ]
        );
        $hrAdmin->assignRole('hr_admin');

        // 4. Team Leads (Employee + Tl records + Department HOD links)
        $tlEmployee = Employee::updateOrCreate(
            ['email' => 'teamlead@example.com'],
            [
                'employee_id'                    => 'EMP-1001',
                'nid'                            => '1991001001001',
                'blood_group'                    => 'O+',
                'name'                           => 'Rafiqul Islam',
                'phone'                          => '01711001001',
                'date_of_birth'                  => '1991-04-14',
                'gender'                         => 'male',
                'address'                        => 'Banani, Dhaka',
                'emergency_contact_name'         => 'Shirin Akter',
                'emergency_contact_phone'        => '01711009001',
                'emergency_contact_relationship' => 'Spouse',
                'department_id'                  => $engineering->id,
                'designation'                    => 'Engineering Lead',
                'role'                           => 'team_lead',
                'hire_date'                      => '2023-02-01',
                'status'                         => 'active',
                'password'                       => $passwordHash,
            ]
        );
        $tlRecord = Tl::updateOrCreate(
            ['employee_id' => $tlEmployee->id],
            [
                'name'     => $tlEmployee->name,
                'email'    => $tlEmployee->email,
                'password' => $passwordHash,
                'role'     => 'team_lead',
            ]
        );
        $tlRecord->assignRole('team_lead');

        $productTlEmployee = Employee::updateOrCreate(
            ['email' => 'sabrina.tl@example.com'],
            [
                'employee_id'                    => 'EMP-1003',
                'nid'                            => '1993001001003',
                'blood_group'                    => 'A+',
                'name'                           => 'Sabrina Karim',
                'phone'                          => '01711001003',
                'date_of_birth'                  => '1993-08-22',
                'gender'                         => 'female',
                'address'                        => 'Dhanmondi, Dhaka',
                'emergency_contact_name'         => 'Rezaul Karim',
                'emergency_contact_phone'        => '01711009003',
                'emergency_contact_relationship' => 'Father',
                'department_id'                  => $product->id,
                'designation'                    => 'Product & Design Lead',
                'role'                           => 'team_lead',
                'hire_date'                      => '2023-06-15',
                'status'                         => 'active',
                'password'                       => $passwordHash,
            ]
        );
        $productTlRecord = Tl::updateOrCreate(
            ['employee_id' => $productTlEmployee->id],
            [
                'name'     => $productTlEmployee->name,
                'email'    => $productTlEmployee->email,
                'password' => $passwordHash,
                'role'     => 'team_lead',
            ]
        );
        $productTlRecord->assignRole('team_lead');

        $engineering->update(['hod_id' => $tlEmployee->id]);
        $qa->update(['hod_id' => $tlEmployee->id]);
        $product->update(['hod_id' => $productTlEmployee->id]);

        // 5. Employees
        $demoEmployee = $this->upsertEmployee([
            'email'         => 'employee@example.com',
            'employee_id'   => 'EMP-1002',
            'nid'           => '1996001001002',
            'blood_group'   => 'B+',
            'name'          => 'Farhana Rahman',
            'phone'         => '01711001002',
            'date_of_birth' => '1996-11-10',
            'gender'        => 'female',
            'address'       => 'Uttara, Dhaka',
            'department_id' => $engineering->id,
            'designation'   => 'Senior Backend Engineer',
            'hire_date'     => '2024-01-15',
            'status'        => 'active',
        ], $passwordHash);

        $mehedi = $this->upsertEmployee([
            'email'         => 'mehedi@example.com',
            'employee_id'   => 'EMP-1004',
            'nid'           => '1997001001004',
            'blood_group'   => 'AB+',
            'name'          => 'Mehedi Hasan',
            'phone'         => '01711001004',
            'date_of_birth' => '1997-03-05',
            'gender'        => 'male',
            'address'       => 'Mirpur, Dhaka',
            'department_id' => $engineering->id,
            'designation'   => 'Frontend Engineer',
            'hire_date'     => '2024-04-01',
            'status'        => 'active',
        ], $passwordHash);

        $tasnim = $this->upsertEmployee([
            'email'         => 'tasnim@example.com',
            'employee_id'   => 'EMP-1005',
            'nid'           => '1998001001005',
            'blood_group'   => 'O-',
            'name'          => 'Tasnim Akter',
            'phone'         => '01711001005',
            'date_of_birth' => '1998-07-19',
            'gender'        => 'female',
            'address'       => 'Gulshan, Dhaka',
            'department_id' => $qa->id,
            'designation'   => 'QA Automation Engineer',
            'hire_date'     => '2024-05-12',
            'status'        => 'active',
        ], $passwordHash);

        $arif = $this->upsertEmployee([
            'email'         => 'arif@example.com',
            'employee_id'   => 'EMP-1006',
            'nid'           => '1995001001006',
            'blood_group'   => 'A-',
            'name'          => 'Arif Hossain',
            'phone'         => '01711001006',
            'date_of_birth' => '1995-09-28',
            'gender'        => 'male',
            'address'       => 'Mohakhali, Dhaka',
            'department_id' => $product->id,
            'designation'   => 'Senior Product Designer',
            'hire_date'     => '2023-11-01',
            'status'        => 'active',
        ], $passwordHash);

        $sadia = $this->upsertEmployee([
            'email'         => 'sadia@example.com',
            'employee_id'   => 'EMP-1007',
            'nid'           => '1996001001007',
            'blood_group'   => 'B-',
            'name'          => 'Sadia Afrin',
            'phone'         => '01711001007',
            'date_of_birth' => '1996-01-30',
            'gender'        => 'female',
            'address'       => 'Bashundhara, Dhaka',
            'department_id' => $engineering->id,
            'designation'   => 'DevOps Engineer',
            'hire_date'     => '2024-02-20',
            'status'        => 'active',
        ], $passwordHash);

        $kamrul = $this->upsertEmployee([
            'email'         => 'kamrul@example.com',
            'employee_id'   => 'EMP-1008',
            'nid'           => '1999001001008',
            'blood_group'   => 'O+',
            'name'          => 'Kamrul Hasan',
            'phone'         => '01711001008',
            'date_of_birth' => '1999-12-12',
            'gender'        => 'male',
            'address'       => 'Badda, Dhaka',
            'department_id' => $operations->id,
            'designation'   => 'Operations Coordinator',
            'hire_date'     => today()->format('Y-m-d'),
            'status'        => 'pending',
        ], $passwordHash);

        Notification::updateOrCreate(
            [
                'type'        => 'employee_creation',
                'employee_id' => $kamrul->id,
            ],
            [
                'requested_by' => $hrAdmin->id,
                'message'      => $hrAdmin->name . ' has onboarded a new employee awaiting approval: ' . $kamrul->name,
                'status'       => 'pending',
            ]
        );

        // 6. Demo PDF Attachment
        $demoAttachment = 'leave_attachments/demo-medical-certificate.pdf';
        if (!Storage::disk('public')->exists($demoAttachment)) {
            Storage::disk('public')->put(
                $demoAttachment,
                "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 144] >>endobj\ntrailer<< /Root 1 0 R >>\n%%EOF"
            );
        }

        // 7. Realistic Leave Records & Notifications
        // A) Primary demo employee (employee@example.com): historical approved + rejected leaves (NO pending leave so ready for live walkthrough!)
        $farhanaApproved = Leave::updateOrCreate(
            [
                'employee_id' => $demoEmployee->id,
                'from_date'   => today()->subDays(28)->format('Y-m-d'),
            ],
            [
                'requester_type' => 'employee',
                'requester_id'   => $demoEmployee->id,
                'leave_type_id'  => $casualLeave->id,
                'to_date'        => today()->subDays(27)->format('Y-m-d'),
                'duration'       => 2,
                'reason'         => 'Attending a scheduled family wedding ceremony outside Dhaka with prior sprint handover.',
                'tl_status'      => 'recommended',
                'tl_note'        => 'Sprint tasks completed ahead of schedule; recommended.',
                'hr_status'      => 'recommended',
                'hr_note'        => 'Verified casual leave balance and approved.',
                'status'         => 'approved',
            ]
        );

        LeaveNotification::firstOrCreate(
            [
                'leave_id'       => $farhanaApproved->id,
                'recipient_type' => 'employee',
                'recipient_id'   => $demoEmployee->id,
                'type'           => 'hr_approved',
            ],
            [
                'message' => 'Your leave request has been approved by HR.',
                'read_at' => now()->subDays(25),
            ]
        );

        // B) Sadia: currently on approved leave TODAY (populates "Staff on Leave" & "Active on Leave" widgets)
        Leave::updateOrCreate(
            [
                'employee_id' => $sadia->id,
                'from_date'   => today()->subDay()->format('Y-m-d'),
            ],
            [
                'requester_type' => 'employee',
                'requester_id'   => $sadia->id,
                'leave_type_id'  => $annualLeave->id,
                'to_date'        => today()->addDays(2)->format('Y-m-d'),
                'duration'       => 3,
                'reason'         => 'Taking scheduled annual vacation with family; on-call rotation covered by backend team.',
                'tl_status'      => 'recommended',
                'tl_note'        => 'Deployment freeze window; coverage confirmed.',
                'hr_status'      => 'recommended',
                'status'         => 'approved',
            ]
        );

        // C) Mehedi: pending leave awaiting Team Lead (teamlead@example.com) recommendation
        $mehediPending = Leave::updateOrCreate(
            [
                'employee_id' => $mehedi->id,
                'from_date'   => today()->addDays(5)->format('Y-m-d'),
            ],
            [
                'requester_type' => 'employee',
                'requester_id'   => $mehedi->id,
                'leave_type_id'  => $sickLeave->id,
                'to_date'        => today()->addDays(6)->format('Y-m-d'),
                'duration'       => 2,
                'reason'         => 'Scheduled dental surgery and post-procedure recovery advised by physician.',
                'attachment'     => $demoAttachment,
                'tl_status'      => 'pending',
                'status'         => 'pending',
            ]
        );

        LeaveNotification::firstOrCreate(
            [
                'leave_id'       => $mehediPending->id,
                'recipient_type' => 'tl',
                'recipient_id'   => $tlRecord->id,
                'type'           => 'leave_submitted',
            ],
            [
                'message' => $mehedi->name . ' has submitted a leave request for 2 day(s).',
            ]
        );

        // D) Tasnim: pending leave recommended by TL, awaiting HR (hr@example.com) review
        $tasnimPending = Leave::updateOrCreate(
            [
                'employee_id' => $tasnim->id,
                'from_date'   => today()->addDays(8)->format('Y-m-d'),
            ],
            [
                'requester_type' => 'employee',
                'requester_id'   => $tasnim->id,
                'leave_type_id'  => $annualLeave->id,
                'to_date'        => today()->addDays(11)->format('Y-m-d'),
                'duration'       => 3,
                'reason'         => 'Planned annual family trip to Sylhet after completing release regression suite.',
                'tl_status'      => 'recommended',
                'tl_note'        => 'Regression suite signed off; recommended for approval.',
                'status'         => 'pending',
            ]
        );

        LeaveNotification::firstOrCreate(
            [
                'leave_id'       => $tasnimPending->id,
                'recipient_type' => 'hr',
                'recipient_id'   => $hrAdmin->id,
                'type'           => 'tl_recommended',
            ],
            [
                'message' => $tlRecord->name . ' recommended a leave request from ' . $tasnim->name . '.',
            ]
        );

        // E) Arif: pending leave recommended by TL and reviewed by HR, awaiting Super Admin final approval
        $arifEscalated = Leave::updateOrCreate(
            [
                'employee_id' => $arif->id,
                'from_date'   => today()->addDays(12)->format('Y-m-d'),
            ],
            [
                'requester_type' => 'employee',
                'requester_id'   => $arif->id,
                'leave_type_id'  => $annualLeave->id,
                'to_date'        => today()->addDays(16)->format('Y-m-d'),
                'duration'       => 4,
                'reason'         => 'Attending international design systems workshop and taking two days personal leave.',
                'tl_status'      => 'recommended',
                'tl_note'        => 'Design handoff for Q1 roadmap is complete.',
                'hr_status'      => 'recommended',
                'hr_note'        => 'Annual leave balance verified; forwarded to Super Admin for final sign-off.',
                'status'         => 'pending',
            ]
        );

        Notification::updateOrCreate(
            [
                'type'        => 'leave_escalation',
                'employee_id' => $arif->id,
            ],
            [
                'requested_by' => $hrAdmin->id,
                'message'      => $arif->name . "'s leave request was reviewed by HR and awaits your final approval.",
                'status'       => 'pending',
            ]
        );
    }

    private function upsertEmployee(array $attributes, string $passwordHash): Employee
    {
        $employee = Employee::updateOrCreate(
            ['email' => $attributes['email']],
            array_merge([
                'emergency_contact_name'         => ' Mahmudul Hasan',
                'emergency_contact_phone'        => '01711009999',
                'emergency_contact_relationship' => 'Sibling',
                'role'                           => 'employee',
                'password'                       => $passwordHash,
            ], $attributes)
        );

        $employee->assignRole('employee');

        EmployeeUser::updateOrCreate(
            ['email' => $employee->email],
            [
                'employee_id'   => $employee->id,
                'name'          => $employee->name,
                'password'      => $passwordHash,
                'role'          => 'employee',
                'department_id' => $employee->department_id,
            ]
        );

        return $employee;
    }
}
