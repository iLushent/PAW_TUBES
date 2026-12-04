<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        $this->call([
            UserSeeder::class,        
            MasterDataSeeder::class,  
            ProductSeeder::class,     
        ]);

        // 4. Data transaksi dummy (dibuat Pischa): jalan otomatis bila file-nya sudah ada.
        if (class_exists(TransactionSeeder::class)) {
            $this->call(TransactionSeeder::class);
        }
    }
}