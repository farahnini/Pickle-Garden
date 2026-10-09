<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Member;
use App\Models\MembershipTier;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();
        $adminUser = User::where('role', 'super_admin')->first();
        $standardTier = MembershipTier::where('slug', 'standard')->first();
        $vipTier = MembershipTier::where('slug', 'founding-vip')->first();

        $sampleMembers = [
            [
                'name' => 'Marcus Lim',
                'email' => 'marcus.lim@example.com',
                'phone' => '+60 12-888 2341',
                'ic_number' => '910412-10-5531',
                'gender' => 'male',
                'date_of_birth' => '1991-04-12',
                'skill_level' => 'intermediate',
                'emergency_contact_name' => 'Evelyn Lim',
                'emergency_contact_phone' => '+60 12-888 9988',
                'member_no' => 'PG-2026-0001',
                'tier' => $vipTier,
                'status' => 'active',
                'join_date' => Carbon::now()->subMonths(2)->toDateString(),
                'expiry_date' => Carbon::now()->addMonths(10)->toDateString(),
                'payment_status' => 'approved',
                'payment_amount' => 450.00,
                'payment_ref' => 'DUITNOW-20260801-0089',
            ],
            [
                'name' => 'Nurul Huda binti Razali',
                'email' => 'nurul.huda@example.com',
                'phone' => '+60 17-623 4519',
                'ic_number' => '950821-14-6102',
                'gender' => 'female',
                'date_of_birth' => '1995-08-21',
                'skill_level' => 'beginner',
                'emergency_contact_name' => 'Razali Othman',
                'emergency_contact_phone' => '+60 19-332 1190',
                'member_no' => 'PG-2026-0002',
                'tier' => $standardTier,
                'status' => 'active',
                'join_date' => Carbon::now()->subMonth()->toDateString(),
                'expiry_date' => Carbon::now()->addMonths(11)->toDateString(),
                'payment_status' => 'approved',
                'payment_amount' => 180.00,
                'payment_ref' => 'DUITNOW-20260902-1442',
            ],
            [
                'name' => 'Jason Tan Wei Ming',
                'email' => 'jason.tan@example.com',
                'phone' => '+60 16-221 8763',
                'ic_number' => '980115-08-5433',
                'gender' => 'male',
                'date_of_birth' => '1998-01-15',
                'skill_level' => 'intermediate',
                'emergency_contact_name' => 'Tan Kok Leong',
                'emergency_contact_phone' => '+60 16-221 1100',
                'member_no' => 'PG-2026-0003',
                'tier' => $standardTier,
                'status' => 'pending',
                'join_date' => Carbon::now()->toDateString(),
                'expiry_date' => Carbon::now()->addYear()->toDateString(),
                'payment_status' => 'pending',
                'payment_amount' => 180.00,
                'payment_ref' => 'DUITNOW-20261009-9012',
            ],
            [
                'name' => 'Priya Ramanathan',
                'email' => 'priya.raman@example.com',
                'phone' => '+60 11-1092 8847',
                'ic_number' => '931102-10-5994',
                'gender' => 'female',
                'date_of_birth' => '1993-11-02',
                'skill_level' => 'advanced',
                'emergency_contact_name' => 'K. Ramanathan',
                'emergency_contact_phone' => '+60 12-443 8812',
                'member_no' => 'PG-2026-0004',
                'tier' => $vipTier,
                'status' => 'active',
                'join_date' => Carbon::now()->subWeeks(3)->toDateString(),
                'expiry_date' => Carbon::now()->addWeeks(49)->toDateString(),
                'payment_status' => 'approved',
                'payment_amount' => 450.00,
                'payment_ref' => 'DUITNOW-20260918-7731',
            ],
        ];

        foreach ($sampleMembers as $data) {
            // Create user account for member
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'member',
                ]
            );

            // Create Member record
            $member = Member::updateOrCreate(
                ['member_no' => $data['member_no']],
                [
                    'user_id' => $user->id,
                    'location_id' => $pjLocation?->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'ic_number' => $data['ic_number'],
                    'date_of_birth' => $data['date_of_birth'],
                    'gender' => $data['gender'],
                    'skill_level' => $data['skill_level'],
                    'emergency_contact_name' => $data['emergency_contact_name'],
                    'emergency_contact_phone' => $data['emergency_contact_phone'],
                    'tier_id' => $data['tier']?->id,
                    'join_date' => $data['join_date'],
                    'expiry_date' => $data['expiry_date'],
                    'status' => $data['status'],
                    'preferred_times' => ['weekday_evenings', 'weekend_mornings'],
                    'consent_waiver' => true,
                    'consent_pdpa' => true,
                    'qr_code_token' => Str::random(32),
                ]
            );

            // Create Payment record
            Payment::updateOrCreate(
                ['reference_number' => $data['payment_ref']],
                [
                    'member_id' => $member->id,
                    'amount' => $data['payment_amount'],
                    'method' => 'duitnow_qr',
                    'proof_file' => 'receipts/sample_duitnow_receipt.pdf',
                    'status' => $data['payment_status'],
                    'approved_by' => $data['payment_status'] === 'approved' ? $adminUser?->id : null,
                    'approved_at' => $data['payment_status'] === 'approved' ? Carbon::now()->subDays(5) : null,
                    'notes' => 'Annual membership fee payment via DuitNow QR.',
                ]
            );
        }
    }
}
