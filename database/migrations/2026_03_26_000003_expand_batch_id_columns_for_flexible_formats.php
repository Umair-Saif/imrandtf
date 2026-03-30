<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE products MODIFY batch_number TEXT NULL');
            DB::statement('ALTER TABLE products MODIFY batch_id TEXT NULL');
            DB::statement('ALTER TABLE unload_operations MODIFY batch_id TEXT NULL');
            DB::statement('ALTER TABLE transport_document_products MODIFY batch_number TEXT NULL');
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE products ALTER COLUMN batch_number TYPE TEXT');
            DB::statement('ALTER TABLE products ALTER COLUMN batch_id TYPE TEXT');
            DB::statement('ALTER TABLE unload_operations ALTER COLUMN batch_id TYPE TEXT');
            DB::statement('ALTER TABLE transport_document_products ALTER COLUMN batch_number TYPE TEXT');
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE products MODIFY batch_number VARCHAR(255) NULL');
            DB::statement('ALTER TABLE products MODIFY batch_id VARCHAR(255) NULL');
            DB::statement('ALTER TABLE unload_operations MODIFY batch_id VARCHAR(255) NULL');
            DB::statement('ALTER TABLE transport_document_products MODIFY batch_number VARCHAR(255) NULL');
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE products ALTER COLUMN batch_number TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE products ALTER COLUMN batch_id TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE unload_operations ALTER COLUMN batch_id TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE transport_document_products ALTER COLUMN batch_number TYPE VARCHAR(255)');
        }
    }
};
