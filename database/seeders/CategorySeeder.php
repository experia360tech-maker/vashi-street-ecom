<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const TREE = [
        'Clothing' => ['Tops', 'Dresses', 'Knitwear', 'Bottoms'],
        'Jewellery' => ['Earrings', 'Necklaces', 'Bracelets', 'Rings'],
        'Bags' => ['Totes', 'Shoulder bags', 'Clutches'],
        'Beauty' => ['Skincare', 'Makeup', 'Haircare'],
        'Accessories' => ['Scarves', 'Belts', 'Sunglasses'],
        'Watches' => ['Everyday', 'Dress'],
        'Home Decor' => ['Candles', 'Textiles', 'Decor'],
        'Gifts' => ['For her', 'Gift sets'],
    ];

    public function run(): void
    {
        $this->seedTree();
    }

    /** @return array<string, int> */
    public function seedTree(): array
    {
        $ids = [];
        $order = 1;
        foreach (self::TREE as $name => $children) {
            $parent = Category::firstOrCreate(['name' => $name, 'parent_id' => null], ['sort_order' => $order++, 'is_active' => true]);
            foreach ($children as $index => $child) {
                $ids[$child] = Category::firstOrCreate(['name' => $child, 'parent_id' => $parent->id], ['sort_order' => $index + 1, 'is_active' => true])->id;
            }
        }

        return $ids;
    }
}
