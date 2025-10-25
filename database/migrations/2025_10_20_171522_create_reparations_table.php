<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Constraint\Constraint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicule_id')
            ->Constrained('vehicules')
            ->cascadeOnUpdate()
            ->cascadeOnDete();
           

            $table->foreignId('technicien_id')
            ->nullable()
            ->contrained('technicien')
            ->cascadeOnUpdate()
            ->cascadeOnDete();

            $table->date('date');
            $table->integer('duree_main_oeuvre');
            $table->text('objet_reparation');
            $table->timestamps();
           
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
