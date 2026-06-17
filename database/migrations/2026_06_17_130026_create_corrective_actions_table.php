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
        Schema::create('corrective_actions', function (Blueprint $table) {

    $table->id();

    $table->foreignId('audit_finding_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('action');

    $table->string('assigned_to');

    $table->date('target_date');

    $table->enum('status',[
        'Open',
        'In Progress',
        'Completed'
    ]);

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corrective_actions');
    }
};
