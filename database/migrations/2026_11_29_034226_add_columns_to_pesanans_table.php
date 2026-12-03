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
        if (!Schema::hasColumn('pesanans', 'nama_pembeli')) {
            $table->string('nama_pembeli')->after('id');
        }

        if (!Schema::hasColumn('pesanans', 'no_hp')) {
            $table->string('no_hp')->after('nama_pembeli');
        }

        if (!Schema::hasColumn('pesanans', 'alamat')) {
            $table->text('alamat')->after('no_hp');
        }

        if (!Schema::hasColumn('pesanans', 'total_harga')) {
            $table->decimal('total_harga', 15, 2)
                  ->default(0)->after('alamat');
        }

        if (!Schema::hasColumn('pesanans', 'status')) {
            $table->string('status')
                  ->default('Menunggu')->after('total_harga');
        }
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $table->dropColumn([
            'nama_pembeli',
            'no_hp',
            'alamat',
            'total_harga',
            'status'
        ]);
    });
}
};
