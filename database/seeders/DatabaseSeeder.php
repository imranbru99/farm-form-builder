<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmFormBuilderRecord;
use App\Models\FarmFormBuilderParty;
use App\Models\FarmFormBuilderCash;
use App\Models\FarmFormBuilderCrew;
use App\Models\FarmFormBuilderSupply;
use App\Models\FarmFormBuilderDiary;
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
                'name' => 'Beaconpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000528',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-form-builder.test'],
            [
                'name' => 'Elena Lind Beaconpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000005281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-form-builder.test'],
            [
                'name' => 'Jonas Keller Beaconpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000005282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconpost',
            'legal_name' => 'Beaconpost Farm Form Builder',
            'tagline' => 'Farm Form Builder in Oslo',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '628 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000528',
            'company_email' => 'hello@farm-form-builder.test',
            'whatsapp' => '4700000528',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'BEAC-0528',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmFormBuilderRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Form Builder record 1 · Elena Lind Beaconpost · Beaconpost'],
            [
                'field_code' => 'Farm Form Builder record 1 · Elena Lind Beaconpost · Beaconpost',
                'crop_name' => 'Elena Lind Beaconpost',
                'irrigated' => true,
                'external_ref' => 'Oslo External reference 1',
                'renewal_on' => '2026-12-16',
                'sequence_no' => 80
            ]
        );
        FarmFormBuilderRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Form Builder record 2 · Jonas Keller Beaconpost · Beaconpost'],
            [
                'field_code' => 'Farm Form Builder record 2 · Jonas Keller Beaconpost · Beaconpost',
                'crop_name' => 'Jonas Keller Beaconpost',
                'irrigated' => false,
                'external_ref' => 'Oslo External reference 2',
                'renewal_on' => '2026-12-17',
                'sequence_no' => 85
            ]
        );
        FarmFormBuilderRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Form Builder record 3 · Ines Lind Beaconpost · Beaconpost'],
            [
                'field_code' => 'Farm Form Builder record 3 · Ines Lind Beaconpost · Beaconpost',
                'crop_name' => 'Ines Lind Beaconpost',
                'irrigated' => true,
                'external_ref' => 'Oslo External reference 3',
                'renewal_on' => '2026-12-18',
                'sequence_no' => 90
            ]
        );
        FarmFormBuilderRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Form Builder record 4 · Hugo Keller Beaconpost · Beaconpost'],
            [
                'field_code' => 'Farm Form Builder record 4 · Hugo Keller Beaconpost · Beaconpost',
                'crop_name' => 'Hugo Keller Beaconpost',
                'irrigated' => false,
                'external_ref' => 'Oslo External reference 4',
                'renewal_on' => '2026-12-19',
                'sequence_no' => 5
            ]
        );
        FarmFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Farm Form Builder party 1 · Greta Lind Beaconpost · Beaconpost'],
            [
                'account_name' => 'Farm Form Builder party 1 · Greta Lind Beaconpost · Beaconpost',
                'contact_name' => 'Greta Lind Beaconpost',
                'account_note' => 'Farm Form Builder party 1 · Greta Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 483.00 NOK. It belongs on the Accounts · Farm Form Builder book and is not reused by another application.',
                'reference_code' => 'Oslo Reference 1',
                'handler_name' => 'Greta Lind Beaconpost',
                'sequence_no' => 80
            ]
        );
        FarmFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Farm Form Builder party 2 · Luca Keller Beaconpost · Beaconpost'],
            [
                'account_name' => 'Farm Form Builder party 2 · Luca Keller Beaconpost · Beaconpost',
                'contact_name' => 'Luca Keller Beaconpost',
                'account_note' => 'Farm Form Builder party 2 · Luca Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 507.00 NOK. It belongs on the Accounts · Farm Form Builder book and is not reused by another application.',
                'reference_code' => 'Oslo Reference 2',
                'handler_name' => 'Luca Keller Beaconpost',
                'sequence_no' => 85
            ]
        );
        FarmFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Farm Form Builder party 3 · Freya Lind Beaconpost · Beaconpost'],
            [
                'account_name' => 'Farm Form Builder party 3 · Freya Lind Beaconpost · Beaconpost',
                'contact_name' => 'Freya Lind Beaconpost',
                'account_note' => 'Farm Form Builder party 3 · Freya Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 531.00 NOK. It belongs on the Accounts · Farm Form Builder book and is not reused by another application.',
                'reference_code' => 'Oslo Reference 3',
                'handler_name' => 'Freya Lind Beaconpost',
                'sequence_no' => 90
            ]
        );
        FarmFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Farm Form Builder party 4 · Mateo Keller Beaconpost · Beaconpost'],
            [
                'account_name' => 'Farm Form Builder party 4 · Mateo Keller Beaconpost · Beaconpost',
                'contact_name' => 'Mateo Keller Beaconpost',
                'account_note' => 'Farm Form Builder party 4 · Mateo Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 555.00 NOK. It belongs on the Accounts · Farm Form Builder book and is not reused by another application.',
                'reference_code' => 'Oslo Reference 4',
                'handler_name' => 'Mateo Keller Beaconpost',
                'sequence_no' => 5
            ]
        );
        FarmFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Farm Form Builder cash 1 · Clara Lind Beaconpost · Beaconpost'],
            [
                'money_title' => 'Farm Form Builder cash 1 · Clara Lind Beaconpost · Beaconpost',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'receipt_sent' => true,
                'currency_code' => 'Oslo Currency 1',
                'money_note' => 'Farm Form Builder cash 1 · Clara Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 494.00 NOK. It belongs on the Money · Beaconpost book and is not reused by another application.'
            ]
        );
        FarmFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Farm Form Builder cash 2 · Soren Keller Beaconpost · Beaconpost'],
            [
                'money_title' => 'Farm Form Builder cash 2 · Soren Keller Beaconpost · Beaconpost',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'receipt_sent' => false,
                'currency_code' => 'Oslo Currency 2',
                'money_note' => 'Farm Form Builder cash 2 · Soren Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 518.00 NOK. It belongs on the Money · Beaconpost book and is not reused by another application.'
            ]
        );
        FarmFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Farm Form Builder cash 3 · Petra Lind Beaconpost · Beaconpost'],
            [
                'money_title' => 'Farm Form Builder cash 3 · Petra Lind Beaconpost · Beaconpost',
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'receipt_sent' => true,
                'currency_code' => 'Oslo Currency 3',
                'money_note' => 'Farm Form Builder cash 3 · Petra Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 542.00 NOK. It belongs on the Money · Beaconpost book and is not reused by another application.'
            ]
        );
        FarmFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Farm Form Builder cash 4 · Nolan Keller Beaconpost · Beaconpost'],
            [
                'money_title' => 'Farm Form Builder cash 4 · Nolan Keller Beaconpost · Beaconpost',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'receipt_sent' => false,
                'currency_code' => 'Oslo Currency 4',
                'money_note' => 'Farm Form Builder cash 4 · Nolan Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 566.00 NOK. It belongs on the Money · Beaconpost book and is not reused by another application.'
            ]
        );
        FarmFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Form Builder crew 1 · Elena Lind Beaconpost · Beaconpost'],
            [
                'crew_name' => 'Farm Form Builder crew 1 · Elena Lind Beaconpost · Beaconpost',
                'shift_name' => 'open',
                'phone_no' => 'Oslo Phone 1',
                'station_name' => 'Elena Lind Beaconpost',
                'overtime_ok' => true,
                'language_name' => 'Elena Lind Beaconpost'
            ]
        );
        FarmFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Form Builder crew 2 · Jonas Keller Beaconpost · Beaconpost'],
            [
                'crew_name' => 'Farm Form Builder crew 2 · Jonas Keller Beaconpost · Beaconpost',
                'shift_name' => 'mid',
                'phone_no' => 'Oslo Phone 2',
                'station_name' => 'Jonas Keller Beaconpost',
                'overtime_ok' => false,
                'language_name' => 'Jonas Keller Beaconpost'
            ]
        );
        FarmFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Form Builder crew 3 · Ines Lind Beaconpost · Beaconpost'],
            [
                'crew_name' => 'Farm Form Builder crew 3 · Ines Lind Beaconpost · Beaconpost',
                'shift_name' => 'close',
                'phone_no' => 'Oslo Phone 3',
                'station_name' => 'Ines Lind Beaconpost',
                'overtime_ok' => true,
                'language_name' => 'Ines Lind Beaconpost'
            ]
        );
        FarmFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Form Builder crew 4 · Hugo Keller Beaconpost · Beaconpost'],
            [
                'crew_name' => 'Farm Form Builder crew 4 · Hugo Keller Beaconpost · Beaconpost',
                'shift_name' => 'night',
                'phone_no' => 'Oslo Phone 4',
                'station_name' => 'Hugo Keller Beaconpost',
                'overtime_ok' => false,
                'language_name' => 'Hugo Keller Beaconpost'
            ]
        );
        FarmFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Form Builder supply 1 · Greta Lind Beaconpost · Beaconpost'],
            [
                'supplier_name' => 'Farm Form Builder supply 1 · Greta Lind Beaconpost · Beaconpost',
                'sku_code' => 'Oslo Supplier SKU 1',
                'lead_days' => 80,
                'min_order' => 80,
                'contract_until' => '2026-12-16',
                'currency_code' => 'Oslo Currency 1'
            ]
        );
        FarmFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Form Builder supply 2 · Luca Keller Beaconpost · Beaconpost'],
            [
                'supplier_name' => 'Farm Form Builder supply 2 · Luca Keller Beaconpost · Beaconpost',
                'sku_code' => 'Oslo Supplier SKU 2',
                'lead_days' => 85,
                'min_order' => 85,
                'contract_until' => '2026-12-17',
                'currency_code' => 'Oslo Currency 2'
            ]
        );
        FarmFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Form Builder supply 3 · Freya Lind Beaconpost · Beaconpost'],
            [
                'supplier_name' => 'Farm Form Builder supply 3 · Freya Lind Beaconpost · Beaconpost',
                'sku_code' => 'Oslo Supplier SKU 3',
                'lead_days' => 90,
                'min_order' => 90,
                'contract_until' => '2026-12-18',
                'currency_code' => 'Oslo Currency 3'
            ]
        );
        FarmFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Form Builder supply 4 · Mateo Keller Beaconpost · Beaconpost'],
            [
                'supplier_name' => 'Farm Form Builder supply 4 · Mateo Keller Beaconpost · Beaconpost',
                'sku_code' => 'Oslo Supplier SKU 4',
                'lead_days' => 5,
                'min_order' => 5,
                'contract_until' => '2026-12-19',
                'currency_code' => 'Oslo Currency 4'
            ]
        );
        FarmFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Form Builder diary 1 · Clara Lind Beaconpost · Beaconpost'],
            [
                'entry_title' => 'Farm Form Builder diary 1 · Clara Lind Beaconpost · Beaconpost',
                'happened_at' => '2026-12-16 08:15:00',
                'entry_body' => 'Farm Form Builder diary 1 · Clara Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 527.00 NOK. It belongs on the Diary · Beaconpost book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 527.00,
                'next_step' => 'Oslo Next step 1'
            ]
        );
        FarmFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Form Builder diary 2 · Soren Keller Beaconpost · Beaconpost'],
            [
                'entry_title' => 'Farm Form Builder diary 2 · Soren Keller Beaconpost · Beaconpost',
                'happened_at' => '2026-12-17 09:15:00',
                'entry_body' => 'Farm Form Builder diary 2 · Soren Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 551.00 NOK. It belongs on the Diary · Beaconpost book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 551.00,
                'next_step' => 'Oslo Next step 2'
            ]
        );
        FarmFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Form Builder diary 3 · Petra Lind Beaconpost · Beaconpost'],
            [
                'entry_title' => 'Farm Form Builder diary 3 · Petra Lind Beaconpost · Beaconpost',
                'happened_at' => '2026-12-18 10:15:00',
                'entry_body' => 'Farm Form Builder diary 3 · Petra Lind Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 575.00 NOK. It belongs on the Diary · Beaconpost book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 575.00,
                'next_step' => 'Oslo Next step 3'
            ]
        );
        FarmFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Form Builder diary 4 · Nolan Keller Beaconpost · Beaconpost'],
            [
                'entry_title' => 'Farm Form Builder diary 4 · Nolan Keller Beaconpost · Beaconpost',
                'happened_at' => '2026-12-19 11:15:00',
                'entry_body' => 'Farm Form Builder diary 4 · Nolan Keller Beaconpost · Beaconpost is a agriculture row for Beaconpost in Oslo, Norway. The amount on this row is 599.00 NOK. It belongs on the Diary · Beaconpost book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 599.00,
                'next_step' => 'Oslo Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-form-builder-open'],
            [
                'title' => 'How Beaconpost opens Farm Form Builder',
                'excerpt' => 'For agriculture in Oslo, Beaconpost uses Farm Form Builder instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Beaconpost in Oslo runs Farm Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-form-builder-monday'],
            [
                'title' => 'Farm Form Builder Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Form Builder, then Money · Beaconpost, then Diary · Beaconpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
