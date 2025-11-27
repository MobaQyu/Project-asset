<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_assets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('serial_number')->unique();
            $table->text('description')->nullable();
            $table->string('location');
            $table->enum('status', ['available', 'in_use', 'maintenance', 'broken'])->default('available');
            $table->date('purchase_date');
            $table->decimal('purchase_price', 10, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('assets');
    }
}