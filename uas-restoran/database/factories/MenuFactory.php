<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Makanan Utama', 'Makanan Ringan', 'Minuman', 'Dessert'];
        $menuNames = [
            'Nasi Goreng', 'Mie Ayam', 'Ayam Bakar', 'Soto Ayam', 'Rendang', 
            'Gado-Gado', 'Sate Ayam', 'Bakso', 'Nasi Uduk', 'Ayam Geprek',
            'Es Teh', 'Jus Alpukat', 'Kopi', 'Jus Jeruk', 'Es Campur'
        ];
        
        static $counter = 0;
        $counter++;
        
        return [
            'id_menu' => 'MN' . str_pad($counter, 3, '0', STR_PAD_LEFT),
            'gambar' => 'menu' . $counter . '.jpg',
            'nama_menu' => $menuNames[array_rand($menuNames)],
            'kategori' => $categories[array_rand($categories)],
            'harga' => $this->faker->numberBetween(10000, 100000),
            'deskripsi' => $this->faker->paragraph(3),
        ];
    }
}
