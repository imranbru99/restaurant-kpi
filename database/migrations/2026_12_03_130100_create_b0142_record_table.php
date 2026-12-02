<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0142_record', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no');
            $table->string('table_code');
            $table->string('course_name');
            $table->decimal('bill_total', 12, 2)->default(0);
            $table->string('owner_name');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0142_record');
    }
};
