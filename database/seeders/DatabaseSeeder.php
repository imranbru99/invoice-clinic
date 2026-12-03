<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceClinicRecord;
use App\Models\InvoiceClinicParty;
use App\Models\InvoiceClinicCash;
use App\Models\InvoiceClinicCrew;
use App\Models\InvoiceClinicSupply;
use App\Models\InvoiceClinicDiary;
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
                'name' => 'Silverandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000322',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-clinic.test'],
            [
                'name' => 'Elena Novak Silverandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000003221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-clinic.test'],
            [
                'name' => 'Jonas Vogel Silverandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000003222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverandco',
            'legal_name' => 'Silverandco Invoice Clinic',
            'tagline' => 'Invoice Clinic in Auckland',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '422 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000322',
            'company_email' => 'hello@invoice-clinic.test',
            'whatsapp' => '6400000322',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'SILV-0322',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceClinicRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Clinic record 1 · Elena Novak Silverandco · Silverandco'],
            [
                'invoice_no' => 'Invoice Clinic record 1 · Elena Novak Silverandco · Silverandco',
                'bill_to' => 'Auckland Bill to 1',
                'due_on' => '2026-12-26',
                'paid_in_full' => true,
                'consent_on_file' => true,
                'source_name' => 'Elena Novak Silverandco'
            ]
        );
        InvoiceClinicRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Clinic record 2 · Jonas Vogel Silverandco · Silverandco'],
            [
                'invoice_no' => 'Invoice Clinic record 2 · Jonas Vogel Silverandco · Silverandco',
                'bill_to' => 'Auckland Bill to 2',
                'due_on' => '2026-12-27',
                'paid_in_full' => false,
                'consent_on_file' => false,
                'source_name' => 'Jonas Vogel Silverandco'
            ]
        );
        InvoiceClinicRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Clinic record 3 · Ines Novak Silverandco · Silverandco'],
            [
                'invoice_no' => 'Invoice Clinic record 3 · Ines Novak Silverandco · Silverandco',
                'bill_to' => 'Auckland Bill to 3',
                'due_on' => '2026-12-01',
                'paid_in_full' => true,
                'consent_on_file' => true,
                'source_name' => 'Ines Novak Silverandco'
            ]
        );
        InvoiceClinicRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Clinic record 4 · Hugo Vogel Silverandco · Silverandco'],
            [
                'invoice_no' => 'Invoice Clinic record 4 · Hugo Vogel Silverandco · Silverandco',
                'bill_to' => 'Auckland Bill to 4',
                'due_on' => '2026-12-02',
                'paid_in_full' => false,
                'consent_on_file' => false,
                'source_name' => 'Hugo Vogel Silverandco'
            ]
        );
        InvoiceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Invoice Clinic party 1 · Greta Novak Silverandco · Silverandco'],
            [
                'patient_name' => 'Invoice Clinic party 1 · Greta Novak Silverandco · Silverandco',
                'chart_no' => 'Auckland Chart 1',
                'visit_count' => 54,
                'next_visit' => '2026-12-26',
                'since_on' => '2026-12-26',
                'renewal_on' => '2026-12-26'
            ]
        );
        InvoiceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Invoice Clinic party 2 · Luca Vogel Silverandco · Silverandco'],
            [
                'patient_name' => 'Invoice Clinic party 2 · Luca Vogel Silverandco · Silverandco',
                'chart_no' => 'Auckland Chart 2',
                'visit_count' => 59,
                'next_visit' => '2026-12-27',
                'since_on' => '2026-12-27',
                'renewal_on' => '2026-12-27'
            ]
        );
        InvoiceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Invoice Clinic party 3 · Freya Novak Silverandco · Silverandco'],
            [
                'patient_name' => 'Invoice Clinic party 3 · Freya Novak Silverandco · Silverandco',
                'chart_no' => 'Auckland Chart 3',
                'visit_count' => 64,
                'next_visit' => '2026-12-01',
                'since_on' => '2026-12-01',
                'renewal_on' => '2026-12-01'
            ]
        );
        InvoiceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Invoice Clinic party 4 · Mateo Vogel Silverandco · Silverandco'],
            [
                'patient_name' => 'Invoice Clinic party 4 · Mateo Vogel Silverandco · Silverandco',
                'chart_no' => 'Auckland Chart 4',
                'visit_count' => 69,
                'next_visit' => '2026-12-02',
                'since_on' => '2026-12-02',
                'renewal_on' => '2026-12-02'
            ]
        );
        InvoiceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Invoice Clinic cash 1 · Clara Novak Silverandco · Silverandco'],
            [
                'currency_code' => 'Invoice Clinic cash 1 · Clara Novak Silverandco · Silverandco',
                'late_fee' => 1380.00,
                'issued_on' => '2026-12-26',
                'net_amount' => 1380.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        InvoiceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Invoice Clinic cash 2 · Soren Vogel Silverandco · Silverandco'],
            [
                'currency_code' => 'Invoice Clinic cash 2 · Soren Vogel Silverandco · Silverandco',
                'late_fee' => 1404.00,
                'issued_on' => '2026-12-27',
                'net_amount' => 1404.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        InvoiceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Invoice Clinic cash 3 · Petra Novak Silverandco · Silverandco'],
            [
                'currency_code' => 'Invoice Clinic cash 3 · Petra Novak Silverandco · Silverandco',
                'late_fee' => 1428.00,
                'issued_on' => '2026-12-01',
                'net_amount' => 1428.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        InvoiceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Invoice Clinic cash 4 · Nolan Vogel Silverandco · Silverandco'],
            [
                'currency_code' => 'Invoice Clinic cash 4 · Nolan Vogel Silverandco · Silverandco',
                'late_fee' => 1452.00,
                'issued_on' => '2026-12-02',
                'net_amount' => 1452.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        InvoiceClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Invoice Clinic crew 1 · Elena Novak Silverandco · Silverandco'],
            [
                'emergency_name' => 'Invoice Clinic crew 1 · Elena Novak Silverandco · Silverandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-26',
                'hours_week' => 54,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        InvoiceClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Invoice Clinic crew 2 · Jonas Vogel Silverandco · Silverandco'],
            [
                'emergency_name' => 'Invoice Clinic crew 2 · Jonas Vogel Silverandco · Silverandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-27',
                'hours_week' => 59,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        InvoiceClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Invoice Clinic crew 3 · Ines Novak Silverandco · Silverandco'],
            [
                'emergency_name' => 'Invoice Clinic crew 3 · Ines Novak Silverandco · Silverandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-01',
                'hours_week' => 64,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        InvoiceClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Invoice Clinic crew 4 · Hugo Vogel Silverandco · Silverandco'],
            [
                'emergency_name' => 'Invoice Clinic crew 4 · Hugo Vogel Silverandco · Silverandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-02',
                'hours_week' => 69,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        InvoiceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Invoice Clinic supply 1 · Greta Novak Silverandco · Silverandco'],
            [
                'sku_code' => 'Invoice Clinic supply 1 · Greta Novak Silverandco · Silverandco',
                'lead_days' => 54,
                'contact_name' => 'Greta Novak Silverandco',
                'min_order' => 54,
                'warehouse_name' => 'Greta Novak Silverandco',
                'currency_code' => 'Auckland Currency 1'
            ]
        );
        InvoiceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Invoice Clinic supply 2 · Luca Vogel Silverandco · Silverandco'],
            [
                'sku_code' => 'Invoice Clinic supply 2 · Luca Vogel Silverandco · Silverandco',
                'lead_days' => 59,
                'contact_name' => 'Luca Vogel Silverandco',
                'min_order' => 59,
                'warehouse_name' => 'Luca Vogel Silverandco',
                'currency_code' => 'Auckland Currency 2'
            ]
        );
        InvoiceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Invoice Clinic supply 3 · Freya Novak Silverandco · Silverandco'],
            [
                'sku_code' => 'Invoice Clinic supply 3 · Freya Novak Silverandco · Silverandco',
                'lead_days' => 64,
                'contact_name' => 'Freya Novak Silverandco',
                'min_order' => 64,
                'warehouse_name' => 'Freya Novak Silverandco',
                'currency_code' => 'Auckland Currency 3'
            ]
        );
        InvoiceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Invoice Clinic supply 4 · Mateo Vogel Silverandco · Silverandco'],
            [
                'sku_code' => 'Invoice Clinic supply 4 · Mateo Vogel Silverandco · Silverandco',
                'lead_days' => 69,
                'contact_name' => 'Mateo Vogel Silverandco',
                'min_order' => 69,
                'warehouse_name' => 'Mateo Vogel Silverandco',
                'currency_code' => 'Auckland Currency 4'
            ]
        );
        InvoiceClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Clinic diary 1 · Clara Novak Silverandco · Silverandco'],
            [
                'attachment_ref' => 'Invoice Clinic diary 1 · Clara Novak Silverandco · Silverandco',
                'minutes_spent' => 54,
                'public_flag' => true,
                'happened_at' => '2026-12-26 08:15:00',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        InvoiceClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Clinic diary 2 · Soren Vogel Silverandco · Silverandco'],
            [
                'attachment_ref' => 'Invoice Clinic diary 2 · Soren Vogel Silverandco · Silverandco',
                'minutes_spent' => 59,
                'public_flag' => false,
                'happened_at' => '2026-12-27 09:15:00',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        InvoiceClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Clinic diary 3 · Petra Novak Silverandco · Silverandco'],
            [
                'attachment_ref' => 'Invoice Clinic diary 3 · Petra Novak Silverandco · Silverandco',
                'minutes_spent' => 64,
                'public_flag' => true,
                'happened_at' => '2026-12-01 10:15:00',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        InvoiceClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Clinic diary 4 · Nolan Vogel Silverandco · Silverandco'],
            [
                'attachment_ref' => 'Invoice Clinic diary 4 · Nolan Vogel Silverandco · Silverandco',
                'minutes_spent' => 69,
                'public_flag' => false,
                'happened_at' => '2026-12-02 11:15:00',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-clinic-open'],
            [
                'title' => 'How Silverandco opens Invoice Clinic',
                'excerpt' => 'In Auckland, Silverandco runs Invoice Clinic as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Silverandco in Auckland runs Invoice Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-clinic-monday'],
            [
                'title' => 'Invoice Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Invoice Clinic, then Money · Silverandco, then Diary · Silverandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
