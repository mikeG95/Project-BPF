<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $table->string('nama_pembeli')->after('id');
        $table->string('no_hp')->after('nama_pembeli');
        $table->text('alamat')->after('no_hp');
        $table->decimal('total_harga', 15, 2)->default(0)->after('alamat');
        $table->string('status')->default('Menunggu')->after('total_harga');
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $table->dropColumn([
            'nama_pembeli',
            'no_hp',
            'alamat',
            'total_harga',
            'status',
        ]);
    });
}
};
