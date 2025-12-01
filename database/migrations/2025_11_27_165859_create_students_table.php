<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('mobile', 20);
        $table->enum('gender', ['male','female','other'])->nullable();
        $table->integer('sub1')->default(0);
        $table->integer('sub2')->default(0);
        $table->integer('sub3')->default(0);
        $table->integer('sub4')->default(0);
        $table->integer('sub5')->default(0);
        // optional: store computed values
        $table->integer('total')->nullable();
        $table->decimal('percentage', 5, 2)->nullable();
        $table->string('result')->nullable(); // Pass / Fail
        $table->string('grade')->nullable(); // A/B/C...
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
