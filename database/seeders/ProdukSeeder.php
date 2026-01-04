<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produk')->insert([
            [
                'namaproduk'   => 'Apple iPad Mini G2356',
                'jumlahproduk' => 15,
                'deskripsi'    => 'Tablet premium dengan performa tinggi dan desain elegan.',
                'gambar'       => 'product-3.png',
            ],
            [
                'namaproduk'   => 'Samsung Galaxy Tab A9',
                'jumlahproduk' => 20,
                'deskripsi'    => 'Tablet Android untuk kebutuhan multimedia dan kerja.',
                'gambar'       => 'product-4.png',
            ],
            [
                'namaproduk'   => 'Xiaomi Pad 6',
                'jumlahproduk' => 10,
                'deskripsi'    => 'Tablet performa tinggi dengan layar jernih.',
                'gambar'       => 'product-5.png',
            ],
            [
                'namaproduk'   => 'Asus ZenPad',
                'jumlahproduk' => 8,
                'deskripsi'    => 'Tablet ringan dan nyaman untuk penggunaan sehari-hari.',
                'gambar'       => 'product-6.png',
            ],
            [
                'namaproduk'   => 'Apple iPad Pro M2',
                'jumlahproduk' => 12,
                'deskripsi'    => 'Tablet profesional dengan chip M2 super cepat.',
                'gambar'       => 'product-7.png',
            ],
            [
                'namaproduk'   => 'Samsung Galaxy Tab S9',
                'jumlahproduk' => 14,
                'deskripsi'    => 'Tablet flagship Samsung dengan layar AMOLED.',
                'gambar'       => 'product-8.png',
            ],
            [
                'namaproduk'   => 'Lenovo Tab P11',
                'jumlahproduk' => 18,
                'deskripsi'    => 'Tablet multimedia dengan performa stabil.',
                'gambar'       => 'product-9.png',
            ],
            [
                'namaproduk'   => 'Huawei MatePad 11',
                'jumlahproduk' => 9,
                'deskripsi'    => 'Tablet elegan untuk produktivitas dan hiburan.',
                'gambar'       => 'product-10.png',
            ],
            [
                'namaproduk'   => 'Realme Pad X',
                'jumlahproduk' => 16,
                'deskripsi'    => 'Tablet ringan dengan baterai tahan lama.',
                'gambar'       => 'product-11.png',
            ],
            [
                'namaproduk'   => 'Oppo Pad Air',
                'jumlahproduk' => 11,
                'deskripsi'    => 'Tablet tipis dengan desain minimalis.',
                'gambar'       => 'product-12.png',
            ],
            [
                'namaproduk'   => 'Microsoft Surface Go 3',
                'jumlahproduk' => 7,
                'deskripsi'    => 'Tablet Windows fleksibel untuk kerja.',
                'gambar'       => 'product-13.png',
            ],
            [
                'namaproduk'   => 'Amazon Fire HD 10',
                'jumlahproduk' => 22,
                'deskripsi'    => 'Tablet terjangkau untuk hiburan keluarga.',
                'gambar'       => 'product-14.png',
            ],
            [
                'namaproduk'   => 'Acer Iconia Tab',
                'jumlahproduk' => 6,
                'deskripsi'    => 'Tablet basic untuk penggunaan ringan.',
                'gambar'       => 'product-15.png',
            ],
            [
                'namaproduk'   => 'Advan Sketsa 3',
                'jumlahproduk' => 25,
                'deskripsi'    => 'Tablet lokal dengan harga terjangkau.',
                'gambar'       => 'product-16.png',
            ],
            [
                'namaproduk'   => 'Evercoss Bravo Tab',
                'jumlahproduk' => 30,
                'deskripsi'    => 'Tablet ekonomis untuk pelajar.',
                'gambar'       => 'product-17.png',
            ],
            [
                'namaproduk'   => 'iPad Air 5',
                'jumlahproduk' => 13,
                'deskripsi'    => 'Tablet ringan dengan performa tinggi.',
                'gambar'       => 'product-18.png',
            ],
            [
                'namaproduk'   => 'Samsung Galaxy Tab S8 FE',
                'jumlahproduk' => 17,
                'deskripsi'    => 'Tablet Fan Edition dengan fitur lengkap.',
                'gambar'       => 'product-19.png',
            ],
        ]);
    }
}
