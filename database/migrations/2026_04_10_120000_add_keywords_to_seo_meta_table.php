<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seo_meta', function (Blueprint $table) {
            if (!Schema::hasColumn('seo_meta', 'keywords')) {
                $table->string('keywords')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seo_meta', function (Blueprint $table) {
            if (Schema::hasColumn('seo_meta', 'keywords')) {
                $table->dropColumn('keywords');
            }
        });
    }
};
