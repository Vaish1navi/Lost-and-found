<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        $user = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        $categories = collect([
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'device-phone-mobile', 'color' => 'blue'],
            ['name' => 'Wallets', 'slug' => 'wallets', 'icon' => 'wallet', 'color' => 'emerald'],
            ['name' => 'IDs', 'slug' => 'ids', 'icon' => 'identification', 'color' => 'sky'],
            ['name' => 'Pets', 'slug' => 'pets', 'icon' => 'heart', 'color' => 'rose'],
            ['name' => 'Vehicles', 'slug' => 'vehicles', 'icon' => 'truck', 'color' => 'cyan'],
            ['name' => 'Documents', 'slug' => 'documents', 'icon' => 'document-text', 'color' => 'indigo'],
            ['name' => 'Jewelry', 'slug' => 'jewelry', 'icon' => 'sparkles', 'color' => 'amber'],
            ['name' => 'Bags', 'slug' => 'bags', 'icon' => 'briefcase', 'color' => 'teal'],
        ])->map(fn (array $category) => Category::query()->updateOrCreate(['slug' => $category['slug']], $category));

        LostItem::query()->firstOrCreate(
            ['title' => 'Blue commuter backpack'],
            [
                'user_id' => $user->id,
                'category_id' => $categories->firstWhere('slug', 'bags')->id,
                'description' => 'Navy blue backpack with laptop sleeve and silver water bottle.',
                'reward_amount' => 40,
                'reward_currency' => 'USD',
                'location_name' => 'Downtown Transit Hub',
                'lost_date' => now()->subDays(2),
                'contact_email' => $user->email,
                'status' => 'open',
                'qr_code_token' => (string) Str::uuid(),
                'search_vector' => ['blue', 'commuter', 'backpack', 'laptop', 'transit'],
                'is_featured' => true,
                'moderation_status' => 'approved',
            ]
        );

        FoundItem::query()->firstOrCreate(
            ['title' => 'Wireless earbuds in black case'],
            [
                'user_id' => $user->id,
                'category_id' => $categories->firstWhere('slug', 'electronics')->id,
                'description' => 'Found near food court seating area.',
                'location_name' => 'City Mall Food Court',
                'found_date' => now()->subDay(),
                'contact_email' => $user->email,
                'status' => 'open',
                'qr_code_token' => (string) Str::uuid(),
                'search_vector' => ['wireless', 'earbuds', 'black', 'case', 'mall'],
                'is_featured' => true,
                'moderation_status' => 'approved',
            ]
        );
    }
}
