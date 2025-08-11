<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->unsignedInteger('queue_number')->nullable()->after('block_id');
            $table->index(['block_id', 'queue_number'], 'deliveries_block_id_queue_number_index');
        });
    }

    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropIndex('deliveries_block_id_queue_number_index');
            $table->dropColumn('queue_number');
        });
    }
};
