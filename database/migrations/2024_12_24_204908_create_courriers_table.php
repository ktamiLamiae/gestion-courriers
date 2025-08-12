<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('courriers', function (Blueprint $table) {
    //         $table->id();
    //         $table->string('titre');
    //         $table->text('description')->nullable();
    //         $table->string('type')->nullable();
    //         $table->string('nature')->nullable();
    //         $table->string('reference_number')->unique();
    //         $table->date('deadline')->nullable();
    //         $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
    //         $table->foreignId('statut_id')->constrained('statuts')->onDelete('cascade');
    //         $table->foreignId('categorie_id')->nullable()->constrained('categories')->onDelete('set null'); 
    //         // $table->foreignId('archive_id')->nullable()->constrained('archives')->onDelete('set null');
    //         // $table->string('nom_organisation')->nullable();
    //         $table->foreignId('expediteur_id')->constrained('users')->onDelete('cascade'); 
    //         $table->foreignId('destinataire_id')->constrained('users')->onDelete('cascade');
    //         $table->date('date_reception')->nullable();
    //         $table->date('date_envoi')->nullable();
    //         $table->timestamps();
    //     });
    // }
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('type');
            $table->string('nature');
            $table->string('reference_number')->unique(); 
            $table->date('deadline')->nullable(); 
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null'); 
            $table->foreignId('statut_id')->constrained('statuts')->onDelete('cascade'); 
            $table->foreignId('expediteur_id')->constrained('users')->onDelete('cascade'); 
            $table->foreignId('destinataire_id')->constrained('users')->onDelete('cascade'); 
            $table->date('date_reception')->nullable(); 
            $table->date('date_envoi')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
};
