<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Besi & Baja
            [
                'barcode' => 'BRG001',
                'name' => 'Besi Beton 8mm',
                'category' => 'Besi & Baja',
                'unit' => 'batang',
                'stock' => 150,
                'min_stock' => 20,
                'price' => 45000,
                'description' => 'Besi beton ukuran 8mm panjang 12 meter',
            ],
            [
                'barcode' => 'BRG002',
                'name' => 'Besi Beton 10mm',
                'category' => 'Besi & Baja',
                'unit' => 'batang',
                'stock' => 120,
                'min_stock' => 20,
                'price' => 65000,
                'description' => 'Besi beton ukuran 10mm panjang 12 meter',
            ],
            [
                'barcode' => 'BRG003',
                'name' => 'Besi Beton 12mm',
                'category' => 'Besi & Baja',
                'unit' => 'batang',
                'stock' => 100,
                'min_stock' => 15,
                'price' => 95000,
                'description' => 'Besi beton ukuran 12mm panjang 12 meter',
            ],
            [
                'barcode' => 'BRG004',
                'name' => 'Besi Hollow 4x4',
                'category' => 'Besi & Baja',
                'unit' => 'batang',
                'stock' => 80,
                'min_stock' => 10,
                'price' => 85000,
                'description' => 'Besi hollow 4x4 cm panjang 6 meter',
            ],
            [
                'barcode' => 'BRG005',
                'name' => 'Besi Siku 4x4',
                'category' => 'Besi & Baja',
                'unit' => 'batang',
                'stock' => 60,
                'min_stock' => 10,
                'price' => 75000,
                'description' => 'Besi siku 4x4 cm panjang 6 meter',
            ],
            [
                'barcode' => 'BRG006',
                'name' => 'Plat Besi 2mm',
                'category' => 'Besi & Baja',
                'unit' => 'lembar',
                'stock' => 25,
                'min_stock' => 5,
                'price' => 350000,
                'description' => 'Plat besi tebal 2mm ukuran 120x240 cm',
            ],

            // Pipa
            [
                'barcode' => 'BRG007',
                'name' => 'Pipa Galvanis 1 inch',
                'category' => 'Pipa',
                'unit' => 'batang',
                'stock' => 50,
                'min_stock' => 10,
                'price' => 120000,
                'description' => 'Pipa galvanis 1 inch panjang 6 meter',
            ],
            [
                'barcode' => 'BRG008',
                'name' => 'Pipa Galvanis 2 inch',
                'category' => 'Pipa',
                'unit' => 'batang',
                'stock' => 40,
                'min_stock' => 8,
                'price' => 185000,
                'description' => 'Pipa galvanis 2 inch panjang 6 meter',
            ],
            [
                'barcode' => 'BRG009',
                'name' => 'Pipa PVC 3 inch',
                'category' => 'Pipa',
                'unit' => 'batang',
                'stock' => 75,
                'min_stock' => 15,
                'price' => 65000,
                'description' => 'Pipa PVC 3 inch panjang 4 meter',
            ],

            // Seng & Atap
            [
                'barcode' => 'BRG010',
                'name' => 'Seng Gelombang',
                'category' => 'Seng & Atap',
                'unit' => 'lembar',
                'stock' => 200,
                'min_stock' => 30,
                'price' => 55000,
                'description' => 'Seng gelombang ukuran 80x180 cm',
            ],
            [
                'barcode' => 'BRG011',
                'name' => 'Spandek 0.3mm',
                'category' => 'Seng & Atap',
                'unit' => 'lembar',
                'stock' => 100,
                'min_stock' => 20,
                'price' => 95000,
                'description' => 'Atap spandek tebal 0.3mm panjang 4 meter',
            ],
            [
                'barcode' => 'BRG012',
                'name' => 'Genteng Metal',
                'category' => 'Seng & Atap',
                'unit' => 'lembar',
                'stock' => 150,
                'min_stock' => 25,
                'price' => 45000,
                'description' => 'Genteng metal rainbow',
            ],

            // Kawat & Paku
            [
                'barcode' => 'BRG013',
                'name' => 'Kawat Bendrat',
                'category' => 'Kawat & Paku',
                'unit' => 'kg',
                'stock' => 100,
                'min_stock' => 20,
                'price' => 18000,
                'description' => 'Kawat bendrat untuk pengikatan besi',
            ],
            [
                'barcode' => 'BRG014',
                'name' => 'Kawat Duri',
                'category' => 'Kawat & Paku',
                'unit' => 'roll',
                'stock' => 30,
                'min_stock' => 5,
                'price' => 150000,
                'description' => 'Kawat duri panjang 50 meter per roll',
            ],
            [
                'barcode' => 'BRG015',
                'name' => 'Paku 5 cm',
                'category' => 'Kawat & Paku',
                'unit' => 'kg',
                'stock' => 80,
                'min_stock' => 15,
                'price' => 22000,
                'description' => 'Paku ukuran 5 cm',
            ],
            [
                'barcode' => 'BRG016',
                'name' => 'Paku 7 cm',
                'category' => 'Kawat & Paku',
                'unit' => 'kg',
                'stock' => 70,
                'min_stock' => 15,
                'price' => 22000,
                'description' => 'Paku ukuran 7 cm',
            ],
            [
                'barcode' => 'BRG017',
                'name' => 'Paku 10 cm',
                'category' => 'Kawat & Paku',
                'unit' => 'kg',
                'stock' => 50,
                'min_stock' => 10,
                'price' => 24000,
                'description' => 'Paku ukuran 10 cm',
            ],

            // Alat & Aksesoris
            [
                'barcode' => 'BRG018',
                'name' => 'Engsel Pintu 4 inch',
                'category' => 'Alat & Aksesoris',
                'unit' => 'pasang',
                'stock' => 100,
                'min_stock' => 20,
                'price' => 25000,
                'description' => 'Engsel pintu stainless 4 inch',
            ],
            [
                'barcode' => 'BRG019',
                'name' => 'Kunci Pintu',
                'category' => 'Alat & Aksesoris',
                'unit' => 'set',
                'stock' => 40,
                'min_stock' => 10,
                'price' => 85000,
                'description' => 'Kunci pintu handle set',
            ],
            [
                'barcode' => 'BRG020',
                'name' => 'Gembok 50mm',
                'category' => 'Alat & Aksesoris',
                'unit' => 'pcs',
                'stock' => 60,
                'min_stock' => 15,
                'price' => 35000,
                'description' => 'Gembok kuningan ukuran 50mm',
            ],
            [
                'barcode' => 'BRG021',
                'name' => 'Baut 10mm',
                'category' => 'Alat & Aksesoris',
                'unit' => 'pcs',
                'stock' => 500,
                'min_stock' => 100,
                'price' => 1500,
                'description' => 'Baut mur ukuran 10mm',
            ],
            [
                'barcode' => 'BRG022',
                'name' => 'Sekrup 2 inch',
                'category' => 'Alat & Aksesoris',
                'unit' => 'box',
                'stock' => 45,
                'min_stock' => 10,
                'price' => 35000,
                'description' => 'Sekrup 2 inch isi 100 pcs per box',
            ],

            // Cat & Pelapis
            [
                'barcode' => 'BRG023',
                'name' => 'Cat Besi Hitam 1kg',
                'category' => 'Cat & Pelapis',
                'unit' => 'kaleng',
                'stock' => 30,
                'min_stock' => 10,
                'price' => 45000,
                'description' => 'Cat besi warna hitam 1 kg',
            ],
            [
                'barcode' => 'BRG024',
                'name' => 'Thinner A',
                'category' => 'Cat & Pelapis',
                'unit' => 'liter',
                'stock' => 50,
                'min_stock' => 15,
                'price' => 25000,
                'description' => 'Thinner A untuk pengencer cat',
            ],
            [
                'barcode' => 'BRG025',
                'name' => 'Anti Karat Primer',
                'category' => 'Cat & Pelapis',
                'unit' => 'kaleng',
                'stock' => 25,
                'min_stock' => 8,
                'price' => 65000,
                'description' => 'Cat dasar anti karat 1 kg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
