<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('username')->nullable()->unique()->after('name'));
        Schema::table('laptop', function (Blueprint $t) {
            foreach (['prosesor', 'memori', 'penyimpanan', 'layar', 'grafis', 'sistem_operasi'] as $k) $t->string($k)->nullable();
            $t->text('deskripsi')->nullable();
        });
    }
    public function down(): void {
        Schema::table('laptop', fn (Blueprint $t) => $t->dropColumn(['prosesor', 'memori', 'penyimpanan', 'layar', 'grafis', 'sistem_operasi', 'deskripsi']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('username'));
    }
};
