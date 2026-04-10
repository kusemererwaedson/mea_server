<?php

namespace Database\Seeders;

use App\Models\{Post, Service, Stat, Testimonial, Setting, SeoMeta, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(['email' => 'admin@eastafricamineral.com'], [
            'name'     => 'Admin',
            'password' => Hash::make(')d2b.U}KRKeo'),
        ]);

        // Stats
        $stats = [
            ['value' => '30+',  'label' => 'Years Experience', 'context' => 'global',  'sort_order' => 1],
            ['value' => '500+', 'label' => 'Happy Clients',    'context' => 'global',  'sort_order' => 2],
            ['value' => '4',    'label' => 'Countries Covered','context' => 'global',  'sort_order' => 3],
            ['value' => '99%',  'label' => 'Purity Guaranteed','context' => 'global',  'sort_order' => 4],
            ['value' => '500+', 'label' => 'Clients Helped',   'context' => 'about',   'sort_order' => 1],
            ['value' => '98%',  'label' => 'Business Daily Growth', 'context' => 'about', 'sort_order' => 2],
            ['value' => '200+', 'label' => 'Projects Completed','context' => 'about',  'sort_order' => 3],
        ];
        foreach ($stats as $s) {
            \App\Models\Stat::firstOrCreate(['label' => $s['label'], 'context' => $s['context']], $s);
        }

        // Testimonials
        Testimonial::firstOrCreate(['name' => 'DAVID WOODS'], [
            'role'   => 'CUSTOMER',
            'text'   => 'I would say i highly recommend this to my friends, acquaintances and family members. The attitude and services are always dedicated',
            'stars'  => 5,
            'active' => true,
        ]);
        Testimonial::firstOrCreate(['name' => 'GREGORY KENNEDY'], [
            'role'   => 'EMPLOYER',
            'text'   => 'Their services are among the best to be honest. Making everything simple and easy, even for beginners and novices like me and my family.',
            'stars'  => 5,
            'active' => true,
        ]);

        // Services / Products
        $services = [
            ['title' => 'Gold Bars',       'description' => 'Premium quality gold bars, ethically sourced from Africa\'s rich mines and refined to meet international standards.', 'image' => '/assets/images/minerals/pure3GoldBars.jpeg',          'sort_order' => 1],
            ['title' => 'Gold Dust',       'description' => 'Finely collected gold dust sourced from trusted African mines, offering high purity and reliability for global buyers.', 'image' => '/assets/images/minerals/Goldsand.jpeg',              'sort_order' => 2],
            ['title' => 'Diamonds',        'description' => 'Exquisite, ethically sourced African diamonds, carefully selected for their brilliance, purity, and lasting value.', 'image' => '/assets/images/minerals/DiamondStone.jpg',           'sort_order' => 3],
            ['title' => 'Copper Cathode',  'description' => 'High-grade copper cathodes sourced from Africa, refined to international standards and ready for industrial and commercial use worldwide.', 'image' => '/assets/images/minerals/coppercathode.jpg',         'sort_order' => 4],
            ['title' => 'Gold Nuggets',    'description' => 'Naturally occurring gold nuggets sourced directly from Africa\'s mines, prized for their purity and authenticity.', 'image' => '/assets/images/minerals/GoldHalfroundedStones.jpeg', 'sort_order' => 5],
            ['title' => 'Gold Bullion',    'description' => 'Certified gold bullion of exceptional purity, sourced from Africa and refined to meet global investment and trading standards.', 'image' => '/assets/images/minerals/GoldBullion.jpg',           'sort_order' => 6],
        ];
        foreach ($services as $s) {
            Service::firstOrCreate(['title' => $s['title']], array_merge($s, [
                'slug'   => \Illuminate\Support\Str::slug($s['title']),
                'active' => true,
            ]));
        }

        // Settings
        $settings = [
            ['key' => 'phone',         'value' => '+256 761341685',              'group' => 'contact'],
            ['key' => 'email',         'value' => 'info@eastafricamineral.com',  'group' => 'contact'],
            ['key' => 'address',       'value' => 'Uganda, East Africa',         'group' => 'contact'],
            ['key' => 'whatsapp',      'value' => '256761341685',                'group' => 'contact'],
            ['key' => 'hours_weekday', 'value' => 'Mon – Sat: 7:00 – 18:00',    'group' => 'hours'],
            ['key' => 'hours_sunday',  'value' => 'Sunday: Closed',             'group' => 'hours'],
            ['key' => 'twitter',       'value' => '#',                           'group' => 'social'],
            ['key' => 'facebook',      'value' => '#',                           'group' => 'social'],
            ['key' => 'instagram',     'value' => '#',                           'group' => 'social'],
        ];
        foreach ($settings as $s) {
            \App\Models\Setting::firstOrCreate(['key' => $s['key']], $s);
        }

        // SEO Meta
        $seoPages = [
            ['route_path' => '/',          'title' => 'East Africa Mineral Consultancy – Gold Trading & Export',    'description' => 'East Africa\'s premier gold trading and consultancy partner. Ethically sourced, certified gold bars, dust, nuggets and bullion.'],
            ['route_path' => '/about',     'title' => 'About Us – East Africa Mineral Consultancy',                 'description' => 'Learn about our 30 years of experience in gold trading, mining consultancy, and ethical sourcing across East Africa.'],
            ['route_path' => '/services',  'title' => 'Our Services – Gold Bars, Dust, Diamonds & More',           'description' => 'Browse our premium mineral products including gold bars, gold dust, diamonds, copper cathode, gold nuggets and bullion.'],
            ['route_path' => '/gold-news', 'title' => 'Gold News – East Africa Mineral Consultancy',               'description' => 'Latest news, guides and insights on African gold trading, export regulations, and market trends.'],
            ['route_path' => '/contact',   'title' => 'Contact Us – East Africa Mineral Consultancy',              'description' => 'Get in touch with our team for gold trading inquiries, export documentation, and consultancy services.'],
        ];
        foreach ($seoPages as $s) {
            SeoMeta::firstOrCreate(['route_path' => $s['route_path']], array_merge($s, ['og_type' => 'website']));
        }

        // Posts (Gold News)
        $posts = [
            [
                'title'          => 'African Gold Bars for Sale',
                'category'       => 'Marketing Plan',
                'author'         => 'Mukisa',
                'excerpt'        => 'Discover our premium selection of African gold bars, sourced directly from certified miners and refined to meet international purity standards.',
                'content'        => "African gold bars represent one of the most sought-after commodities in the global precious metals market. Our selection is sourced directly from certified miners across East Africa, refined to meet international purity standards of 99.5% and above.\n\nEach bar undergoes rigorous quality testing and comes with full documentation including assay certificates, chain of custody records, and export certification from the relevant government authorities.\n\nContact us today to request a product catalogue or to speak with one of our gold trading specialists.",
                'featured_image' => '/assets/images/minerals/GoldBarsMultiple.jpeg',
                'tags'           => ['Gold Bars', 'Investment', 'Africa'],
                'status'         => 'published',
            ],
            [
                'title'          => 'Buy Gold Bullion Bars Online',
                'category'       => 'Awards',
                'author'         => 'Mukisa',
                'excerpt'        => 'Learn how to safely purchase gold bullion bars online from trusted African sources.',
                'content'        => "Purchasing gold bullion bars online has never been more accessible, but it requires working with a trusted and transparent supplier. East Africa Mineral Consultancy provides a secure, fully documented process for international buyers.\n\nEvery transaction is backed by legal contracts and supported by our compliance team to ensure adherence to both local and international anti-money laundering regulations.",
                'featured_image' => '/assets/images/minerals/4Goldbarspaperunderneath.jpeg',
                'tags'           => ['Gold Bullion', 'Online Trading', 'Security'],
                'status'         => 'published',
            ],
            [
                'title'          => 'A Guide To Buy Gold From Africa',
                'category'       => 'Marketing Plan',
                'author'         => 'Mukisa',
                'excerpt'        => 'A comprehensive guide for international buyers looking to source gold directly from African mines.',
                'content'        => "Sourcing gold directly from Africa offers significant advantages in terms of pricing and traceability. However, navigating the regulatory landscape requires expertise and local knowledge.\n\nEast Africa Mineral Consultancy handles all documentation, logistics, and compliance on behalf of our clients, making the process seamless and fully compliant.",
                'featured_image' => '/assets/images/minerals/flaggedSealedGoldBar.jpeg',
                'tags'           => ['Guide', 'Export', 'Documentation'],
                'status'         => 'published',
            ],
            [
                'title'          => 'Understanding Gold Purity Standards',
                'category'       => 'Marketing Plan',
                'author'         => 'Mukisa',
                'excerpt'        => 'Gold purity is measured in karats and fineness. Learn the difference between 22K and 24K gold.',
                'content'        => "Gold purity is one of the most critical factors when buying or selling gold.\n\nKarat System:\n- 24K gold is 99.9% pure\n- 22K gold is 91.7% pure\n- 18K gold is 75% pure\n\nAt East Africa Mineral Consultancy, all gold bars we supply are refined to a minimum fineness of 995 (99.5%), meeting the LBMA Good Delivery standard.",
                'featured_image' => '/assets/images/minerals/flaggedSealedGoldBar.jpeg',
                'tags'           => ['Purity', 'Standards', 'Quality'],
                'status'         => 'published',
            ],
            [
                'title'          => 'Gold Mining in Uganda: An Overview',
                'category'       => 'Awards',
                'author'         => 'Mukisa',
                'excerpt'        => "Uganda's southwestern region holds some of East Africa's richest gold deposits.",
                'content'        => "Uganda is home to some of the most significant gold deposits in East Africa, particularly in the southwestern regions of Busia, Mubende, and Karamoja.\n\nEast Africa Mineral Consultancy works directly with licensed ASM cooperatives to ensure fair pricing, safe working conditions, and compliance with environmental standards.",
                'featured_image' => '/assets/images/minerals/GoldTunnelMinning.jpeg',
                'tags'           => ['Uganda', 'Mining', 'Fair Trade'],
                'status'         => 'published',
            ],
            [
                'title'          => 'How to Safely Export Gold from Africa',
                'category'       => 'Marketing Plan',
                'author'         => 'Mukisa',
                'excerpt'        => 'Exporting gold from Africa requires careful compliance with local and international regulations.',
                'content'        => "Exporting gold from Africa is a highly regulated process that requires strict compliance with both local laws and international standards.\n\nEast Africa Mineral Consultancy manages the entire export process on behalf of our clients, ensuring every shipment is fully legal, documented, and delivered on time.",
                'featured_image' => '/assets/images/minerals/multiplecasedpackedGoldbars.jpeg',
                'tags'           => ['Export', 'Compliance', 'Logistics'],
                'status'         => 'published',
            ],
        ];

        foreach ($posts as $p) {
            Post::firstOrCreate(['title' => $p['title']], array_merge($p, [
                'slug' => \Illuminate\Support\Str::slug($p['title']),
            ]));
        }
    }
}
