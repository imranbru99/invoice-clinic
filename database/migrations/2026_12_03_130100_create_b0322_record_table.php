<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0322_record', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('bill_to');
            $table->date('due_on')->nullable();
            $table->boolean('paid_in_full')->default(false);
            $table->boolean('consent_on_file')->default(false);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0322_record');
    }
};
