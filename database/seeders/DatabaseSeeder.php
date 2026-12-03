<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffSchedulerClinicRecord;
use App\Models\StaffSchedulerClinicParty;
use App\Models\StaffSchedulerClinicCash;
use App\Models\StaffSchedulerClinicCrew;
use App\Models\StaffSchedulerClinicSupply;
use App\Models\StaffSchedulerClinicDiary;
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
                'name' => 'Pebbleyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000292',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-scheduler-clinic.test'],
            [
                'name' => 'Elena Novak Pebbleyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000002921',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-scheduler-clinic.test'],
            [
                'name' => 'Jonas Vogel Pebbleyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000002922',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebbleyard',
            'legal_name' => 'Pebbleyard Staff Scheduler Clinic',
            'tagline' => 'Staff Scheduler Clinic in Paris',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '392 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000292',
            'company_email' => 'hello@staff-scheduler-clinic.test',
            'whatsapp' => '3300000292',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'PEBB-0292',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffSchedulerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Scheduler Clinic record 1 · Elena Novak Pebbleyard · Pebbleyard'],
            [
                'chart_no' => 'Staff Scheduler Clinic record 1 · Elena Novak Pebbleyard · Pebbleyard',
                'clinician_name' => 'Elena Novak Pebbleyard',
                'fee_amount' => 788.00,
                'clinical_note' => 'Staff Scheduler Clinic record 1 · Elena Novak Pebbleyard · Pebbleyard is a healthcare row for Pebbleyard in Paris, France. The amount on this row is 788.00 EUR. It belongs on the Staff Scheduler Clinic book and is not reused by another application.',
                'external_ref' => 'Paris External reference 1',
                'source_name' => 'Elena Novak Pebbleyard'
            ]
        );
        StaffSchedulerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Scheduler Clinic record 2 · Jonas Vogel Pebbleyard · Pebbleyard'],
            [
                'chart_no' => 'Staff Scheduler Clinic record 2 · Jonas Vogel Pebbleyard · Pebbleyard',
                'clinician_name' => 'Jonas Vogel Pebbleyard',
                'fee_amount' => 812.00,
                'clinical_note' => 'Staff Scheduler Clinic record 2 · Jonas Vogel Pebbleyard · Pebbleyard is a healthcare row for Pebbleyard in Paris, France. The amount on this row is 812.00 EUR. It belongs on the Staff Scheduler Clinic book and is not reused by another application.',
                'external_ref' => 'Paris External reference 2',
                'source_name' => 'Jonas Vogel Pebbleyard'
            ]
        );
        StaffSchedulerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Scheduler Clinic record 3 · Ines Novak Pebbleyard · Pebbleyard'],
            [
                'chart_no' => 'Staff Scheduler Clinic record 3 · Ines Novak Pebbleyard · Pebbleyard',
                'clinician_name' => 'Ines Novak Pebbleyard',
                'fee_amount' => 836.00,
                'clinical_note' => 'Staff Scheduler Clinic record 3 · Ines Novak Pebbleyard · Pebbleyard is a healthcare row for Pebbleyard in Paris, France. The amount on this row is 836.00 EUR. It belongs on the Staff Scheduler Clinic book and is not reused by another application.',
                'external_ref' => 'Paris External reference 3',
                'source_name' => 'Ines Novak Pebbleyard'
            ]
        );
        StaffSchedulerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Scheduler Clinic record 4 · Hugo Vogel Pebbleyard · Pebbleyard'],
            [
                'chart_no' => 'Staff Scheduler Clinic record 4 · Hugo Vogel Pebbleyard · Pebbleyard',
                'clinician_name' => 'Hugo Vogel Pebbleyard',
                'fee_amount' => 860.00,
                'clinical_note' => 'Staff Scheduler Clinic record 4 · Hugo Vogel Pebbleyard · Pebbleyard is a healthcare row for Pebbleyard in Paris, France. The amount on this row is 860.00 EUR. It belongs on the Staff Scheduler Clinic book and is not reused by another application.',
                'external_ref' => 'Paris External reference 4',
                'source_name' => 'Hugo Vogel Pebbleyard'
            ]
        );
        StaffSchedulerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Scheduler Clinic party 1 · Greta Novak Pebbleyard · Pebbleyard'],
            [
                'patient_name' => 'Staff Scheduler Clinic party 1 · Greta Novak Pebbleyard · Pebbleyard',
                'chart_no' => 'Paris Chart 1',
                'visit_count' => 24,
                'balance_due' => 799.00,
                'contact_name' => 'Greta Novak Pebbleyard',
                'opened_on' => '2026-12-23'
            ]
        );
        StaffSchedulerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Scheduler Clinic party 2 · Luca Vogel Pebbleyard · Pebbleyard'],
            [
                'patient_name' => 'Staff Scheduler Clinic party 2 · Luca Vogel Pebbleyard · Pebbleyard',
                'chart_no' => 'Paris Chart 2',
                'visit_count' => 29,
                'balance_due' => 823.00,
                'contact_name' => 'Luca Vogel Pebbleyard',
                'opened_on' => '2026-12-24'
            ]
        );
        StaffSchedulerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Scheduler Clinic party 3 · Freya Novak Pebbleyard · Pebbleyard'],
            [
                'patient_name' => 'Staff Scheduler Clinic party 3 · Freya Novak Pebbleyard · Pebbleyard',
                'chart_no' => 'Paris Chart 3',
                'visit_count' => 34,
                'balance_due' => 847.00,
                'contact_name' => 'Freya Novak Pebbleyard',
                'opened_on' => '2026-12-25'
            ]
        );
        StaffSchedulerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Scheduler Clinic party 4 · Mateo Vogel Pebbleyard · Pebbleyard'],
            [
                'patient_name' => 'Staff Scheduler Clinic party 4 · Mateo Vogel Pebbleyard · Pebbleyard',
                'chart_no' => 'Paris Chart 4',
                'visit_count' => 39,
                'balance_due' => 871.00,
                'contact_name' => 'Mateo Vogel Pebbleyard',
                'opened_on' => '2026-12-26'
            ]
        );
        StaffSchedulerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Scheduler Clinic cash 1 · Clara Novak Pebbleyard · Pebbleyard'],
            [
                'currency_code' => 'Staff Scheduler Clinic cash 1 · Clara Novak Pebbleyard · Pebbleyard',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 810.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        StaffSchedulerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Scheduler Clinic cash 2 · Soren Vogel Pebbleyard · Pebbleyard'],
            [
                'currency_code' => 'Staff Scheduler Clinic cash 2 · Soren Vogel Pebbleyard · Pebbleyard',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 834.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        StaffSchedulerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Scheduler Clinic cash 3 · Petra Novak Pebbleyard · Pebbleyard'],
            [
                'currency_code' => 'Staff Scheduler Clinic cash 3 · Petra Novak Pebbleyard · Pebbleyard',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 858.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        StaffSchedulerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Scheduler Clinic cash 4 · Nolan Vogel Pebbleyard · Pebbleyard'],
            [
                'currency_code' => 'Staff Scheduler Clinic cash 4 · Nolan Vogel Pebbleyard · Pebbleyard',
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'tax_amount' => 882.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        StaffSchedulerClinicCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Scheduler Clinic crew 1 · Elena Novak Pebbleyard · Pebbleyard'],
            [
                'skill_name' => 'Staff Scheduler Clinic crew 1 · Elena Novak Pebbleyard · Pebbleyard',
                'review_on' => '2026-12-23',
                'badge_code' => 'Paris Badge 1',
                'shift_name' => 'open',
                'hourly_rate' => 821.00,
                'hours_week' => 24
            ]
        );
        StaffSchedulerClinicCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Scheduler Clinic crew 2 · Jonas Vogel Pebbleyard · Pebbleyard'],
            [
                'skill_name' => 'Staff Scheduler Clinic crew 2 · Jonas Vogel Pebbleyard · Pebbleyard',
                'review_on' => '2026-12-24',
                'badge_code' => 'Paris Badge 2',
                'shift_name' => 'mid',
                'hourly_rate' => 845.00,
                'hours_week' => 29
            ]
        );
        StaffSchedulerClinicCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Scheduler Clinic crew 3 · Ines Novak Pebbleyard · Pebbleyard'],
            [
                'skill_name' => 'Staff Scheduler Clinic crew 3 · Ines Novak Pebbleyard · Pebbleyard',
                'review_on' => '2026-12-25',
                'badge_code' => 'Paris Badge 3',
                'shift_name' => 'close',
                'hourly_rate' => 869.00,
                'hours_week' => 34
            ]
        );
        StaffSchedulerClinicCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Scheduler Clinic crew 4 · Hugo Vogel Pebbleyard · Pebbleyard'],
            [
                'skill_name' => 'Staff Scheduler Clinic crew 4 · Hugo Vogel Pebbleyard · Pebbleyard',
                'review_on' => '2026-12-26',
                'badge_code' => 'Paris Badge 4',
                'shift_name' => 'night',
                'hourly_rate' => 893.00,
                'hours_week' => 39
            ]
        );
        StaffSchedulerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Scheduler Clinic supply 1 · Greta Novak Pebbleyard · Pebbleyard'],
            [
                'sku_code' => 'Staff Scheduler Clinic supply 1 · Greta Novak Pebbleyard · Pebbleyard',
                'pack_qty' => 24,
                'min_order' => 24,
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Greta Novak Pebbleyard',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        StaffSchedulerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Scheduler Clinic supply 2 · Luca Vogel Pebbleyard · Pebbleyard'],
            [
                'sku_code' => 'Staff Scheduler Clinic supply 2 · Luca Vogel Pebbleyard · Pebbleyard',
                'pack_qty' => 29,
                'min_order' => 29,
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Luca Vogel Pebbleyard',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        StaffSchedulerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Scheduler Clinic supply 3 · Freya Novak Pebbleyard · Pebbleyard'],
            [
                'sku_code' => 'Staff Scheduler Clinic supply 3 · Freya Novak Pebbleyard · Pebbleyard',
                'pack_qty' => 34,
                'min_order' => 34,
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Freya Novak Pebbleyard',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        StaffSchedulerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Scheduler Clinic supply 4 · Mateo Vogel Pebbleyard · Pebbleyard'],
            [
                'sku_code' => 'Staff Scheduler Clinic supply 4 · Mateo Vogel Pebbleyard · Pebbleyard',
                'pack_qty' => 39,
                'min_order' => 39,
                'contract_until' => '2026-12-26',
                'warehouse_name' => 'Mateo Vogel Pebbleyard',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        StaffSchedulerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Clinic diary 1 · Clara Novak Pebbleyard · Pebbleyard'],
            [
                'location_name' => 'Staff Scheduler Clinic diary 1 · Clara Novak Pebbleyard · Pebbleyard',
                'follow_up_on' => '2026-12-23',
                'attachment_ref' => 'Paris File reference 1',
                'minutes_spent' => 24,
                'next_step' => 'Paris Next step 1',
                'happened_at' => '2026-12-23 08:15:00'
            ]
        );
        StaffSchedulerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Clinic diary 2 · Soren Vogel Pebbleyard · Pebbleyard'],
            [
                'location_name' => 'Staff Scheduler Clinic diary 2 · Soren Vogel Pebbleyard · Pebbleyard',
                'follow_up_on' => '2026-12-24',
                'attachment_ref' => 'Paris File reference 2',
                'minutes_spent' => 29,
                'next_step' => 'Paris Next step 2',
                'happened_at' => '2026-12-24 09:15:00'
            ]
        );
        StaffSchedulerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Clinic diary 3 · Petra Novak Pebbleyard · Pebbleyard'],
            [
                'location_name' => 'Staff Scheduler Clinic diary 3 · Petra Novak Pebbleyard · Pebbleyard',
                'follow_up_on' => '2026-12-25',
                'attachment_ref' => 'Paris File reference 3',
                'minutes_spent' => 34,
                'next_step' => 'Paris Next step 3',
                'happened_at' => '2026-12-25 10:15:00'
            ]
        );
        StaffSchedulerClinicDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Clinic diary 4 · Nolan Vogel Pebbleyard · Pebbleyard'],
            [
                'location_name' => 'Staff Scheduler Clinic diary 4 · Nolan Vogel Pebbleyard · Pebbleyard',
                'follow_up_on' => '2026-12-26',
                'attachment_ref' => 'Paris File reference 4',
                'minutes_spent' => 39,
                'next_step' => 'Paris Next step 4',
                'happened_at' => '2026-12-26 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-clinic-open'],
            [
                'title' => 'How Pebbleyard opens Staff Scheduler Clinic',
                'excerpt' => 'Staff Scheduler Clinic at Pebbleyard is how a Paris clinic opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Pebbleyard in Paris runs Staff Scheduler Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-clinic-monday'],
            [
                'title' => 'Staff Scheduler Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Staff Scheduler Clinic, then Money · Pebbleyard, then Diary · Pebbleyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
