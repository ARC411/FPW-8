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
        Schema::table('buku', function (Blueprint $table) {


            $table->unsignedBigInteger('kategori_buku_id')->nullable()->after('penerbit');

            $table->foreign('kategori_buku_id')
                ->references('id')
                ->on('kategori_buku')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('buku', function (Blueprint $table) {

            $table->dropForeign(['kategori_buku_id']);

            $table->dropColumn('kategori_buku_id');
        });
    }
};
