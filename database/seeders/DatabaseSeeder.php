<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerAutoRecord;
use App\Models\SupplierManagerAutoParty;
use App\Models\SupplierManagerAutoCash;
use App\Models\SupplierManagerAutoCrew;
use App\Models\SupplierManagerAutoSupply;
use App\Models\SupplierManagerAutoDiary;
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
                'name' => 'Timberloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000746',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-auto.test'],
            [
                'name' => 'Mateo Pereira Timberloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000007461',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-auto.test'],
            [
                'name' => 'Sofia Silva Timberloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000007462',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberloft',
            'legal_name' => 'Timberloft Supplier Manager Auto',
            'tagline' => 'Supplier Manager Auto in Medellin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '846 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000746',
            'company_email' => 'hello@supplier-manager-auto.test',
            'whatsapp' => '5700000746',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'TIMB-0746',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Supplier Manager Auto record 1 · Mateo Pereira Timberloft · Timberloft'],
            [
                'job_card' => 'Supplier Manager Auto record 1 · Mateo Pereira Timberloft · Timberloft',
                'plate_no' => 'Medellin Plate 1',
                'due_on' => '2026-12-18',
                'priority_band' => 'low',
                'external_ref' => 'Medellin External reference 1',
                'condition_note' => 'Supplier Manager Auto record 1 · Mateo Pereira Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4614.00 COP. It belongs on the Supplier Manager Auto book and is not reused by another application.'
            ]
        );
        SupplierManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Supplier Manager Auto record 2 · Sofia Silva Timberloft · Timberloft'],
            [
                'job_card' => 'Supplier Manager Auto record 2 · Sofia Silva Timberloft · Timberloft',
                'plate_no' => 'Medellin Plate 2',
                'due_on' => '2026-12-19',
                'priority_band' => 'normal',
                'external_ref' => 'Medellin External reference 2',
                'condition_note' => 'Supplier Manager Auto record 2 · Sofia Silva Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4638.00 COP. It belongs on the Supplier Manager Auto book and is not reused by another application.'
            ]
        );
        SupplierManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Supplier Manager Auto record 3 · Camila Pereira Timberloft · Timberloft'],
            [
                'job_card' => 'Supplier Manager Auto record 3 · Camila Pereira Timberloft · Timberloft',
                'plate_no' => 'Medellin Plate 3',
                'due_on' => '2026-12-20',
                'priority_band' => 'high',
                'external_ref' => 'Medellin External reference 3',
                'condition_note' => 'Supplier Manager Auto record 3 · Camila Pereira Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4662.00 COP. It belongs on the Supplier Manager Auto book and is not reused by another application.'
            ]
        );
        SupplierManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Supplier Manager Auto record 4 · Andre Silva Timberloft · Timberloft'],
            [
                'job_card' => 'Supplier Manager Auto record 4 · Andre Silva Timberloft · Timberloft',
                'plate_no' => 'Medellin Plate 4',
                'due_on' => '2026-12-21',
                'priority_band' => 'urgent',
                'external_ref' => 'Medellin External reference 4',
                'condition_note' => 'Supplier Manager Auto record 4 · Andre Silva Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4686.00 COP. It belongs on the Supplier Manager Auto book and is not reused by another application.'
            ]
        );
        SupplierManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Auto party 1 · Lucia Pereira Timberloft · Timberloft'],
            [
                'account_name' => 'Supplier Manager Auto party 1 · Lucia Pereira Timberloft · Timberloft',
                'contact_name' => 'Lucia Pereira Timberloft',
                'due_on' => '2026-12-18',
                'location_name' => 'Lucia Pereira Timberloft',
                'handler_name' => 'Lucia Pereira Timberloft',
                'renewal_on' => '2026-12-18'
            ]
        );
        SupplierManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Auto party 2 · Diego Silva Timberloft · Timberloft'],
            [
                'account_name' => 'Supplier Manager Auto party 2 · Diego Silva Timberloft · Timberloft',
                'contact_name' => 'Diego Silva Timberloft',
                'due_on' => '2026-12-19',
                'location_name' => 'Diego Silva Timberloft',
                'handler_name' => 'Diego Silva Timberloft',
                'renewal_on' => '2026-12-19'
            ]
        );
        SupplierManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Auto party 3 · Valentina Pereira Timberloft · Timberloft'],
            [
                'account_name' => 'Supplier Manager Auto party 3 · Valentina Pereira Timberloft · Timberloft',
                'contact_name' => 'Valentina Pereira Timberloft',
                'due_on' => '2026-12-20',
                'location_name' => 'Valentina Pereira Timberloft',
                'handler_name' => 'Valentina Pereira Timberloft',
                'renewal_on' => '2026-12-20'
            ]
        );
        SupplierManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Auto party 4 · Noah Silva Timberloft · Timberloft'],
            [
                'account_name' => 'Supplier Manager Auto party 4 · Noah Silva Timberloft · Timberloft',
                'contact_name' => 'Noah Silva Timberloft',
                'due_on' => '2026-12-21',
                'location_name' => 'Noah Silva Timberloft',
                'handler_name' => 'Noah Silva Timberloft',
                'renewal_on' => '2026-12-21'
            ]
        );
        SupplierManagerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Auto cash 1 · Isabella Pereira Timberloft · Timberloft'],
            [
                'payer_name' => 'Supplier Manager Auto cash 1 · Isabella Pereira Timberloft · Timberloft',
                'method_name' => 'cash',
                'reference_code' => 'Medellin Reference 1',
                'chase_on' => '2026-12-18',
                'currency_code' => 'Medellin Currency 1',
                'approved_flag' => true
            ]
        );
        SupplierManagerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Auto cash 2 · Leo Silva Timberloft · Timberloft'],
            [
                'payer_name' => 'Supplier Manager Auto cash 2 · Leo Silva Timberloft · Timberloft',
                'method_name' => 'card',
                'reference_code' => 'Medellin Reference 2',
                'chase_on' => '2026-12-19',
                'currency_code' => 'Medellin Currency 2',
                'approved_flag' => false
            ]
        );
        SupplierManagerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Auto cash 3 · Maya Pereira Timberloft · Timberloft'],
            [
                'payer_name' => 'Supplier Manager Auto cash 3 · Maya Pereira Timberloft · Timberloft',
                'method_name' => 'transfer',
                'reference_code' => 'Medellin Reference 3',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Medellin Currency 3',
                'approved_flag' => true
            ]
        );
        SupplierManagerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Auto cash 4 · Owen Silva Timberloft · Timberloft'],
            [
                'payer_name' => 'Supplier Manager Auto cash 4 · Owen Silva Timberloft · Timberloft',
                'method_name' => 'credit',
                'reference_code' => 'Medellin Reference 4',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Medellin Currency 4',
                'approved_flag' => false
            ]
        );
        SupplierManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Auto crew 1 · Mateo Pereira Timberloft · Timberloft'],
            [
                'phone_no' => 'Supplier Manager Auto crew 1 · Mateo Pereira Timberloft · Timberloft',
                'hours_week' => 28,
                'active_crew' => true,
                'station_name' => 'Mateo Pereira Timberloft',
                'shift_name' => 'open',
                'hourly_rate' => 4647.00
            ]
        );
        SupplierManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Auto crew 2 · Sofia Silva Timberloft · Timberloft'],
            [
                'phone_no' => 'Supplier Manager Auto crew 2 · Sofia Silva Timberloft · Timberloft',
                'hours_week' => 33,
                'active_crew' => false,
                'station_name' => 'Sofia Silva Timberloft',
                'shift_name' => 'mid',
                'hourly_rate' => 4671.00
            ]
        );
        SupplierManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Auto crew 3 · Camila Pereira Timberloft · Timberloft'],
            [
                'phone_no' => 'Supplier Manager Auto crew 3 · Camila Pereira Timberloft · Timberloft',
                'hours_week' => 38,
                'active_crew' => true,
                'station_name' => 'Camila Pereira Timberloft',
                'shift_name' => 'close',
                'hourly_rate' => 4695.00
            ]
        );
        SupplierManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Auto crew 4 · Andre Silva Timberloft · Timberloft'],
            [
                'phone_no' => 'Supplier Manager Auto crew 4 · Andre Silva Timberloft · Timberloft',
                'hours_week' => 43,
                'active_crew' => false,
                'station_name' => 'Andre Silva Timberloft',
                'shift_name' => 'night',
                'hourly_rate' => 4719.00
            ]
        );
        SupplierManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Auto supply 1 · Lucia Pereira Timberloft · Timberloft'],
            [
                'sku_code' => 'Supplier Manager Auto supply 1 · Lucia Pereira Timberloft · Timberloft',
                'pack_qty' => 28,
                'lead_days' => 28,
                'next_delivery' => '2026-12-18',
                'contact_name' => 'Lucia Pereira Timberloft',
                'warehouse_name' => 'Lucia Pereira Timberloft'
            ]
        );
        SupplierManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Auto supply 2 · Diego Silva Timberloft · Timberloft'],
            [
                'sku_code' => 'Supplier Manager Auto supply 2 · Diego Silva Timberloft · Timberloft',
                'pack_qty' => 33,
                'lead_days' => 33,
                'next_delivery' => '2026-12-19',
                'contact_name' => 'Diego Silva Timberloft',
                'warehouse_name' => 'Diego Silva Timberloft'
            ]
        );
        SupplierManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Auto supply 3 · Valentina Pereira Timberloft · Timberloft'],
            [
                'sku_code' => 'Supplier Manager Auto supply 3 · Valentina Pereira Timberloft · Timberloft',
                'pack_qty' => 38,
                'lead_days' => 38,
                'next_delivery' => '2026-12-20',
                'contact_name' => 'Valentina Pereira Timberloft',
                'warehouse_name' => 'Valentina Pereira Timberloft'
            ]
        );
        SupplierManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Supplier Manager Auto supply 4 · Noah Silva Timberloft · Timberloft'],
            [
                'sku_code' => 'Supplier Manager Auto supply 4 · Noah Silva Timberloft · Timberloft',
                'pack_qty' => 43,
                'lead_days' => 43,
                'next_delivery' => '2026-12-21',
                'contact_name' => 'Noah Silva Timberloft',
                'warehouse_name' => 'Noah Silva Timberloft'
            ]
        );
        SupplierManagerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Auto diary 1 · Isabella Pereira Timberloft · Timberloft'],
            [
                'owner_name' => 'Supplier Manager Auto diary 1 · Isabella Pereira Timberloft · Timberloft',
                'closed_flag' => true,
                'entry_body' => 'Supplier Manager Auto diary 1 · Isabella Pereira Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4669.00 COP. It belongs on the Diary · Timberloft book and is not reused by another application.',
                'cost_impact' => 4669.00,
                'public_flag' => true,
                'happened_at' => '2026-12-18 08:15:00'
            ]
        );
        SupplierManagerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Auto diary 2 · Leo Silva Timberloft · Timberloft'],
            [
                'owner_name' => 'Supplier Manager Auto diary 2 · Leo Silva Timberloft · Timberloft',
                'closed_flag' => false,
                'entry_body' => 'Supplier Manager Auto diary 2 · Leo Silva Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4693.00 COP. It belongs on the Diary · Timberloft book and is not reused by another application.',
                'cost_impact' => 4693.00,
                'public_flag' => false,
                'happened_at' => '2026-12-19 09:15:00'
            ]
        );
        SupplierManagerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Auto diary 3 · Maya Pereira Timberloft · Timberloft'],
            [
                'owner_name' => 'Supplier Manager Auto diary 3 · Maya Pereira Timberloft · Timberloft',
                'closed_flag' => true,
                'entry_body' => 'Supplier Manager Auto diary 3 · Maya Pereira Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4717.00 COP. It belongs on the Diary · Timberloft book and is not reused by another application.',
                'cost_impact' => 4717.00,
                'public_flag' => true,
                'happened_at' => '2026-12-20 10:15:00'
            ]
        );
        SupplierManagerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Auto diary 4 · Owen Silva Timberloft · Timberloft'],
            [
                'owner_name' => 'Supplier Manager Auto diary 4 · Owen Silva Timberloft · Timberloft',
                'closed_flag' => false,
                'entry_body' => 'Supplier Manager Auto diary 4 · Owen Silva Timberloft · Timberloft is a automotive row for Timberloft in Medellin, Colombia. The amount on this row is 4741.00 COP. It belongs on the Diary · Timberloft book and is not reused by another application.',
                'cost_impact' => 4741.00,
                'public_flag' => false,
                'happened_at' => '2026-12-21 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-auto-open'],
            [
                'title' => 'How Timberloft opens Supplier Manager Auto',
                'excerpt' => 'In Medellin, Timberloft runs Supplier Manager Auto as the daily book of the garage, from the first quote to the paid invoice.',
                'body' => 'Timberloft in Medellin runs Supplier Manager Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-auto-monday'],
            [
                'title' => 'Supplier Manager Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Supplier Manager Auto, then Money · Timberloft, then Diary · Timberloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
