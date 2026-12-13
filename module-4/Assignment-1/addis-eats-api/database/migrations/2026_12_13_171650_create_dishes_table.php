<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        schema::create('dishes', function(Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->unsignedInteger('price');
            $table->boolean('is_fasting')->default(false);
            $table->string('area', 60)->index();
            $table->unsignedInteger('cost_price')->default(0);
            $table->text('supplier_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });

    }
    public function down(): Void
    {
        Schema::dropIfExsit('dishes');
    }
};