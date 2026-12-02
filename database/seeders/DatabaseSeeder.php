<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantKpiRecord;
use App\Models\RestaurantKpiParty;
use App\Models\RestaurantKpiCash;
use App\Models\RestaurantKpiCrew;
use App\Models\RestaurantKpiSupply;
use App\Models\RestaurantKpiDiary;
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
                'name' => 'Pebbledesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000142',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-kpi.test'],
            [
                'name' => 'Amina Hossain Pebbledesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000001421',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-kpi.test'],
            [
                'name' => 'Yusuf Sultana Pebbledesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000001422',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebbledesk',
            'legal_name' => 'Pebbledesk Restaurant KPI',
            'tagline' => 'Restaurant KPI in Kathmandu',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '242 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000142',
            'company_email' => 'hello@restaurant-kpi.test',
            'whatsapp' => '97700000142',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'PEBB-0142',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantKpiRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant KPI record 1 · Amina Hossain Pebbledesk · Pebbledesk'],
            [
                'ticket_no' => 'Restaurant KPI record 1 · Amina Hossain Pebbledesk · Pebbledesk',
                'table_code' => 'Kathmandu Table 1',
                'course_name' => 'Amina Hossain Pebbledesk',
                'bill_total' => 2738.00,
                'owner_name' => 'Amina Hossain Pebbledesk',
                'renewal_on' => '2026-12-08'
            ]
        );
        RestaurantKpiRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant KPI record 2 · Yusuf Sultana Pebbledesk · Pebbledesk'],
            [
                'ticket_no' => 'Restaurant KPI record 2 · Yusuf Sultana Pebbledesk · Pebbledesk',
                'table_code' => 'Kathmandu Table 2',
                'course_name' => 'Yusuf Sultana Pebbledesk',
                'bill_total' => 2762.00,
                'owner_name' => 'Yusuf Sultana Pebbledesk',
                'renewal_on' => '2026-12-09'
            ]
        );
        RestaurantKpiRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant KPI record 3 · Noor Hossain Pebbledesk · Pebbledesk'],
            [
                'ticket_no' => 'Restaurant KPI record 3 · Noor Hossain Pebbledesk · Pebbledesk',
                'table_code' => 'Kathmandu Table 3',
                'course_name' => 'Noor Hossain Pebbledesk',
                'bill_total' => 2786.00,
                'owner_name' => 'Noor Hossain Pebbledesk',
                'renewal_on' => '2026-12-10'
            ]
        );
        RestaurantKpiRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant KPI record 4 · Farid Sultana Pebbledesk · Pebbledesk'],
            [
                'ticket_no' => 'Restaurant KPI record 4 · Farid Sultana Pebbledesk · Pebbledesk',
                'table_code' => 'Kathmandu Table 4',
                'course_name' => 'Farid Sultana Pebbledesk',
                'bill_total' => 2810.00,
                'owner_name' => 'Farid Sultana Pebbledesk',
                'renewal_on' => '2026-12-11'
            ]
        );
        RestaurantKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant KPI party 1 · Hana Hossain Pebbledesk · Pebbledesk'],
            [
                'guest_name' => 'Restaurant KPI party 1 · Hana Hossain Pebbledesk · Pebbledesk',
                'favourite_dish' => 'Kathmandu Favourite dish 1',
                'cover_count' => 54,
                'account_name' => 'Hana Hossain Pebbledesk',
                'renewal_on' => '2026-12-08',
                'source_name' => 'Hana Hossain Pebbledesk'
            ]
        );
        RestaurantKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant KPI party 2 · Imran Sultana Pebbledesk · Pebbledesk'],
            [
                'guest_name' => 'Restaurant KPI party 2 · Imran Sultana Pebbledesk · Pebbledesk',
                'favourite_dish' => 'Kathmandu Favourite dish 2',
                'cover_count' => 59,
                'account_name' => 'Imran Sultana Pebbledesk',
                'renewal_on' => '2026-12-09',
                'source_name' => 'Imran Sultana Pebbledesk'
            ]
        );
        RestaurantKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant KPI party 3 · Sadia Hossain Pebbledesk · Pebbledesk'],
            [
                'guest_name' => 'Restaurant KPI party 3 · Sadia Hossain Pebbledesk · Pebbledesk',
                'favourite_dish' => 'Kathmandu Favourite dish 3',
                'cover_count' => 64,
                'account_name' => 'Sadia Hossain Pebbledesk',
                'renewal_on' => '2026-12-10',
                'source_name' => 'Sadia Hossain Pebbledesk'
            ]
        );
        RestaurantKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant KPI party 4 · Rahim Sultana Pebbledesk · Pebbledesk'],
            [
                'guest_name' => 'Restaurant KPI party 4 · Rahim Sultana Pebbledesk · Pebbledesk',
                'favourite_dish' => 'Kathmandu Favourite dish 4',
                'cover_count' => 69,
                'account_name' => 'Rahim Sultana Pebbledesk',
                'renewal_on' => '2026-12-11',
                'source_name' => 'Rahim Sultana Pebbledesk'
            ]
        );
        RestaurantKpiCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant KPI cash 1 · Lamia Hossain Pebbledesk · Pebbledesk'],
            [
                'money_title' => 'Restaurant KPI cash 1 · Lamia Hossain Pebbledesk · Pebbledesk',
                'tax_amount' => 2760.00,
                'method_name' => 'cash',
                'reference_code' => 'Kathmandu Reference 1',
                'late_fee' => 2760.00,
                'money_note' => 'Restaurant KPI cash 1 · Lamia Hossain Pebbledesk · Pebbledesk is a restaurant row for Pebbledesk in Kathmandu, Nepal. The amount on this row is 2760.00 NPR. It belongs on the Money · Pebbledesk book and is not reused by another application.'
            ]
        );
        RestaurantKpiCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant KPI cash 2 · Kabir Sultana Pebbledesk · Pebbledesk'],
            [
                'money_title' => 'Restaurant KPI cash 2 · Kabir Sultana Pebbledesk · Pebbledesk',
                'tax_amount' => 2784.00,
                'method_name' => 'card',
                'reference_code' => 'Kathmandu Reference 2',
                'late_fee' => 2784.00,
                'money_note' => 'Restaurant KPI cash 2 · Kabir Sultana Pebbledesk · Pebbledesk is a restaurant row for Pebbledesk in Kathmandu, Nepal. The amount on this row is 2784.00 NPR. It belongs on the Money · Pebbledesk book and is not reused by another application.'
            ]
        );
        RestaurantKpiCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant KPI cash 3 · Nusrat Hossain Pebbledesk · Pebbledesk'],
            [
                'money_title' => 'Restaurant KPI cash 3 · Nusrat Hossain Pebbledesk · Pebbledesk',
                'tax_amount' => 2808.00,
                'method_name' => 'transfer',
                'reference_code' => 'Kathmandu Reference 3',
                'late_fee' => 2808.00,
                'money_note' => 'Restaurant KPI cash 3 · Nusrat Hossain Pebbledesk · Pebbledesk is a restaurant row for Pebbledesk in Kathmandu, Nepal. The amount on this row is 2808.00 NPR. It belongs on the Money · Pebbledesk book and is not reused by another application.'
            ]
        );
        RestaurantKpiCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant KPI cash 4 · Tariq Sultana Pebbledesk · Pebbledesk'],
            [
                'money_title' => 'Restaurant KPI cash 4 · Tariq Sultana Pebbledesk · Pebbledesk',
                'tax_amount' => 2832.00,
                'method_name' => 'credit',
                'reference_code' => 'Kathmandu Reference 4',
                'late_fee' => 2832.00,
                'money_note' => 'Restaurant KPI cash 4 · Tariq Sultana Pebbledesk · Pebbledesk is a restaurant row for Pebbledesk in Kathmandu, Nepal. The amount on this row is 2832.00 NPR. It belongs on the Money · Pebbledesk book and is not reused by another application.'
            ]
        );
        RestaurantKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant KPI crew 1 · Amina Hossain Pebbledesk · Pebbledesk'],
            [
                'crew_name' => 'Restaurant KPI crew 1 · Amina Hossain Pebbledesk · Pebbledesk',
                'hours_week' => 54,
                'active_crew' => true,
                'review_on' => '2026-12-08',
                'overtime_ok' => true,
                'language_name' => 'Amina Hossain Pebbledesk'
            ]
        );
        RestaurantKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant KPI crew 2 · Yusuf Sultana Pebbledesk · Pebbledesk'],
            [
                'crew_name' => 'Restaurant KPI crew 2 · Yusuf Sultana Pebbledesk · Pebbledesk',
                'hours_week' => 59,
                'active_crew' => false,
                'review_on' => '2026-12-09',
                'overtime_ok' => false,
                'language_name' => 'Yusuf Sultana Pebbledesk'
            ]
        );
        RestaurantKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant KPI crew 3 · Noor Hossain Pebbledesk · Pebbledesk'],
            [
                'crew_name' => 'Restaurant KPI crew 3 · Noor Hossain Pebbledesk · Pebbledesk',
                'hours_week' => 64,
                'active_crew' => true,
                'review_on' => '2026-12-10',
                'overtime_ok' => true,
                'language_name' => 'Noor Hossain Pebbledesk'
            ]
        );
        RestaurantKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant KPI crew 4 · Farid Sultana Pebbledesk · Pebbledesk'],
            [
                'crew_name' => 'Restaurant KPI crew 4 · Farid Sultana Pebbledesk · Pebbledesk',
                'hours_week' => 69,
                'active_crew' => false,
                'review_on' => '2026-12-11',
                'overtime_ok' => false,
                'language_name' => 'Farid Sultana Pebbledesk'
            ]
        );
        RestaurantKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant KPI supply 1 · Hana Hossain Pebbledesk · Pebbledesk'],
            [
                'supplier_name' => 'Restaurant KPI supply 1 · Hana Hossain Pebbledesk · Pebbledesk',
                'preferred' => true,
                'min_order' => 54,
                'contract_until' => '2026-12-08',
                'tax_number' => 'Kathmandu Tax number 1',
                'currency_code' => 'Kathmandu Currency 1'
            ]
        );
        RestaurantKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant KPI supply 2 · Imran Sultana Pebbledesk · Pebbledesk'],
            [
                'supplier_name' => 'Restaurant KPI supply 2 · Imran Sultana Pebbledesk · Pebbledesk',
                'preferred' => false,
                'min_order' => 59,
                'contract_until' => '2026-12-09',
                'tax_number' => 'Kathmandu Tax number 2',
                'currency_code' => 'Kathmandu Currency 2'
            ]
        );
        RestaurantKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant KPI supply 3 · Sadia Hossain Pebbledesk · Pebbledesk'],
            [
                'supplier_name' => 'Restaurant KPI supply 3 · Sadia Hossain Pebbledesk · Pebbledesk',
                'preferred' => true,
                'min_order' => 64,
                'contract_until' => '2026-12-10',
                'tax_number' => 'Kathmandu Tax number 3',
                'currency_code' => 'Kathmandu Currency 3'
            ]
        );
        RestaurantKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant KPI supply 4 · Rahim Sultana Pebbledesk · Pebbledesk'],
            [
                'supplier_name' => 'Restaurant KPI supply 4 · Rahim Sultana Pebbledesk · Pebbledesk',
                'preferred' => false,
                'min_order' => 69,
                'contract_until' => '2026-12-11',
                'tax_number' => 'Kathmandu Tax number 4',
                'currency_code' => 'Kathmandu Currency 4'
            ]
        );
        RestaurantKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant KPI diary 1 · Lamia Hossain Pebbledesk · Pebbledesk'],
            [
                'owner_name' => 'Restaurant KPI diary 1 · Lamia Hossain Pebbledesk · Pebbledesk',
                'location_name' => 'Lamia Hossain Pebbledesk',
                'cost_impact' => 2793.00,
                'public_flag' => true,
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 08:15:00'
            ]
        );
        RestaurantKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant KPI diary 2 · Kabir Sultana Pebbledesk · Pebbledesk'],
            [
                'owner_name' => 'Restaurant KPI diary 2 · Kabir Sultana Pebbledesk · Pebbledesk',
                'location_name' => 'Kabir Sultana Pebbledesk',
                'cost_impact' => 2817.00,
                'public_flag' => false,
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 09:15:00'
            ]
        );
        RestaurantKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant KPI diary 3 · Nusrat Hossain Pebbledesk · Pebbledesk'],
            [
                'owner_name' => 'Restaurant KPI diary 3 · Nusrat Hossain Pebbledesk · Pebbledesk',
                'location_name' => 'Nusrat Hossain Pebbledesk',
                'cost_impact' => 2841.00,
                'public_flag' => true,
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 10:15:00'
            ]
        );
        RestaurantKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant KPI diary 4 · Tariq Sultana Pebbledesk · Pebbledesk'],
            [
                'owner_name' => 'Restaurant KPI diary 4 · Tariq Sultana Pebbledesk · Pebbledesk',
                'location_name' => 'Tariq Sultana Pebbledesk',
                'cost_impact' => 2865.00,
                'public_flag' => false,
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-kpi-open'],
            [
                'title' => 'How Pebbledesk opens Restaurant KPI',
                'excerpt' => 'Kathmandu is where Pebbledesk put Restaurant KPI. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Pebbledesk in Kathmandu runs Restaurant KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-kpi-monday'],
            [
                'title' => 'Restaurant KPI Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant KPI, then Money · Pebbledesk, then Diary · Pebbledesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
