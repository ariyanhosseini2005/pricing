<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('width')->default(0);
            $table->integer('height')->default(0);
            $table->string('label')->nullable(); // برابر با "10x15" یا "A4"
            $table->integer('base_price')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sizes');
    }
};
