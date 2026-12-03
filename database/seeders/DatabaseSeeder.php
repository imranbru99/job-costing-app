<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JobCostingAppRecord;
use App\Models\JobCostingAppParty;
use App\Models\JobCostingAppCash;
use App\Models\JobCostingAppCrew;
use App\Models\JobCostingAppSupply;
use App\Models\JobCostingAppDiary;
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
                'name' => 'Silverforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000222',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@job-costing-app.test'],
            [
                'name' => 'Hana Nguyen Silverforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000002221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@job-costing-app.test'],
            [
                'name' => 'Kenji Tran Silverforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000002222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverforge',
            'legal_name' => 'Silverforge Job Costing App',
            'tagline' => 'Job Costing App in Taipei',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '322 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000222',
            'company_email' => 'hello@job-costing-app.test',
            'whatsapp' => '88600000222',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'SILV-0222',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                JobCostingAppRecord::query()->updateOrCreate(
            ['job_code' => 'Job Costing App record 1 · Hana Nguyen Silverforge · Silverforge'],
            [
                'job_code' => 'Job Costing App record 1 · Hana Nguyen Silverforge · Silverforge',
                'site_name' => 'Hana Nguyen Silverforge',
                'percent_done' => 44,
                'due_on' => '2026-12-07',
                'external_ref' => 'Taipei External reference 1',
                'sequence_no' => 44
            ]
        );
        JobCostingAppRecord::query()->updateOrCreate(
            ['job_code' => 'Job Costing App record 2 · Kenji Tran Silverforge · Silverforge'],
            [
                'job_code' => 'Job Costing App record 2 · Kenji Tran Silverforge · Silverforge',
                'site_name' => 'Kenji Tran Silverforge',
                'percent_done' => 49,
                'due_on' => '2026-12-08',
                'external_ref' => 'Taipei External reference 2',
                'sequence_no' => 49
            ]
        );
        JobCostingAppRecord::query()->updateOrCreate(
            ['job_code' => 'Job Costing App record 3 · Mei Nguyen Silverforge · Silverforge'],
            [
                'job_code' => 'Job Costing App record 3 · Mei Nguyen Silverforge · Silverforge',
                'site_name' => 'Mei Nguyen Silverforge',
                'percent_done' => 54,
                'due_on' => '2026-12-09',
                'external_ref' => 'Taipei External reference 3',
                'sequence_no' => 54
            ]
        );
        JobCostingAppRecord::query()->updateOrCreate(
            ['job_code' => 'Job Costing App record 4 · Sora Tran Silverforge · Silverforge'],
            [
                'job_code' => 'Job Costing App record 4 · Sora Tran Silverforge · Silverforge',
                'site_name' => 'Sora Tran Silverforge',
                'percent_done' => 59,
                'due_on' => '2026-12-10',
                'external_ref' => 'Taipei External reference 4',
                'sequence_no' => 59
            ]
        );
        JobCostingAppParty::query()->updateOrCreate(
            ['account_name' => 'Job Costing App party 1 · Minh Nguyen Silverforge · Silverforge'],
            [
                'account_name' => 'Job Costing App party 1 · Minh Nguyen Silverforge · Silverforge',
                'contact_name' => 'Minh Nguyen Silverforge',
                'city_name' => 'Minh Nguyen Silverforge',
                'channel_name' => 'Minh Nguyen Silverforge',
                'quantity_count' => 44,
                'approved_flag' => true
            ]
        );
        JobCostingAppParty::query()->updateOrCreate(
            ['account_name' => 'Job Costing App party 2 · Aya Tran Silverforge · Silverforge'],
            [
                'account_name' => 'Job Costing App party 2 · Aya Tran Silverforge · Silverforge',
                'contact_name' => 'Aya Tran Silverforge',
                'city_name' => 'Aya Tran Silverforge',
                'channel_name' => 'Aya Tran Silverforge',
                'quantity_count' => 49,
                'approved_flag' => false
            ]
        );
        JobCostingAppParty::query()->updateOrCreate(
            ['account_name' => 'Job Costing App party 3 · Wei Nguyen Silverforge · Silverforge'],
            [
                'account_name' => 'Job Costing App party 3 · Wei Nguyen Silverforge · Silverforge',
                'contact_name' => 'Wei Nguyen Silverforge',
                'city_name' => 'Wei Nguyen Silverforge',
                'channel_name' => 'Wei Nguyen Silverforge',
                'quantity_count' => 54,
                'approved_flag' => true
            ]
        );
        JobCostingAppParty::query()->updateOrCreate(
            ['account_name' => 'Job Costing App party 4 · Haruto Tran Silverforge · Silverforge'],
            [
                'account_name' => 'Job Costing App party 4 · Haruto Tran Silverforge · Silverforge',
                'contact_name' => 'Haruto Tran Silverforge',
                'city_name' => 'Haruto Tran Silverforge',
                'channel_name' => 'Haruto Tran Silverforge',
                'quantity_count' => 59,
                'approved_flag' => false
            ]
        );
        JobCostingAppCash::query()->updateOrCreate(
            ['payer_name' => 'Job Costing App cash 1 · Linh Nguyen Silverforge · Silverforge'],
            [
                'payer_name' => 'Job Costing App cash 1 · Linh Nguyen Silverforge · Silverforge',
                'due_on' => '2026-12-07',
                'paid_amount' => 4280.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-07',
                'approved_flag' => true
            ]
        );
        JobCostingAppCash::query()->updateOrCreate(
            ['payer_name' => 'Job Costing App cash 2 · Jiwoo Tran Silverforge · Silverforge'],
            [
                'payer_name' => 'Job Costing App cash 2 · Jiwoo Tran Silverforge · Silverforge',
                'due_on' => '2026-12-08',
                'paid_amount' => 4304.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-08',
                'approved_flag' => false
            ]
        );
        JobCostingAppCash::query()->updateOrCreate(
            ['payer_name' => 'Job Costing App cash 3 · An Nguyen Silverforge · Silverforge'],
            [
                'payer_name' => 'Job Costing App cash 3 · An Nguyen Silverforge · Silverforge',
                'due_on' => '2026-12-09',
                'paid_amount' => 4328.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-09',
                'approved_flag' => true
            ]
        );
        JobCostingAppCash::query()->updateOrCreate(
            ['payer_name' => 'Job Costing App cash 4 · Riku Tran Silverforge · Silverforge'],
            [
                'payer_name' => 'Job Costing App cash 4 · Riku Tran Silverforge · Silverforge',
                'due_on' => '2026-12-10',
                'paid_amount' => 4352.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-10',
                'approved_flag' => false
            ]
        );
        JobCostingAppCrew::query()->updateOrCreate(
            ['role_title' => 'Job Costing App crew 1 · Hana Nguyen Silverforge · Silverforge'],
            [
                'role_title' => 'Job Costing App crew 1 · Hana Nguyen Silverforge · Silverforge',
                'hourly_rate' => 4291.00,
                'station_name' => 'Hana Nguyen Silverforge',
                'skill_name' => 'Hana Nguyen Silverforge',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Nguyen Silverforge'
            ]
        );
        JobCostingAppCrew::query()->updateOrCreate(
            ['role_title' => 'Job Costing App crew 2 · Kenji Tran Silverforge · Silverforge'],
            [
                'role_title' => 'Job Costing App crew 2 · Kenji Tran Silverforge · Silverforge',
                'hourly_rate' => 4315.00,
                'station_name' => 'Kenji Tran Silverforge',
                'skill_name' => 'Kenji Tran Silverforge',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Tran Silverforge'
            ]
        );
        JobCostingAppCrew::query()->updateOrCreate(
            ['role_title' => 'Job Costing App crew 3 · Mei Nguyen Silverforge · Silverforge'],
            [
                'role_title' => 'Job Costing App crew 3 · Mei Nguyen Silverforge · Silverforge',
                'hourly_rate' => 4339.00,
                'station_name' => 'Mei Nguyen Silverforge',
                'skill_name' => 'Mei Nguyen Silverforge',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Nguyen Silverforge'
            ]
        );
        JobCostingAppCrew::query()->updateOrCreate(
            ['role_title' => 'Job Costing App crew 4 · Sora Tran Silverforge · Silverforge'],
            [
                'role_title' => 'Job Costing App crew 4 · Sora Tran Silverforge · Silverforge',
                'hourly_rate' => 4363.00,
                'station_name' => 'Sora Tran Silverforge',
                'skill_name' => 'Sora Tran Silverforge',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Tran Silverforge'
            ]
        );
        JobCostingAppSupply::query()->updateOrCreate(
            ['item_name' => 'Job Costing App supply 1 · Minh Nguyen Silverforge · Silverforge'],
            [
                'item_name' => 'Job Costing App supply 1 · Minh Nguyen Silverforge · Silverforge',
                'last_cost' => 4302.00,
                'lead_days' => 44,
                'contact_name' => 'Minh Nguyen Silverforge',
                'min_order' => 44,
                'tax_number' => 'Taipei Tax number 1'
            ]
        );
        JobCostingAppSupply::query()->updateOrCreate(
            ['item_name' => 'Job Costing App supply 2 · Aya Tran Silverforge · Silverforge'],
            [
                'item_name' => 'Job Costing App supply 2 · Aya Tran Silverforge · Silverforge',
                'last_cost' => 4326.00,
                'lead_days' => 49,
                'contact_name' => 'Aya Tran Silverforge',
                'min_order' => 49,
                'tax_number' => 'Taipei Tax number 2'
            ]
        );
        JobCostingAppSupply::query()->updateOrCreate(
            ['item_name' => 'Job Costing App supply 3 · Wei Nguyen Silverforge · Silverforge'],
            [
                'item_name' => 'Job Costing App supply 3 · Wei Nguyen Silverforge · Silverforge',
                'last_cost' => 4350.00,
                'lead_days' => 54,
                'contact_name' => 'Wei Nguyen Silverforge',
                'min_order' => 54,
                'tax_number' => 'Taipei Tax number 3'
            ]
        );
        JobCostingAppSupply::query()->updateOrCreate(
            ['item_name' => 'Job Costing App supply 4 · Haruto Tran Silverforge · Silverforge'],
            [
                'item_name' => 'Job Costing App supply 4 · Haruto Tran Silverforge · Silverforge',
                'last_cost' => 4374.00,
                'lead_days' => 59,
                'contact_name' => 'Haruto Tran Silverforge',
                'min_order' => 59,
                'tax_number' => 'Taipei Tax number 4'
            ]
        );
        JobCostingAppDiary::query()->updateOrCreate(
            ['location_name' => 'Job Costing App diary 1 · Linh Nguyen Silverforge · Silverforge'],
            [
                'location_name' => 'Job Costing App diary 1 · Linh Nguyen Silverforge · Silverforge',
                'closed_flag' => true,
                'minutes_spent' => 44,
                'next_step' => 'Taipei Next step 1',
                'diary_note' => 'Job Costing App diary 1 · Linh Nguyen Silverforge · Silverforge is a construction row for Silverforge in Taipei, Taiwan. The amount on this row is 4313.00 TWD. It belongs on the Diary · Silverforge book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        JobCostingAppDiary::query()->updateOrCreate(
            ['location_name' => 'Job Costing App diary 2 · Jiwoo Tran Silverforge · Silverforge'],
            [
                'location_name' => 'Job Costing App diary 2 · Jiwoo Tran Silverforge · Silverforge',
                'closed_flag' => false,
                'minutes_spent' => 49,
                'next_step' => 'Taipei Next step 2',
                'diary_note' => 'Job Costing App diary 2 · Jiwoo Tran Silverforge · Silverforge is a construction row for Silverforge in Taipei, Taiwan. The amount on this row is 4337.00 TWD. It belongs on the Diary · Silverforge book and is not reused by another application.',
                'happened_on' => '2026-12-08'
            ]
        );
        JobCostingAppDiary::query()->updateOrCreate(
            ['location_name' => 'Job Costing App diary 3 · An Nguyen Silverforge · Silverforge'],
            [
                'location_name' => 'Job Costing App diary 3 · An Nguyen Silverforge · Silverforge',
                'closed_flag' => true,
                'minutes_spent' => 54,
                'next_step' => 'Taipei Next step 3',
                'diary_note' => 'Job Costing App diary 3 · An Nguyen Silverforge · Silverforge is a construction row for Silverforge in Taipei, Taiwan. The amount on this row is 4361.00 TWD. It belongs on the Diary · Silverforge book and is not reused by another application.',
                'happened_on' => '2026-12-09'
            ]
        );
        JobCostingAppDiary::query()->updateOrCreate(
            ['location_name' => 'Job Costing App diary 4 · Riku Tran Silverforge · Silverforge'],
            [
                'location_name' => 'Job Costing App diary 4 · Riku Tran Silverforge · Silverforge',
                'closed_flag' => false,
                'minutes_spent' => 59,
                'next_step' => 'Taipei Next step 4',
                'diary_note' => 'Job Costing App diary 4 · Riku Tran Silverforge · Silverforge is a construction row for Silverforge in Taipei, Taiwan. The amount on this row is 4385.00 TWD. It belongs on the Diary · Silverforge book and is not reused by another application.',
                'happened_on' => '2026-12-10'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'job-costing-app-open'],
            [
                'title' => 'How Silverforge opens Job Costing App',
                'excerpt' => 'Taipei is where Silverforge put Job Costing App. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Silverforge in Taipei runs Job Costing App from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'job-costing-app-monday'],
            [
                'title' => 'Job Costing App Monday checklist',
                'category' => 'construction',
                'body' => 'Open Job Costing App, then Money · Silverforge, then Diary · Silverforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
