<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiCurrencyClinicRecord;
use App\Models\MultiCurrencyClinicParty;
use App\Models\MultiCurrencyClinicCash;
use App\Models\MultiCurrencyClinicCrew;
use App\Models\MultiCurrencyClinicSupply;
use App\Models\MultiCurrencyClinicDiary;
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
                'name' => 'Juniperandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000336',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-currency-clinic.test'],
            [
                'name' => 'Elena Rossi Juniperandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000003361',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-currency-clinic.test'],
            [
                'name' => 'Jonas Berg Juniperandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000003362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperandco',
            'legal_name' => 'Juniperandco Multi Currency Clinic',
            'tagline' => 'Multi Currency Clinic in Dublin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '436 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000336',
            'company_email' => 'hello@multi-currency-clinic.test',
            'whatsapp' => '35300000336',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'JUNI-0336',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiCurrencyClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Currency Clinic record 1 · Elena Rossi Juniperandco · Juniperandco'],
            [
                'chart_no' => 'Multi Currency Clinic record 1 · Elena Rossi Juniperandco · Juniperandco',
                'clinician_name' => 'Elena Rossi Juniperandco',
                'fee_amount' => 1624.00,
                'channel_name' => 'Elena Rossi Juniperandco',
                'window_end' => '2026-12-13 08:15:00',
                'tax_amount' => 1624.00
            ]
        );
        MultiCurrencyClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Currency Clinic record 2 · Jonas Berg Juniperandco · Juniperandco'],
            [
                'chart_no' => 'Multi Currency Clinic record 2 · Jonas Berg Juniperandco · Juniperandco',
                'clinician_name' => 'Jonas Berg Juniperandco',
                'fee_amount' => 1648.00,
                'channel_name' => 'Jonas Berg Juniperandco',
                'window_end' => '2026-12-14 09:15:00',
                'tax_amount' => 1648.00
            ]
        );
        MultiCurrencyClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Currency Clinic record 3 · Ines Rossi Juniperandco · Juniperandco'],
            [
                'chart_no' => 'Multi Currency Clinic record 3 · Ines Rossi Juniperandco · Juniperandco',
                'clinician_name' => 'Ines Rossi Juniperandco',
                'fee_amount' => 1672.00,
                'channel_name' => 'Ines Rossi Juniperandco',
                'window_end' => '2026-12-15 10:15:00',
                'tax_amount' => 1672.00
            ]
        );
        MultiCurrencyClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Currency Clinic record 4 · Hugo Berg Juniperandco · Juniperandco'],
            [
                'chart_no' => 'Multi Currency Clinic record 4 · Hugo Berg Juniperandco · Juniperandco',
                'clinician_name' => 'Hugo Berg Juniperandco',
                'fee_amount' => 1696.00,
                'channel_name' => 'Hugo Berg Juniperandco',
                'window_end' => '2026-12-16 11:15:00',
                'tax_amount' => 1696.00
            ]
        );
        MultiCurrencyClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Currency Clinic party 1 · Greta Rossi Juniperandco · Juniperandco'],
            [
                'patient_name' => 'Multi Currency Clinic party 1 · Greta Rossi Juniperandco · Juniperandco',
                'chart_no' => 'Dublin Chart 1',
                'visit_count' => 68,
                'consent_on_file' => true,
                'patient_note' => 'Multi Currency Clinic party 1 · Greta Rossi Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1635.00 EUR. It belongs on the Accounts · Multi Currency Clinic book and is not reused by another application.',
                'source_name' => 'Greta Rossi Juniperandco'
            ]
        );
        MultiCurrencyClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Currency Clinic party 2 · Luca Berg Juniperandco · Juniperandco'],
            [
                'patient_name' => 'Multi Currency Clinic party 2 · Luca Berg Juniperandco · Juniperandco',
                'chart_no' => 'Dublin Chart 2',
                'visit_count' => 73,
                'consent_on_file' => false,
                'patient_note' => 'Multi Currency Clinic party 2 · Luca Berg Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1659.00 EUR. It belongs on the Accounts · Multi Currency Clinic book and is not reused by another application.',
                'source_name' => 'Luca Berg Juniperandco'
            ]
        );
        MultiCurrencyClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Currency Clinic party 3 · Freya Rossi Juniperandco · Juniperandco'],
            [
                'patient_name' => 'Multi Currency Clinic party 3 · Freya Rossi Juniperandco · Juniperandco',
                'chart_no' => 'Dublin Chart 3',
                'visit_count' => 78,
                'consent_on_file' => true,
                'patient_note' => 'Multi Currency Clinic party 3 · Freya Rossi Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1683.00 EUR. It belongs on the Accounts · Multi Currency Clinic book and is not reused by another application.',
                'source_name' => 'Freya Rossi Juniperandco'
            ]
        );
        MultiCurrencyClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Currency Clinic party 4 · Mateo Berg Juniperandco · Juniperandco'],
            [
                'patient_name' => 'Multi Currency Clinic party 4 · Mateo Berg Juniperandco · Juniperandco',
                'chart_no' => 'Dublin Chart 4',
                'visit_count' => 83,
                'consent_on_file' => false,
                'patient_note' => 'Multi Currency Clinic party 4 · Mateo Berg Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1707.00 EUR. It belongs on the Accounts · Multi Currency Clinic book and is not reused by another application.',
                'source_name' => 'Mateo Berg Juniperandco'
            ]
        );
        MultiCurrencyClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Clinic cash 1 · Clara Rossi Juniperandco · Juniperandco'],
            [
                'reference_code' => 'Multi Currency Clinic cash 1 · Clara Rossi Juniperandco · Juniperandco',
                'chase_on' => '2026-12-13',
                'currency_code' => 'Dublin Currency 1',
                'issued_on' => '2026-12-13',
                'tax_amount' => 1646.00,
                'money_state' => 'draft'
            ]
        );
        MultiCurrencyClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Clinic cash 2 · Soren Berg Juniperandco · Juniperandco'],
            [
                'reference_code' => 'Multi Currency Clinic cash 2 · Soren Berg Juniperandco · Juniperandco',
                'chase_on' => '2026-12-14',
                'currency_code' => 'Dublin Currency 2',
                'issued_on' => '2026-12-14',
                'tax_amount' => 1670.00,
                'money_state' => 'sent'
            ]
        );
        MultiCurrencyClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Clinic cash 3 · Petra Rossi Juniperandco · Juniperandco'],
            [
                'reference_code' => 'Multi Currency Clinic cash 3 · Petra Rossi Juniperandco · Juniperandco',
                'chase_on' => '2026-12-15',
                'currency_code' => 'Dublin Currency 3',
                'issued_on' => '2026-12-15',
                'tax_amount' => 1694.00,
                'money_state' => 'partial'
            ]
        );
        MultiCurrencyClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Clinic cash 4 · Nolan Berg Juniperandco · Juniperandco'],
            [
                'reference_code' => 'Multi Currency Clinic cash 4 · Nolan Berg Juniperandco · Juniperandco',
                'chase_on' => '2026-12-16',
                'currency_code' => 'Dublin Currency 4',
                'issued_on' => '2026-12-16',
                'tax_amount' => 1718.00,
                'money_state' => 'paid'
            ]
        );
        MultiCurrencyClinicCrew::query()->updateOrCreate(
            ['badge_code' => 'Multi Currency Clinic crew 1 · Elena Rossi Juniperandco · Juniperandco'],
            [
                'badge_code' => 'Multi Currency Clinic crew 1 · Elena Rossi Juniperandco · Juniperandco',
                'language_name' => 'Elena Rossi Juniperandco',
                'shift_name' => 'open',
                'hours_week' => 68,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        MultiCurrencyClinicCrew::query()->updateOrCreate(
            ['badge_code' => 'Multi Currency Clinic crew 2 · Jonas Berg Juniperandco · Juniperandco'],
            [
                'badge_code' => 'Multi Currency Clinic crew 2 · Jonas Berg Juniperandco · Juniperandco',
                'language_name' => 'Jonas Berg Juniperandco',
                'shift_name' => 'mid',
                'hours_week' => 73,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        MultiCurrencyClinicCrew::query()->updateOrCreate(
            ['badge_code' => 'Multi Currency Clinic crew 3 · Ines Rossi Juniperandco · Juniperandco'],
            [
                'badge_code' => 'Multi Currency Clinic crew 3 · Ines Rossi Juniperandco · Juniperandco',
                'language_name' => 'Ines Rossi Juniperandco',
                'shift_name' => 'close',
                'hours_week' => 78,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        MultiCurrencyClinicCrew::query()->updateOrCreate(
            ['badge_code' => 'Multi Currency Clinic crew 4 · Hugo Berg Juniperandco · Juniperandco'],
            [
                'badge_code' => 'Multi Currency Clinic crew 4 · Hugo Berg Juniperandco · Juniperandco',
                'language_name' => 'Hugo Berg Juniperandco',
                'shift_name' => 'night',
                'hours_week' => 83,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        MultiCurrencyClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Currency Clinic supply 1 · Greta Rossi Juniperandco · Juniperandco'],
            [
                'sku_code' => 'Multi Currency Clinic supply 1 · Greta Rossi Juniperandco · Juniperandco',
                'preferred' => true,
                'min_order' => 68,
                'warehouse_name' => 'Greta Rossi Juniperandco',
                'tax_number' => 'Dublin Tax number 1',
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        MultiCurrencyClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Currency Clinic supply 2 · Luca Berg Juniperandco · Juniperandco'],
            [
                'sku_code' => 'Multi Currency Clinic supply 2 · Luca Berg Juniperandco · Juniperandco',
                'preferred' => false,
                'min_order' => 73,
                'warehouse_name' => 'Luca Berg Juniperandco',
                'tax_number' => 'Dublin Tax number 2',
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        MultiCurrencyClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Currency Clinic supply 3 · Freya Rossi Juniperandco · Juniperandco'],
            [
                'sku_code' => 'Multi Currency Clinic supply 3 · Freya Rossi Juniperandco · Juniperandco',
                'preferred' => true,
                'min_order' => 78,
                'warehouse_name' => 'Freya Rossi Juniperandco',
                'tax_number' => 'Dublin Tax number 3',
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        MultiCurrencyClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Currency Clinic supply 4 · Mateo Berg Juniperandco · Juniperandco'],
            [
                'sku_code' => 'Multi Currency Clinic supply 4 · Mateo Berg Juniperandco · Juniperandco',
                'preferred' => false,
                'min_order' => 83,
                'warehouse_name' => 'Mateo Berg Juniperandco',
                'tax_number' => 'Dublin Tax number 4',
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        MultiCurrencyClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Currency Clinic diary 1 · Clara Rossi Juniperandco · Juniperandco'],
            [
                'owner_name' => 'Multi Currency Clinic diary 1 · Clara Rossi Juniperandco · Juniperandco',
                'location_name' => 'Clara Rossi Juniperandco',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Multi Currency Clinic diary 1 · Clara Rossi Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1679.00 EUR. It belongs on the Diary · Juniperandco book and is not reused by another application.',
                'cost_impact' => 1679.00,
                'public_flag' => true
            ]
        );
        MultiCurrencyClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Currency Clinic diary 2 · Soren Berg Juniperandco · Juniperandco'],
            [
                'owner_name' => 'Multi Currency Clinic diary 2 · Soren Berg Juniperandco · Juniperandco',
                'location_name' => 'Soren Berg Juniperandco',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Multi Currency Clinic diary 2 · Soren Berg Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1703.00 EUR. It belongs on the Diary · Juniperandco book and is not reused by another application.',
                'cost_impact' => 1703.00,
                'public_flag' => false
            ]
        );
        MultiCurrencyClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Currency Clinic diary 3 · Petra Rossi Juniperandco · Juniperandco'],
            [
                'owner_name' => 'Multi Currency Clinic diary 3 · Petra Rossi Juniperandco · Juniperandco',
                'location_name' => 'Petra Rossi Juniperandco',
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Multi Currency Clinic diary 3 · Petra Rossi Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1727.00 EUR. It belongs on the Diary · Juniperandco book and is not reused by another application.',
                'cost_impact' => 1727.00,
                'public_flag' => true
            ]
        );
        MultiCurrencyClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Currency Clinic diary 4 · Nolan Berg Juniperandco · Juniperandco'],
            [
                'owner_name' => 'Multi Currency Clinic diary 4 · Nolan Berg Juniperandco · Juniperandco',
                'location_name' => 'Nolan Berg Juniperandco',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Multi Currency Clinic diary 4 · Nolan Berg Juniperandco · Juniperandco is a healthcare row for Juniperandco in Dublin, Ireland. The amount on this row is 1751.00 EUR. It belongs on the Diary · Juniperandco book and is not reused by another application.',
                'cost_impact' => 1751.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-currency-clinic-open'],
            [
                'title' => 'How Juniperandco opens Multi Currency Clinic',
                'excerpt' => 'Juniperandco in Dublin: For healthcare in Dublin, Juniperandco uses Multi Currency Clinic instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Juniperandco in Dublin runs Multi Currency Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-currency-clinic-monday'],
            [
                'title' => 'Multi Currency Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Multi Currency Clinic, then Money · Juniperandco, then Diary · Juniperandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
