<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Products;
use App\Models\Banner;
use App\Models\Contactlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Owner',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Discover available images
        $categoryImages = array_map(fn($f) => basename($f), File::files(public_path('Category')));
        $productImages = array_map(fn($f) => basename($f), File::files(public_path('product')));
        $bannerImages = array_map(fn($f) => basename($f), File::files(public_path('banner')));

        $catImg1 = $categoryImages[0] ?? 'category.png';
        $catImg2 = $categoryImages[1] ?? $catImg1;
        $catImg3 = $categoryImages[2] ?? $catImg1;
        $catImg4 = $categoryImages[3] ?? $catImg1;

        // 3. Seed Categories
        $categoriesData = [
            ['name' => 'Royal Sweets & Mithai', 'image' => $catImg1],
            ['name' => 'Artisan Namkeen & Farsan', 'image' => $catImg2],
            ['name' => 'Premium Dry Fruits & Nuts', 'image' => $catImg3],
            ['name' => 'Signature Cookies & Bakery', 'image' => $catImg4],
        ];

        $createdCategories = [];
        foreach ($categoriesData as $c) {
            $createdCategories[] = Category::firstOrCreate(['name' => $c['name']], ['image' => $c['image']]);
        }

        // 4. Seed Products
        $pImg = fn($index) => $productImages[$index % max(1, count($productImages))] ?? '1.jpg';

        $productsData = [
            [
                'name' => 'Signature Kaju Katli (Pure Silver Vark)',
                'category_id' => $createdCategories[0]->id,
                'image1' => $pImg(0),
                'image2' => $pImg(1),
                'image3' => $pImg(2),
                'image4' => $pImg(3),
                'description' => 'Made from premium Goan cashews and pure desi ghee with authentic royal recipe. Silky texture that melts gracefully in your mouth with edible silver vark.',
            ],
            [
                'name' => 'Motichoor Ladoo (Pure Desi Ghee)',
                'category_id' => $createdCategories[0]->id,
                'image1' => $pImg(4),
                'image2' => $pImg(5),
                'image3' => $pImg(6),
                'image4' => $pImg(7),
                'description' => 'Crafted with fine gram flour pearls delicately infused with saffron and green cardamom, soaked in rich sugar elixir and pure cow ghee.',
            ],
            [
                'name' => 'Royal Dry Fruit Anjeer Barfi',
                'category_id' => $createdCategories[0]->id,
                'image1' => $pImg(8),
                'image2' => $pImg(9),
                'image3' => $pImg(10),
                'image4' => $pImg(11),
                'description' => 'Zero added refined sugar; prepared exclusively with handpicked Turkish figs, Iranian pistachios, and California almonds.',
            ],
            [
                'name' => 'Artisanal Ratlami Sev & Spicy Mixture',
                'category_id' => $createdCategories[1]->id,
                'image1' => $pImg(12),
                'image2' => $pImg(13),
                'image3' => $pImg(14),
                'image4' => $pImg(15),
                'description' => 'Crunchy besan strands laced with freshly crushed clove, black pepper, and hing for the quintessential royal crunch.',
            ],
            [
                'name' => 'Crispy Methi Mathri & Farsan Platter',
                'category_id' => $createdCategories[1]->id,
                'image1' => $pImg(16),
                'image2' => $pImg(17),
                'image3' => $pImg(18),
                'image4' => $pImg(19),
                'description' => 'Flaky whole-wheat crisps flavored with aromatic Kasuri methi and roasted ajwain. The perfect companion for evening masala chai.',
            ],
            [
                'name' => 'Jumbo Roasted Salted Pistachios & Almonds',
                'category_id' => $createdCategories[2]->id,
                'image1' => $pImg(20),
                'image2' => $pImg(21),
                'image3' => $pImg(22),
                'image4' => $pImg(23),
                'description' => 'Slow dry-roasted to golden perfection with natural Himalayan pink salt. High protein, nutrient-dense snacking luxury.',
            ],
            [
                'name' => 'Handcrafted Pista Butter Cookies',
                'category_id' => $createdCategories[3]->id,
                'image1' => $pImg(24),
                'image2' => $pImg(25),
                'image3' => $pImg(26),
                'image4' => $pImg(27),
                'description' => 'Rich buttery tea-time biscuits packed with toasted pistachios and cardamom. Baked fresh daily in small artisan batches.',
            ],
        ];

        foreach ($productsData as $prod) {
            Products::firstOrCreate(['name' => $prod['name']], $prod);
        }

        // 5. Seed Banners
        $bImg = fn($index) => $bannerImages[$index % max(1, count($bannerImages))] ?? '1.png';

        $bannersData = [
            [
                'heading1' => 'Royal Heritage Taste',
                'heading2' => 'Handcrafted Sweets & Pure Desi Ghee Mithai',
                'paragrap' => 'Discover generational recipes perfected over 50+ years. Every bite is an ode to Indian celebratory luxury.',
                'image' => $bImg(0),
            ],
            [
                'heading1' => 'Festive Gift Collection',
                'heading2' => 'Exclusive Luxury Hampers & Dry Fruits',
                'paragrap' => 'Delight your loved ones with bespoke wooden gift boxes featuring gourmet sweets and California almonds.',
                'image' => $bImg(1),
            ],
            [
                'heading1' => 'Fresh Daily Savories',
                'heading2' => 'Crisp Artisanal Namkeen & Chai Pairings',
                'paragrap' => 'Traditional roasted farsan made with authentic stone-ground spices and zero preservatives.',
                'image' => $bImg(2),
            ],
        ];

        foreach ($bannersData as $b) {
            Banner::firstOrCreate(['heading1' => $b['heading1']], $b);
        }

        // 6. Seed Inquiries for Admin Dashboard
        $contactsData = [
            [
                'name' => 'Rajesh Sharma',
                'email' => 'rajesh.sharma@gmail.com',
                'subject' => 'Corporate Diwali Gifting Inquiry (500 Hampers)',
                'message' => 'Looking to order customized luxury dry fruit boxes and kaju sweets for our annual executive meeting.',
            ],
            [
                'name' => 'Pooja Patel',
                'email' => 'pooja.patel@outlook.com',
                'subject' => 'Wedding Sweets Order Consultation',
                'message' => 'Need 200 boxes of assorted traditional mithai with customized golden packaging for a wedding in Ahmedabad.',
            ],
            [
                'name' => 'Amitabh Verma',
                'email' => 'verma.amitabh@techcorp.in',
                'subject' => 'Express Delivery to Mumbai',
                'message' => 'Can we arrange next-day temperature-controlled shipping for fresh Motichoor Ladoos and Kaju Katli?',
            ],
            [
                'name' => 'Sneha Desai',
                'email' => 'sneha.d@gmail.com',
                'subject' => 'Bulk Export Inquiries for UK',
                'message' => 'Inquiring regarding shelf life and certifications for exporting vacuum-packed Namkeen packets to London.',
            ],
        ];

        foreach ($contactsData as $c) {
            Contactlist::firstOrCreate(['email' => $c['email']], $c);
        }
    }
}
