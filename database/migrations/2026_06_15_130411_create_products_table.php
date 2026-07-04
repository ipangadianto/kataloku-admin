<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->boolean('is_flash_sale')
                ->default(false)
                ->after('promo_price');

            $table->integer('flash_price')
                ->nullable()
                ->after('is_flash_sale');

            $table->timestamp('flash_start_at')
                ->nullable()
                ->after('flash_price');

            $table->timestamp('flash_end_at')
                ->nullable()
                ->after('flash_start_at');

        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropColumn([

                'is_flash_sale',

                'flash_price',

                'flash_start_at',

                'flash_end_at',

            ]);

        });
    }
};