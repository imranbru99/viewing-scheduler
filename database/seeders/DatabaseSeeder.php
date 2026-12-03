<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ViewingSchedulerRecord;
use App\Models\ViewingSchedulerParty;
use App\Models\ViewingSchedulerCash;
use App\Models\ViewingSchedulerCrew;
use App\Models\ViewingSchedulerSupply;
use App\Models\ViewingSchedulerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Fieldtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000408',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@viewing-scheduler.test'],
            [
                'name' => 'Hana Kim Fieldtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000004081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@viewing-scheduler.test'],
            [
                'name' => 'Kenji Park Fieldtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000004082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldtable',
            'legal_name' => 'Fieldtable Viewing Scheduler',
            'tagline' => 'Viewing Scheduler in Penang',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '508 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000408',
            'company_email' => 'hello@viewing-scheduler.test',
            'whatsapp' => '6000000408',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'FIEL-0408',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ViewingSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Viewing Scheduler record 1 · Hana Kim Fieldtable · Fieldtable'],
            [
                'property_code' => 'Viewing Scheduler record 1 · Hana Kim Fieldtable · Fieldtable',
                'address_line' => 'Penang Address 1',
                'agent_name' => 'Hana Kim Fieldtable',
                'opened_on' => '2026-12-04',
                'window_end' => '2026-12-04 08:15:00',
                'tax_amount' => 2992.00
            ]
        );
        ViewingSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Viewing Scheduler record 2 · Kenji Park Fieldtable · Fieldtable'],
            [
                'property_code' => 'Viewing Scheduler record 2 · Kenji Park Fieldtable · Fieldtable',
                'address_line' => 'Penang Address 2',
                'agent_name' => 'Kenji Park Fieldtable',
                'opened_on' => '2026-12-05',
                'window_end' => '2026-12-05 09:15:00',
                'tax_amount' => 3016.00
            ]
        );
        ViewingSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Viewing Scheduler record 3 · Mei Kim Fieldtable · Fieldtable'],
            [
                'property_code' => 'Viewing Scheduler record 3 · Mei Kim Fieldtable · Fieldtable',
                'address_line' => 'Penang Address 3',
                'agent_name' => 'Mei Kim Fieldtable',
                'opened_on' => '2026-12-06',
                'window_end' => '2026-12-06 10:15:00',
                'tax_amount' => 3040.00
            ]
        );
        ViewingSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Viewing Scheduler record 4 · Sora Park Fieldtable · Fieldtable'],
            [
                'property_code' => 'Viewing Scheduler record 4 · Sora Park Fieldtable · Fieldtable',
                'address_line' => 'Penang Address 4',
                'agent_name' => 'Sora Park Fieldtable',
                'opened_on' => '2026-12-07',
                'window_end' => '2026-12-07 11:15:00',
                'tax_amount' => 3064.00
            ]
        );
        ViewingSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Viewing Scheduler party 1 · Minh Kim Fieldtable · Fieldtable'],
            [
                'account_name' => 'Viewing Scheduler party 1 · Minh Kim Fieldtable · Fieldtable',
                'contact_name' => 'Minh Kim Fieldtable',
                'since_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'tax_amount' => 3003.00,
                'condition_note' => 'Viewing Scheduler party 1 · Minh Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3003.00 MYR. It belongs on the Accounts · Viewing Scheduler book and is not reused by another application.'
            ]
        );
        ViewingSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Viewing Scheduler party 2 · Aya Park Fieldtable · Fieldtable'],
            [
                'account_name' => 'Viewing Scheduler party 2 · Aya Park Fieldtable · Fieldtable',
                'contact_name' => 'Aya Park Fieldtable',
                'since_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'tax_amount' => 3027.00,
                'condition_note' => 'Viewing Scheduler party 2 · Aya Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3027.00 MYR. It belongs on the Accounts · Viewing Scheduler book and is not reused by another application.'
            ]
        );
        ViewingSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Viewing Scheduler party 3 · Wei Kim Fieldtable · Fieldtable'],
            [
                'account_name' => 'Viewing Scheduler party 3 · Wei Kim Fieldtable · Fieldtable',
                'contact_name' => 'Wei Kim Fieldtable',
                'since_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'tax_amount' => 3051.00,
                'condition_note' => 'Viewing Scheduler party 3 · Wei Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3051.00 MYR. It belongs on the Accounts · Viewing Scheduler book and is not reused by another application.'
            ]
        );
        ViewingSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Viewing Scheduler party 4 · Haruto Park Fieldtable · Fieldtable'],
            [
                'account_name' => 'Viewing Scheduler party 4 · Haruto Park Fieldtable · Fieldtable',
                'contact_name' => 'Haruto Park Fieldtable',
                'since_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'tax_amount' => 3075.00,
                'condition_note' => 'Viewing Scheduler party 4 · Haruto Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3075.00 MYR. It belongs on the Accounts · Viewing Scheduler book and is not reused by another application.'
            ]
        );
        ViewingSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Viewing Scheduler cash 1 · Linh Kim Fieldtable · Fieldtable'],
            [
                'reference_code' => 'Viewing Scheduler cash 1 · Linh Kim Fieldtable · Fieldtable',
                'receipt_sent' => true,
                'late_fee' => 3014.00,
                'net_amount' => 3014.00,
                'tax_amount' => 3014.00,
                'method_name' => 'cash'
            ]
        );
        ViewingSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Viewing Scheduler cash 2 · Jiwoo Park Fieldtable · Fieldtable'],
            [
                'reference_code' => 'Viewing Scheduler cash 2 · Jiwoo Park Fieldtable · Fieldtable',
                'receipt_sent' => false,
                'late_fee' => 3038.00,
                'net_amount' => 3038.00,
                'tax_amount' => 3038.00,
                'method_name' => 'card'
            ]
        );
        ViewingSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Viewing Scheduler cash 3 · An Kim Fieldtable · Fieldtable'],
            [
                'reference_code' => 'Viewing Scheduler cash 3 · An Kim Fieldtable · Fieldtable',
                'receipt_sent' => true,
                'late_fee' => 3062.00,
                'net_amount' => 3062.00,
                'tax_amount' => 3062.00,
                'method_name' => 'transfer'
            ]
        );
        ViewingSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Viewing Scheduler cash 4 · Riku Park Fieldtable · Fieldtable'],
            [
                'reference_code' => 'Viewing Scheduler cash 4 · Riku Park Fieldtable · Fieldtable',
                'receipt_sent' => false,
                'late_fee' => 3086.00,
                'net_amount' => 3086.00,
                'tax_amount' => 3086.00,
                'method_name' => 'credit'
            ]
        );
        ViewingSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Viewing Scheduler crew 1 · Hana Kim Fieldtable · Fieldtable'],
            [
                'phone_no' => 'Viewing Scheduler crew 1 · Hana Kim Fieldtable · Fieldtable',
                'hours_week' => 50,
                'active_crew' => true,
                'station_name' => 'Hana Kim Fieldtable',
                'crew_note' => 'Viewing Scheduler crew 1 · Hana Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3025.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Hana Kim Fieldtable'
            ]
        );
        ViewingSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Viewing Scheduler crew 2 · Kenji Park Fieldtable · Fieldtable'],
            [
                'phone_no' => 'Viewing Scheduler crew 2 · Kenji Park Fieldtable · Fieldtable',
                'hours_week' => 55,
                'active_crew' => false,
                'station_name' => 'Kenji Park Fieldtable',
                'crew_note' => 'Viewing Scheduler crew 2 · Kenji Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3049.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Kenji Park Fieldtable'
            ]
        );
        ViewingSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Viewing Scheduler crew 3 · Mei Kim Fieldtable · Fieldtable'],
            [
                'phone_no' => 'Viewing Scheduler crew 3 · Mei Kim Fieldtable · Fieldtable',
                'hours_week' => 60,
                'active_crew' => true,
                'station_name' => 'Mei Kim Fieldtable',
                'crew_note' => 'Viewing Scheduler crew 3 · Mei Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3073.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Mei Kim Fieldtable'
            ]
        );
        ViewingSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Viewing Scheduler crew 4 · Sora Park Fieldtable · Fieldtable'],
            [
                'phone_no' => 'Viewing Scheduler crew 4 · Sora Park Fieldtable · Fieldtable',
                'hours_week' => 65,
                'active_crew' => false,
                'station_name' => 'Sora Park Fieldtable',
                'crew_note' => 'Viewing Scheduler crew 4 · Sora Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3097.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Sora Park Fieldtable'
            ]
        );
        ViewingSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Viewing Scheduler supply 1 · Minh Kim Fieldtable · Fieldtable'],
            [
                'contact_name' => 'Viewing Scheduler supply 1 · Minh Kim Fieldtable · Fieldtable',
                'contract_until' => '2026-12-04',
                'supply_note' => 'Viewing Scheduler supply 1 · Minh Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3036.00 MYR. It belongs on the Suppliers · Viewing Scheduler book and is not reused by another application.',
                'currency_code' => 'Penang Currency 1',
                'last_cost' => 3036.00,
                'preferred' => true
            ]
        );
        ViewingSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Viewing Scheduler supply 2 · Aya Park Fieldtable · Fieldtable'],
            [
                'contact_name' => 'Viewing Scheduler supply 2 · Aya Park Fieldtable · Fieldtable',
                'contract_until' => '2026-12-05',
                'supply_note' => 'Viewing Scheduler supply 2 · Aya Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3060.00 MYR. It belongs on the Suppliers · Viewing Scheduler book and is not reused by another application.',
                'currency_code' => 'Penang Currency 2',
                'last_cost' => 3060.00,
                'preferred' => false
            ]
        );
        ViewingSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Viewing Scheduler supply 3 · Wei Kim Fieldtable · Fieldtable'],
            [
                'contact_name' => 'Viewing Scheduler supply 3 · Wei Kim Fieldtable · Fieldtable',
                'contract_until' => '2026-12-06',
                'supply_note' => 'Viewing Scheduler supply 3 · Wei Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3084.00 MYR. It belongs on the Suppliers · Viewing Scheduler book and is not reused by another application.',
                'currency_code' => 'Penang Currency 3',
                'last_cost' => 3084.00,
                'preferred' => true
            ]
        );
        ViewingSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Viewing Scheduler supply 4 · Haruto Park Fieldtable · Fieldtable'],
            [
                'contact_name' => 'Viewing Scheduler supply 4 · Haruto Park Fieldtable · Fieldtable',
                'contract_until' => '2026-12-07',
                'supply_note' => 'Viewing Scheduler supply 4 · Haruto Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3108.00 MYR. It belongs on the Suppliers · Viewing Scheduler book and is not reused by another application.',
                'currency_code' => 'Penang Currency 4',
                'last_cost' => 3108.00,
                'preferred' => false
            ]
        );
        ViewingSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Viewing Scheduler diary 1 · Linh Kim Fieldtable · Fieldtable'],
            [
                'witness_name' => 'Viewing Scheduler diary 1 · Linh Kim Fieldtable · Fieldtable',
                'minutes_spent' => 50,
                'next_step' => 'Penang Next step 1',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => true,
                'entry_body' => 'Viewing Scheduler diary 1 · Linh Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3047.00 MYR. It belongs on the Diary · Fieldtable book and is not reused by another application.'
            ]
        );
        ViewingSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Viewing Scheduler diary 2 · Jiwoo Park Fieldtable · Fieldtable'],
            [
                'witness_name' => 'Viewing Scheduler diary 2 · Jiwoo Park Fieldtable · Fieldtable',
                'minutes_spent' => 55,
                'next_step' => 'Penang Next step 2',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => false,
                'entry_body' => 'Viewing Scheduler diary 2 · Jiwoo Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3071.00 MYR. It belongs on the Diary · Fieldtable book and is not reused by another application.'
            ]
        );
        ViewingSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Viewing Scheduler diary 3 · An Kim Fieldtable · Fieldtable'],
            [
                'witness_name' => 'Viewing Scheduler diary 3 · An Kim Fieldtable · Fieldtable',
                'minutes_spent' => 60,
                'next_step' => 'Penang Next step 3',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => true,
                'entry_body' => 'Viewing Scheduler diary 3 · An Kim Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3095.00 MYR. It belongs on the Diary · Fieldtable book and is not reused by another application.'
            ]
        );
        ViewingSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Viewing Scheduler diary 4 · Riku Park Fieldtable · Fieldtable'],
            [
                'witness_name' => 'Viewing Scheduler diary 4 · Riku Park Fieldtable · Fieldtable',
                'minutes_spent' => 65,
                'next_step' => 'Penang Next step 4',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => false,
                'entry_body' => 'Viewing Scheduler diary 4 · Riku Park Fieldtable · Fieldtable is a real estate row for Fieldtable in Penang, Malaysia. The amount on this row is 3119.00 MYR. It belongs on the Diary · Fieldtable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'viewing-scheduler-open'],
            [
                'title' => 'How Fieldtable opens Viewing Scheduler',
                'excerpt' => 'For real estate in Penang, Fieldtable uses Viewing Scheduler instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Fieldtable in Penang runs Viewing Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'viewing-scheduler-monday'],
            [
                'title' => 'Viewing Scheduler Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Viewing Scheduler, then Money · Fieldtable, then Diary · Fieldtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
