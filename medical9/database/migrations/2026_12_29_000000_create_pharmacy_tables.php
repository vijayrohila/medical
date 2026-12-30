<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('retail'); // retail | hospital
            $table->string('owner_name')->nullable();
            $table->string('address', 500);
            $table->string('district');
            $table->string('pincode', 6)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('hours')->nullable();
            $table->string('pharmacist_name');
            $table->string('pharmacist_reg_no');
            $table->string('pharmacist_photo')->nullable();
            $table->boolean('photo_consent')->default(false);
            $table->string('public_url')->nullable();
            $table->timestamp('stock_updated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('licences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('form');
            $table->string('number');
            $table->date('valid_until')->nullable();
        });

        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->string('manufacturer')->nullable();
            $table->string('batch')->nullable();
            $table->date('expiry')->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('ptr', 10, 2)->nullable();
            $table->decimal('ptc', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_items');
        Schema::dropIfExists('licences');
        Schema::dropIfExists('stores');
    }
};
