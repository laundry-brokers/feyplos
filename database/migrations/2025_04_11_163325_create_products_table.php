<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique()->nullable();
            $table->string('name')->nullable();
            $table->decimal('wholesale_price', 10, 2)->nullable();
            $table->boolean('available_for_delivery')->nullable();
            $table->string('currency', 3)->default('MXN')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedBigInteger('mark_id');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->integer('stock');
            $table->string('product_image')->nullable();

            $table->integer('created_by_id')->nullable();
            $table->integer('updated_by_id')->nullable();
            $table->integer('deleted_by_id')->nullable();

            $table->foreign('mark_id')->references('id')->on('marks');
            $table->foreign('category_id')->references('id')->on('products_categories');
            $table->foreign('created_by_id')->references('id')->on('users');
            $table->foreign('updated_by_id')->references('id')->on('users');
            $table->foreign('deleted_by_id')->references('id')->on('users');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
