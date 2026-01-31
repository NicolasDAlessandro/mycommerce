<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('sku')->nullable()->unique();
            $table->string('nombre');
            $table->string('categoria')->nullable();
            $table->decimal('precio', 12, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->string('proveedor')->nullable();
            $table->string('moneda', 5)->default('ARS');
            $table->boolean('activo')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
