<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogFarmRecord;
use App\Models\AuditLogFarmParty;
use App\Models\AuditLogFarmCash;
use App\Models\AuditLogFarmCrew;
use App\Models\AuditLogFarmSupply;
use App\Models\AuditLogFarmDiary;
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
                'name' => 'Hearthpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000534',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-farm.test'],
            [
                'name' => 'Omar Hassan Hearthpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000005341',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-farm.test'],
            [
                'name' => 'Layla Aziz Hearthpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000005342',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthpost',
            'legal_name' => 'Hearthpost Audit Log Farm',
            'tagline' => 'Audit Log Farm in Cairo',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '634 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000534',
            'company_email' => 'hello@audit-log-farm.test',
            'whatsapp' => '2000000534',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'HEAR-0534',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Audit Log Farm record 1 · Omar Hassan Hearthpost · Hearthpost'],
            [
                'field_code' => 'Audit Log Farm record 1 · Omar Hassan Hearthpost · Hearthpost',
                'crop_name' => 'Omar Hassan Hearthpost',
                'field_note' => 'Audit Log Farm record 1 · Omar Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 586.00 EGP. It belongs on the Audit Log Farm book and is not reused by another application.',
                'reference_code' => 'Cairo Reference 1',
                'quantity_count' => 86,
                'window_end' => '2026-12-22 08:15:00'
            ]
        );
        AuditLogFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Audit Log Farm record 2 · Layla Aziz Hearthpost · Hearthpost'],
            [
                'field_code' => 'Audit Log Farm record 2 · Layla Aziz Hearthpost · Hearthpost',
                'crop_name' => 'Layla Aziz Hearthpost',
                'field_note' => 'Audit Log Farm record 2 · Layla Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 610.00 EGP. It belongs on the Audit Log Farm book and is not reused by another application.',
                'reference_code' => 'Cairo Reference 2',
                'quantity_count' => 91,
                'window_end' => '2026-12-23 09:15:00'
            ]
        );
        AuditLogFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Audit Log Farm record 3 · Hassan Hassan Hearthpost · Hearthpost'],
            [
                'field_code' => 'Audit Log Farm record 3 · Hassan Hassan Hearthpost · Hearthpost',
                'crop_name' => 'Hassan Hassan Hearthpost',
                'field_note' => 'Audit Log Farm record 3 · Hassan Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 634.00 EGP. It belongs on the Audit Log Farm book and is not reused by another application.',
                'reference_code' => 'Cairo Reference 3',
                'quantity_count' => 6,
                'window_end' => '2026-12-24 10:15:00'
            ]
        );
        AuditLogFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Audit Log Farm record 4 · Yara Aziz Hearthpost · Hearthpost'],
            [
                'field_code' => 'Audit Log Farm record 4 · Yara Aziz Hearthpost · Hearthpost',
                'crop_name' => 'Yara Aziz Hearthpost',
                'field_note' => 'Audit Log Farm record 4 · Yara Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 658.00 EGP. It belongs on the Audit Log Farm book and is not reused by another application.',
                'reference_code' => 'Cairo Reference 4',
                'quantity_count' => 11,
                'window_end' => '2026-12-25 11:15:00'
            ]
        );
        AuditLogFarmParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Farm party 1 · Karim Hassan Hearthpost · Hearthpost'],
            [
                'account_name' => 'Audit Log Farm party 1 · Karim Hassan Hearthpost · Hearthpost',
                'contact_name' => 'Karim Hassan Hearthpost',
                'account_note' => 'Audit Log Farm party 1 · Karim Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 597.00 EGP. It belongs on the Accounts · Audit Log Farm book and is not reused by another application.',
                'owner_name' => 'Karim Hassan Hearthpost',
                'channel_name' => 'Karim Hassan Hearthpost',
                'approved_flag' => true
            ]
        );
        AuditLogFarmParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Farm party 2 · Hiba Aziz Hearthpost · Hearthpost'],
            [
                'account_name' => 'Audit Log Farm party 2 · Hiba Aziz Hearthpost · Hearthpost',
                'contact_name' => 'Hiba Aziz Hearthpost',
                'account_note' => 'Audit Log Farm party 2 · Hiba Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 621.00 EGP. It belongs on the Accounts · Audit Log Farm book and is not reused by another application.',
                'owner_name' => 'Hiba Aziz Hearthpost',
                'channel_name' => 'Hiba Aziz Hearthpost',
                'approved_flag' => false
            ]
        );
        AuditLogFarmParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Farm party 3 · Samir Hassan Hearthpost · Hearthpost'],
            [
                'account_name' => 'Audit Log Farm party 3 · Samir Hassan Hearthpost · Hearthpost',
                'contact_name' => 'Samir Hassan Hearthpost',
                'account_note' => 'Audit Log Farm party 3 · Samir Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 645.00 EGP. It belongs on the Accounts · Audit Log Farm book and is not reused by another application.',
                'owner_name' => 'Samir Hassan Hearthpost',
                'channel_name' => 'Samir Hassan Hearthpost',
                'approved_flag' => true
            ]
        );
        AuditLogFarmParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Farm party 4 · Dina Aziz Hearthpost · Hearthpost'],
            [
                'account_name' => 'Audit Log Farm party 4 · Dina Aziz Hearthpost · Hearthpost',
                'contact_name' => 'Dina Aziz Hearthpost',
                'account_note' => 'Audit Log Farm party 4 · Dina Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 669.00 EGP. It belongs on the Accounts · Audit Log Farm book and is not reused by another application.',
                'owner_name' => 'Dina Aziz Hearthpost',
                'channel_name' => 'Dina Aziz Hearthpost',
                'approved_flag' => false
            ]
        );
        AuditLogFarmCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Farm cash 1 · Rashid Hassan Hearthpost · Hearthpost'],
            [
                'money_title' => 'Audit Log Farm cash 1 · Rashid Hassan Hearthpost · Hearthpost',
                'issued_on' => '2026-12-22',
                'net_amount' => 608.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true
            ]
        );
        AuditLogFarmCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Farm cash 2 · Salma Aziz Hearthpost · Hearthpost'],
            [
                'money_title' => 'Audit Log Farm cash 2 · Salma Aziz Hearthpost · Hearthpost',
                'issued_on' => '2026-12-23',
                'net_amount' => 632.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false
            ]
        );
        AuditLogFarmCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Farm cash 3 · Farid Hassan Hearthpost · Hearthpost'],
            [
                'money_title' => 'Audit Log Farm cash 3 · Farid Hassan Hearthpost · Hearthpost',
                'issued_on' => '2026-12-24',
                'net_amount' => 656.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true
            ]
        );
        AuditLogFarmCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Farm cash 4 · Amira Aziz Hearthpost · Hearthpost'],
            [
                'money_title' => 'Audit Log Farm cash 4 · Amira Aziz Hearthpost · Hearthpost',
                'issued_on' => '2026-12-25',
                'net_amount' => 680.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false
            ]
        );
        AuditLogFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Farm crew 1 · Omar Hassan Hearthpost · Hearthpost'],
            [
                'crew_name' => 'Audit Log Farm crew 1 · Omar Hassan Hearthpost · Hearthpost',
                'shift_name' => 'open',
                'hired_on' => '2026-12-22',
                'active_crew' => true,
                'badge_code' => 'Cairo Badge 1',
                'language_name' => 'Omar Hassan Hearthpost'
            ]
        );
        AuditLogFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Farm crew 2 · Layla Aziz Hearthpost · Hearthpost'],
            [
                'crew_name' => 'Audit Log Farm crew 2 · Layla Aziz Hearthpost · Hearthpost',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-23',
                'active_crew' => false,
                'badge_code' => 'Cairo Badge 2',
                'language_name' => 'Layla Aziz Hearthpost'
            ]
        );
        AuditLogFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Farm crew 3 · Hassan Hassan Hearthpost · Hearthpost'],
            [
                'crew_name' => 'Audit Log Farm crew 3 · Hassan Hassan Hearthpost · Hearthpost',
                'shift_name' => 'close',
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'badge_code' => 'Cairo Badge 3',
                'language_name' => 'Hassan Hassan Hearthpost'
            ]
        );
        AuditLogFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Farm crew 4 · Yara Aziz Hearthpost · Hearthpost'],
            [
                'crew_name' => 'Audit Log Farm crew 4 · Yara Aziz Hearthpost · Hearthpost',
                'shift_name' => 'night',
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'badge_code' => 'Cairo Badge 4',
                'language_name' => 'Yara Aziz Hearthpost'
            ]
        );
        AuditLogFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Farm supply 1 · Karim Hassan Hearthpost · Hearthpost'],
            [
                'supplier_name' => 'Audit Log Farm supply 1 · Karim Hassan Hearthpost · Hearthpost',
                'sku_code' => 'Cairo Supplier SKU 1',
                'next_delivery' => '2026-12-22',
                'contract_until' => '2026-12-22',
                'supply_note' => 'Audit Log Farm supply 1 · Karim Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 630.00 EGP. It belongs on the Suppliers · Audit Log Farm book and is not reused by another application.',
                'tax_number' => 'Cairo Tax number 1'
            ]
        );
        AuditLogFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Farm supply 2 · Hiba Aziz Hearthpost · Hearthpost'],
            [
                'supplier_name' => 'Audit Log Farm supply 2 · Hiba Aziz Hearthpost · Hearthpost',
                'sku_code' => 'Cairo Supplier SKU 2',
                'next_delivery' => '2026-12-23',
                'contract_until' => '2026-12-23',
                'supply_note' => 'Audit Log Farm supply 2 · Hiba Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 654.00 EGP. It belongs on the Suppliers · Audit Log Farm book and is not reused by another application.',
                'tax_number' => 'Cairo Tax number 2'
            ]
        );
        AuditLogFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Farm supply 3 · Samir Hassan Hearthpost · Hearthpost'],
            [
                'supplier_name' => 'Audit Log Farm supply 3 · Samir Hassan Hearthpost · Hearthpost',
                'sku_code' => 'Cairo Supplier SKU 3',
                'next_delivery' => '2026-12-24',
                'contract_until' => '2026-12-24',
                'supply_note' => 'Audit Log Farm supply 3 · Samir Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 678.00 EGP. It belongs on the Suppliers · Audit Log Farm book and is not reused by another application.',
                'tax_number' => 'Cairo Tax number 3'
            ]
        );
        AuditLogFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Farm supply 4 · Dina Aziz Hearthpost · Hearthpost'],
            [
                'supplier_name' => 'Audit Log Farm supply 4 · Dina Aziz Hearthpost · Hearthpost',
                'sku_code' => 'Cairo Supplier SKU 4',
                'next_delivery' => '2026-12-25',
                'contract_until' => '2026-12-25',
                'supply_note' => 'Audit Log Farm supply 4 · Dina Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 702.00 EGP. It belongs on the Suppliers · Audit Log Farm book and is not reused by another application.',
                'tax_number' => 'Cairo Tax number 4'
            ]
        );
        AuditLogFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Farm diary 1 · Rashid Hassan Hearthpost · Hearthpost'],
            [
                'entry_title' => 'Audit Log Farm diary 1 · Rashid Hassan Hearthpost · Hearthpost',
                'happened_at' => '2026-12-22 08:15:00',
                'attachment_ref' => 'Cairo File reference 1',
                'cost_impact' => 641.00,
                'public_flag' => true,
                'diary_note' => 'Audit Log Farm diary 1 · Rashid Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 641.00 EGP. It belongs on the Diary · Hearthpost book and is not reused by another application.'
            ]
        );
        AuditLogFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Farm diary 2 · Salma Aziz Hearthpost · Hearthpost'],
            [
                'entry_title' => 'Audit Log Farm diary 2 · Salma Aziz Hearthpost · Hearthpost',
                'happened_at' => '2026-12-23 09:15:00',
                'attachment_ref' => 'Cairo File reference 2',
                'cost_impact' => 665.00,
                'public_flag' => false,
                'diary_note' => 'Audit Log Farm diary 2 · Salma Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 665.00 EGP. It belongs on the Diary · Hearthpost book and is not reused by another application.'
            ]
        );
        AuditLogFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Farm diary 3 · Farid Hassan Hearthpost · Hearthpost'],
            [
                'entry_title' => 'Audit Log Farm diary 3 · Farid Hassan Hearthpost · Hearthpost',
                'happened_at' => '2026-12-24 10:15:00',
                'attachment_ref' => 'Cairo File reference 3',
                'cost_impact' => 689.00,
                'public_flag' => true,
                'diary_note' => 'Audit Log Farm diary 3 · Farid Hassan Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 689.00 EGP. It belongs on the Diary · Hearthpost book and is not reused by another application.'
            ]
        );
        AuditLogFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Farm diary 4 · Amira Aziz Hearthpost · Hearthpost'],
            [
                'entry_title' => 'Audit Log Farm diary 4 · Amira Aziz Hearthpost · Hearthpost',
                'happened_at' => '2026-12-25 11:15:00',
                'attachment_ref' => 'Cairo File reference 4',
                'cost_impact' => 713.00,
                'public_flag' => false,
                'diary_note' => 'Audit Log Farm diary 4 · Amira Aziz Hearthpost · Hearthpost is a agriculture row for Hearthpost in Cairo, Egypt. The amount on this row is 713.00 EGP. It belongs on the Diary · Hearthpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-farm-open'],
            [
                'title' => 'How Hearthpost opens Audit Log Farm',
                'excerpt' => 'Cairo is where Hearthpost put Audit Log Farm. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Hearthpost in Cairo runs Audit Log Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-farm-monday'],
            [
                'title' => 'Audit Log Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Audit Log Farm, then Money · Hearthpost, then Diary · Hearthpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
