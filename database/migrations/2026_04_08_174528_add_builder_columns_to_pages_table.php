<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasColumn('pages', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('sections');
            }
            if (!Schema::hasColumn('pages', 'custom_css')) {
                $table->longText('custom_css')->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('pages', 'elements')) {
                $table->json('elements')->nullable()->after('custom_css');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'custom_css', 'elements']);
        });
    }
};
