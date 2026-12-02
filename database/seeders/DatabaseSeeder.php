<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailAccountingRecord;
use App\Models\RetailAccountingParty;
use App\Models\RetailAccountingCash;
use App\Models\RetailAccountingCrew;
use App\Models\RetailAccountingSupply;
use App\Models\RetailAccountingDiary;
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
                'name' => 'Orchardlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000041',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-accounting.test'],
            [
                'name' => 'Hana Sato Orchardlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000000411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-accounting.test'],
            [
                'name' => 'Kenji Suzuki Orchardlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000000412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardlane',
            'legal_name' => 'Orchardlane Retail Accounting',
            'tagline' => 'Retail Accounting in Jakarta',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '141 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000041',
            'company_email' => 'hello@retail-accounting.test',
            'whatsapp' => '6200000041',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'ORCH-0041',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailAccountingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Accounting record 1 · Hana Sato · Orchardlane'],
            [
                'counter_name' => 'Retail Accounting record 1 · Hana Sato · Orchardlane',
                'sku_code' => 'Jakarta SKU 1',
                'aisle_code' => 'Jakarta Aisle 1',
                'sold_on' => '2026-12-15',
                'location_name' => 'Hana Sato',
                'source_name' => 'Hana Sato'
            ]
        );
        RetailAccountingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Accounting record 2 · Kenji Suzuki · Orchardlane'],
            [
                'counter_name' => 'Retail Accounting record 2 · Kenji Suzuki · Orchardlane',
                'sku_code' => 'Jakarta SKU 2',
                'aisle_code' => 'Jakarta Aisle 2',
                'sold_on' => '2026-12-16',
                'location_name' => 'Kenji Suzuki',
                'source_name' => 'Kenji Suzuki'
            ]
        );
        RetailAccountingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Accounting record 3 · Mei Sato · Orchardlane'],
            [
                'counter_name' => 'Retail Accounting record 3 · Mei Sato · Orchardlane',
                'sku_code' => 'Jakarta SKU 3',
                'aisle_code' => 'Jakarta Aisle 3',
                'sold_on' => '2026-12-17',
                'location_name' => 'Mei Sato',
                'source_name' => 'Mei Sato'
            ]
        );
        RetailAccountingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Accounting record 4 · Sora Suzuki · Orchardlane'],
            [
                'counter_name' => 'Retail Accounting record 4 · Sora Suzuki · Orchardlane',
                'sku_code' => 'Jakarta SKU 4',
                'aisle_code' => 'Jakarta Aisle 4',
                'sold_on' => '2026-12-18',
                'location_name' => 'Sora Suzuki',
                'source_name' => 'Sora Suzuki'
            ]
        );
        RetailAccountingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Accounting party 1 · Minh Sato · Orchardlane'],
            [
                'shopper_name' => 'Retail Accounting party 1 · Minh Sato · Orchardlane',
                'loyalty_code' => 'Jakarta Loyalty code 1',
                'visit_count' => 43,
                'preferred_aisle' => 'Jakarta Preferred aisle 1',
                'opened_on' => '2026-12-15',
                'location_name' => 'Minh Sato'
            ]
        );
        RetailAccountingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Accounting party 2 · Aya Suzuki · Orchardlane'],
            [
                'shopper_name' => 'Retail Accounting party 2 · Aya Suzuki · Orchardlane',
                'loyalty_code' => 'Jakarta Loyalty code 2',
                'visit_count' => 48,
                'preferred_aisle' => 'Jakarta Preferred aisle 2',
                'opened_on' => '2026-12-16',
                'location_name' => 'Aya Suzuki'
            ]
        );
        RetailAccountingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Accounting party 3 · Wei Sato · Orchardlane'],
            [
                'shopper_name' => 'Retail Accounting party 3 · Wei Sato · Orchardlane',
                'loyalty_code' => 'Jakarta Loyalty code 3',
                'visit_count' => 53,
                'preferred_aisle' => 'Jakarta Preferred aisle 3',
                'opened_on' => '2026-12-17',
                'location_name' => 'Wei Sato'
            ]
        );
        RetailAccountingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Accounting party 4 · Haruto Suzuki · Orchardlane'],
            [
                'shopper_name' => 'Retail Accounting party 4 · Haruto Suzuki · Orchardlane',
                'loyalty_code' => 'Jakarta Loyalty code 4',
                'visit_count' => 58,
                'preferred_aisle' => 'Jakarta Preferred aisle 4',
                'opened_on' => '2026-12-18',
                'location_name' => 'Haruto Suzuki'
            ]
        );
        RetailAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Accounting cash 1 · Linh Sato · Orchardlane'],
            [
                'money_title' => 'Retail Accounting cash 1 · Linh Sato · Orchardlane',
                'payer_name' => 'Linh Sato',
                'money_state' => 'draft',
                'reference_code' => 'Jakarta Reference 1',
                'currency_code' => 'Jakarta Currency 1',
                'money_note' => 'Retail Accounting cash 1 · Linh Sato · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 841.00 IDR. It belongs on the Money · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Accounting cash 2 · Jiwoo Suzuki · Orchardlane'],
            [
                'money_title' => 'Retail Accounting cash 2 · Jiwoo Suzuki · Orchardlane',
                'payer_name' => 'Jiwoo Suzuki',
                'money_state' => 'sent',
                'reference_code' => 'Jakarta Reference 2',
                'currency_code' => 'Jakarta Currency 2',
                'money_note' => 'Retail Accounting cash 2 · Jiwoo Suzuki · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 865.00 IDR. It belongs on the Money · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Accounting cash 3 · An Sato · Orchardlane'],
            [
                'money_title' => 'Retail Accounting cash 3 · An Sato · Orchardlane',
                'payer_name' => 'An Sato',
                'money_state' => 'partial',
                'reference_code' => 'Jakarta Reference 3',
                'currency_code' => 'Jakarta Currency 3',
                'money_note' => 'Retail Accounting cash 3 · An Sato · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 889.00 IDR. It belongs on the Money · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Accounting cash 4 · Riku Suzuki · Orchardlane'],
            [
                'money_title' => 'Retail Accounting cash 4 · Riku Suzuki · Orchardlane',
                'payer_name' => 'Riku Suzuki',
                'money_state' => 'paid',
                'reference_code' => 'Jakarta Reference 4',
                'currency_code' => 'Jakarta Currency 4',
                'money_note' => 'Retail Accounting cash 4 · Riku Suzuki · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 913.00 IDR. It belongs on the Money · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Accounting crew 1 · Hana Sato Orchardlane · Orchardlane'],
            [
                'crew_name' => 'Retail Accounting crew 1 · Hana Sato Orchardlane · Orchardlane',
                'shift_name' => 'open',
                'hourly_rate' => 852.00,
                'hired_on' => '2026-12-15',
                'station_name' => 'Hana Sato Orchardlane',
                'skill_name' => 'Hana Sato Orchardlane'
            ]
        );
        RetailAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Accounting crew 2 · Kenji Suzuki Orchardlane · Orchardlane'],
            [
                'crew_name' => 'Retail Accounting crew 2 · Kenji Suzuki Orchardlane · Orchardlane',
                'shift_name' => 'mid',
                'hourly_rate' => 876.00,
                'hired_on' => '2026-12-16',
                'station_name' => 'Kenji Suzuki Orchardlane',
                'skill_name' => 'Kenji Suzuki Orchardlane'
            ]
        );
        RetailAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Accounting crew 3 · Mei Sato Orchardlane · Orchardlane'],
            [
                'crew_name' => 'Retail Accounting crew 3 · Mei Sato Orchardlane · Orchardlane',
                'shift_name' => 'close',
                'hourly_rate' => 900.00,
                'hired_on' => '2026-12-17',
                'station_name' => 'Mei Sato Orchardlane',
                'skill_name' => 'Mei Sato Orchardlane'
            ]
        );
        RetailAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Accounting crew 4 · Sora Suzuki Orchardlane · Orchardlane'],
            [
                'crew_name' => 'Retail Accounting crew 4 · Sora Suzuki Orchardlane · Orchardlane',
                'shift_name' => 'night',
                'hourly_rate' => 924.00,
                'hired_on' => '2026-12-18',
                'station_name' => 'Sora Suzuki Orchardlane',
                'skill_name' => 'Sora Suzuki Orchardlane'
            ]
        );
        RetailAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Accounting supply 1 · Minh Sato Orchardlane · Orchardlane'],
            [
                'supplier_name' => 'Retail Accounting supply 1 · Minh Sato Orchardlane · Orchardlane',
                'sku_code' => 'Jakarta Supplier SKU 1',
                'pack_qty' => 43,
                'contract_until' => '2026-12-15',
                'quality_ok' => true,
                'currency_code' => 'Jakarta Currency 1'
            ]
        );
        RetailAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Accounting supply 2 · Aya Suzuki Orchardlane · Orchardlane'],
            [
                'supplier_name' => 'Retail Accounting supply 2 · Aya Suzuki Orchardlane · Orchardlane',
                'sku_code' => 'Jakarta Supplier SKU 2',
                'pack_qty' => 48,
                'contract_until' => '2026-12-16',
                'quality_ok' => false,
                'currency_code' => 'Jakarta Currency 2'
            ]
        );
        RetailAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Accounting supply 3 · Wei Sato Orchardlane · Orchardlane'],
            [
                'supplier_name' => 'Retail Accounting supply 3 · Wei Sato Orchardlane · Orchardlane',
                'sku_code' => 'Jakarta Supplier SKU 3',
                'pack_qty' => 53,
                'contract_until' => '2026-12-17',
                'quality_ok' => true,
                'currency_code' => 'Jakarta Currency 3'
            ]
        );
        RetailAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Accounting supply 4 · Haruto Suzuki Orchardlane · Orchardlane'],
            [
                'supplier_name' => 'Retail Accounting supply 4 · Haruto Suzuki Orchardlane · Orchardlane',
                'sku_code' => 'Jakarta Supplier SKU 4',
                'pack_qty' => 58,
                'contract_until' => '2026-12-18',
                'quality_ok' => false,
                'currency_code' => 'Jakarta Currency 4'
            ]
        );
        RetailAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Accounting diary 1 · Linh Sato Orchardlane · Orchardlane'],
            [
                'entry_title' => 'Retail Accounting diary 1 · Linh Sato Orchardlane · Orchardlane',
                'happened_at' => '2026-12-15 08:15:00',
                'location_name' => 'Linh Sato Orchardlane',
                'severity' => 'info',
                'witness_name' => 'Linh Sato Orchardlane',
                'diary_note' => 'Retail Accounting diary 1 · Linh Sato Orchardlane · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 874.00 IDR. It belongs on the Diary · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Accounting diary 2 · Jiwoo Suzuki Orchardlane · Orchardlane'],
            [
                'entry_title' => 'Retail Accounting diary 2 · Jiwoo Suzuki Orchardlane · Orchardlane',
                'happened_at' => '2026-12-16 09:15:00',
                'location_name' => 'Jiwoo Suzuki Orchardlane',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Suzuki Orchardlane',
                'diary_note' => 'Retail Accounting diary 2 · Jiwoo Suzuki Orchardlane · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 898.00 IDR. It belongs on the Diary · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Accounting diary 3 · An Sato Orchardlane · Orchardlane'],
            [
                'entry_title' => 'Retail Accounting diary 3 · An Sato Orchardlane · Orchardlane',
                'happened_at' => '2026-12-17 10:15:00',
                'location_name' => 'An Sato Orchardlane',
                'severity' => 'act',
                'witness_name' => 'An Sato Orchardlane',
                'diary_note' => 'Retail Accounting diary 3 · An Sato Orchardlane · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 922.00 IDR. It belongs on the Diary · Orchardlane book and is not reused by another application.'
            ]
        );
        RetailAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Accounting diary 4 · Riku Suzuki Orchardlane · Orchardlane'],
            [
                'entry_title' => 'Retail Accounting diary 4 · Riku Suzuki Orchardlane · Orchardlane',
                'happened_at' => '2026-12-18 11:15:00',
                'location_name' => 'Riku Suzuki Orchardlane',
                'severity' => 'stop',
                'witness_name' => 'Riku Suzuki Orchardlane',
                'diary_note' => 'Retail Accounting diary 4 · Riku Suzuki Orchardlane · Orchardlane is a retail row for Orchardlane in Jakarta, Indonesia. The amount on this row is 946.00 IDR. It belongs on the Diary · Orchardlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-accounting-open'],
            [
                'title' => 'How Orchardlane opens Retail Accounting',
                'excerpt' => 'Retail Accounting is the operating desk Orchardlane uses in Jakarta for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Orchardlane in Jakarta runs Retail Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-accounting-monday'],
            [
                'title' => 'Retail Accounting Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Accounting, then Money · Orchardlane, then Diary · Orchardlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
