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
        Schema::create('support_requests', function (Blueprint $table) {
            $table->id();
			$table->string('name');
            $table->string('phone', 10);
            $table->string('email');
            $table->string('product_details');
            $table->string('address')->nullable();
            $table->text('message');
            $table->enum('status', ['new', 'in-progress', 'resolved'])->default('new');
            $table->string('ip_address')->nullable();
            $table->enum('source', ['website', 'admin'])->default('website');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};
