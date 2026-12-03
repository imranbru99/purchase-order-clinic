<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderClinicRecord;
use App\Models\PurchaseOrderClinicParty;
use App\Models\PurchaseOrderClinicCash;
use App\Models\PurchaseOrderClinicCrew;
use App\Models\PurchaseOrderClinicSupply;
use App\Models\PurchaseOrderClinicDiary;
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
                'name' => 'Brightandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000306',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-clinic.test'],
            [
                'name' => 'Amara Mwangi Brightandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000003061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-clinic.test'],
            [
                'name' => 'Chika Okeke Brightandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000003062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightandco',
            'legal_name' => 'Brightandco Purchase Order Clinic',
            'tagline' => 'Purchase Order Clinic in Nairobi',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '406 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000306',
            'company_email' => 'hello@purchase-order-clinic.test',
            'whatsapp' => '25400000306',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'BRIG-0306',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderClinicRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Clinic record 1 · Amara Mwangi Brightandco · Brightandco'],
            [
                'po_number' => 'Purchase Order Clinic record 1 · Amara Mwangi Brightandco · Brightandco',
                'vendor_name' => 'Amara Mwangi Brightandco',
                'needed_by' => '2026-12-10',
                'quantity_count' => 38,
                'handler_name' => 'Amara Mwangi Brightandco',
                'approved_flag' => true
            ]
        );
        PurchaseOrderClinicRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Clinic record 2 · Chika Okeke Brightandco · Brightandco'],
            [
                'po_number' => 'Purchase Order Clinic record 2 · Chika Okeke Brightandco · Brightandco',
                'vendor_name' => 'Chika Okeke Brightandco',
                'needed_by' => '2026-12-11',
                'quantity_count' => 43,
                'handler_name' => 'Chika Okeke Brightandco',
                'approved_flag' => false
            ]
        );
        PurchaseOrderClinicRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Clinic record 3 · Kwame Mwangi Brightandco · Brightandco'],
            [
                'po_number' => 'Purchase Order Clinic record 3 · Kwame Mwangi Brightandco · Brightandco',
                'vendor_name' => 'Kwame Mwangi Brightandco',
                'needed_by' => '2026-12-12',
                'quantity_count' => 48,
                'handler_name' => 'Kwame Mwangi Brightandco',
                'approved_flag' => true
            ]
        );
        PurchaseOrderClinicRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Clinic record 4 · Amina Okeke Brightandco · Brightandco'],
            [
                'po_number' => 'Purchase Order Clinic record 4 · Amina Okeke Brightandco · Brightandco',
                'vendor_name' => 'Amina Okeke Brightandco',
                'needed_by' => '2026-12-13',
                'quantity_count' => 53,
                'handler_name' => 'Amina Okeke Brightandco',
                'approved_flag' => false
            ]
        );
        PurchaseOrderClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Purchase Order Clinic party 1 · Jelani Mwangi Brightandco · Brightandco'],
            [
                'patient_name' => 'Purchase Order Clinic party 1 · Jelani Mwangi Brightandco · Brightandco',
                'chart_no' => 'Nairobi Chart 1',
                'visit_count' => 38,
                'balance_due' => 1065.00,
                'channel_name' => 'Jelani Mwangi Brightandco',
                'sequence_no' => 38
            ]
        );
        PurchaseOrderClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Purchase Order Clinic party 2 · Zuri Okeke Brightandco · Brightandco'],
            [
                'patient_name' => 'Purchase Order Clinic party 2 · Zuri Okeke Brightandco · Brightandco',
                'chart_no' => 'Nairobi Chart 2',
                'visit_count' => 43,
                'balance_due' => 1089.00,
                'channel_name' => 'Zuri Okeke Brightandco',
                'sequence_no' => 43
            ]
        );
        PurchaseOrderClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Purchase Order Clinic party 3 · Kofi Mwangi Brightandco · Brightandco'],
            [
                'patient_name' => 'Purchase Order Clinic party 3 · Kofi Mwangi Brightandco · Brightandco',
                'chart_no' => 'Nairobi Chart 3',
                'visit_count' => 48,
                'balance_due' => 1113.00,
                'channel_name' => 'Kofi Mwangi Brightandco',
                'sequence_no' => 48
            ]
        );
        PurchaseOrderClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Purchase Order Clinic party 4 · Ayo Okeke Brightandco · Brightandco'],
            [
                'patient_name' => 'Purchase Order Clinic party 4 · Ayo Okeke Brightandco · Brightandco',
                'chart_no' => 'Nairobi Chart 4',
                'visit_count' => 53,
                'balance_due' => 1137.00,
                'channel_name' => 'Ayo Okeke Brightandco',
                'sequence_no' => 53
            ]
        );
        PurchaseOrderClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Clinic cash 1 · Imani Mwangi Brightandco · Brightandco'],
            [
                'currency_code' => 'Purchase Order Clinic cash 1 · Imani Mwangi Brightandco · Brightandco',
                'late_fee' => 1076.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'money_state' => 'draft'
            ]
        );
        PurchaseOrderClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Clinic cash 2 · Thabo Okeke Brightandco · Brightandco'],
            [
                'currency_code' => 'Purchase Order Clinic cash 2 · Thabo Okeke Brightandco · Brightandco',
                'late_fee' => 1100.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'money_state' => 'sent'
            ]
        );
        PurchaseOrderClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Clinic cash 3 · Nia Mwangi Brightandco · Brightandco'],
            [
                'currency_code' => 'Purchase Order Clinic cash 3 · Nia Mwangi Brightandco · Brightandco',
                'late_fee' => 1124.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'money_state' => 'partial'
            ]
        );
        PurchaseOrderClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Clinic cash 4 · Sefu Okeke Brightandco · Brightandco'],
            [
                'currency_code' => 'Purchase Order Clinic cash 4 · Sefu Okeke Brightandco · Brightandco',
                'late_fee' => 1148.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'money_state' => 'paid'
            ]
        );
        PurchaseOrderClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Clinic crew 1 · Amara Mwangi Brightandco · Brightandco'],
            [
                'phone_no' => 'Purchase Order Clinic crew 1 · Amara Mwangi Brightandco · Brightandco',
                'hired_on' => '2026-12-10',
                'station_name' => 'Amara Mwangi Brightandco',
                'overtime_ok' => true,
                'language_name' => 'Amara Mwangi Brightandco',
                'shift_name' => 'open'
            ]
        );
        PurchaseOrderClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Clinic crew 2 · Chika Okeke Brightandco · Brightandco'],
            [
                'phone_no' => 'Purchase Order Clinic crew 2 · Chika Okeke Brightandco · Brightandco',
                'hired_on' => '2026-12-11',
                'station_name' => 'Chika Okeke Brightandco',
                'overtime_ok' => false,
                'language_name' => 'Chika Okeke Brightandco',
                'shift_name' => 'mid'
            ]
        );
        PurchaseOrderClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Clinic crew 3 · Kwame Mwangi Brightandco · Brightandco'],
            [
                'phone_no' => 'Purchase Order Clinic crew 3 · Kwame Mwangi Brightandco · Brightandco',
                'hired_on' => '2026-12-12',
                'station_name' => 'Kwame Mwangi Brightandco',
                'overtime_ok' => true,
                'language_name' => 'Kwame Mwangi Brightandco',
                'shift_name' => 'close'
            ]
        );
        PurchaseOrderClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Clinic crew 4 · Amina Okeke Brightandco · Brightandco'],
            [
                'phone_no' => 'Purchase Order Clinic crew 4 · Amina Okeke Brightandco · Brightandco',
                'hired_on' => '2026-12-13',
                'station_name' => 'Amina Okeke Brightandco',
                'overtime_ok' => false,
                'language_name' => 'Amina Okeke Brightandco',
                'shift_name' => 'night'
            ]
        );
        PurchaseOrderClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Purchase Order Clinic supply 1 · Jelani Mwangi Brightandco · Brightandco'],
            [
                'sku_code' => 'Purchase Order Clinic supply 1 · Jelani Mwangi Brightandco · Brightandco',
                'last_cost' => 1098.00,
                'preferred' => true,
                'contact_name' => 'Jelani Mwangi Brightandco',
                'min_order' => 38,
                'currency_code' => 'Nairobi Currency 1'
            ]
        );
        PurchaseOrderClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Purchase Order Clinic supply 2 · Zuri Okeke Brightandco · Brightandco'],
            [
                'sku_code' => 'Purchase Order Clinic supply 2 · Zuri Okeke Brightandco · Brightandco',
                'last_cost' => 1122.00,
                'preferred' => false,
                'contact_name' => 'Zuri Okeke Brightandco',
                'min_order' => 43,
                'currency_code' => 'Nairobi Currency 2'
            ]
        );
        PurchaseOrderClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Purchase Order Clinic supply 3 · Kofi Mwangi Brightandco · Brightandco'],
            [
                'sku_code' => 'Purchase Order Clinic supply 3 · Kofi Mwangi Brightandco · Brightandco',
                'last_cost' => 1146.00,
                'preferred' => true,
                'contact_name' => 'Kofi Mwangi Brightandco',
                'min_order' => 48,
                'currency_code' => 'Nairobi Currency 3'
            ]
        );
        PurchaseOrderClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Purchase Order Clinic supply 4 · Ayo Okeke Brightandco · Brightandco'],
            [
                'sku_code' => 'Purchase Order Clinic supply 4 · Ayo Okeke Brightandco · Brightandco',
                'last_cost' => 1170.00,
                'preferred' => false,
                'contact_name' => 'Ayo Okeke Brightandco',
                'min_order' => 53,
                'currency_code' => 'Nairobi Currency 4'
            ]
        );
        PurchaseOrderClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Clinic diary 1 · Imani Mwangi Brightandco · Brightandco'],
            [
                'witness_name' => 'Purchase Order Clinic diary 1 · Imani Mwangi Brightandco · Brightandco',
                'public_flag' => true,
                'happened_at' => '2026-12-10 08:15:00',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Clinic diary 1 · Imani Mwangi Brightandco · Brightandco is a healthcare row for Brightandco in Nairobi, Kenya. The amount on this row is 1109.00 KES. It belongs on the Diary · Brightandco book and is not reused by another application.'
            ]
        );
        PurchaseOrderClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Clinic diary 2 · Thabo Okeke Brightandco · Brightandco'],
            [
                'witness_name' => 'Purchase Order Clinic diary 2 · Thabo Okeke Brightandco · Brightandco',
                'public_flag' => false,
                'happened_at' => '2026-12-11 09:15:00',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Clinic diary 2 · Thabo Okeke Brightandco · Brightandco is a healthcare row for Brightandco in Nairobi, Kenya. The amount on this row is 1133.00 KES. It belongs on the Diary · Brightandco book and is not reused by another application.'
            ]
        );
        PurchaseOrderClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Clinic diary 3 · Nia Mwangi Brightandco · Brightandco'],
            [
                'witness_name' => 'Purchase Order Clinic diary 3 · Nia Mwangi Brightandco · Brightandco',
                'public_flag' => true,
                'happened_at' => '2026-12-12 10:15:00',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Clinic diary 3 · Nia Mwangi Brightandco · Brightandco is a healthcare row for Brightandco in Nairobi, Kenya. The amount on this row is 1157.00 KES. It belongs on the Diary · Brightandco book and is not reused by another application.'
            ]
        );
        PurchaseOrderClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Clinic diary 4 · Sefu Okeke Brightandco · Brightandco'],
            [
                'witness_name' => 'Purchase Order Clinic diary 4 · Sefu Okeke Brightandco · Brightandco',
                'public_flag' => false,
                'happened_at' => '2026-12-13 11:15:00',
                'follow_up_on' => '2026-12-13',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Clinic diary 4 · Sefu Okeke Brightandco · Brightandco is a healthcare row for Brightandco in Nairobi, Kenya. The amount on this row is 1181.00 KES. It belongs on the Diary · Brightandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-clinic-open'],
            [
                'title' => 'How Brightandco opens Purchase Order Clinic',
                'excerpt' => 'In Nairobi, Brightandco runs Purchase Order Clinic as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Brightandco in Nairobi runs Purchase Order Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-clinic-monday'],
            [
                'title' => 'Purchase Order Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Purchase Order Clinic, then Money · Brightandco, then Diary · Brightandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
