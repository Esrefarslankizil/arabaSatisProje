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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('damage_id')->nullable();
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('district_id');
            $table->year('year');
            $table->text('damage');
            $table->string('color')->nullable();
            $table->unsignedBigInteger('km');
            $table->boolean('warranty_status')->nullable();
            $table->tinyInteger('gear_type')->nullable();
            $table->tinyInteger('fuel_type')->nullable();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->boolean('status')->comment('false - ilan admin tarafından onaylanmadı , true - ilan admin tarafından onaylandı ');
            $table->softDeletes();
            $table->timestamps();


            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('model_id')->on('car_brand_models')->references('id')->onDelete('cascade');
            $table->foreign('district_id')->on('districts')->references('id')->onDelete('cascade');
            $table->foreign('damage_id')->on('damages')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
