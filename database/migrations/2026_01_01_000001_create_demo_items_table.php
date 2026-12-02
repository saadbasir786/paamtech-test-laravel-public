<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('demo_items')) {
            Schema::create('demo_items', function (Blueprint $table) {
                $table->id();
                $table->string('label');
                $table->timestamps();
            });
        }

        if (DB::table('demo_items')->count() === 0) {
            DB::table('demo_items')->insert([
                'label' => 'initial-migration-row',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_items');
    }
};
