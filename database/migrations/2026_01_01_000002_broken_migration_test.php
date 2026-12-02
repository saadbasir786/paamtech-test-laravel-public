<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        throw new \RuntimeException('Intentional broken migration for DEC-040 E2E test');
    }

    public function down(): void
    {
        // Nothing to roll back
    }
};
