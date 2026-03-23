<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_questions', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('answer');
            $table->text('rejected_reason')->nullable()->after('status');
        });

        DB::table('product_questions')
            ->where('is_approved', true)
            ->update(['status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('product_questions', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejected_reason']);
        });
    }
};

