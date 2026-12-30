
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_skills', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('skill_id')
                ->constrained('skills')
                ->restrictOnDelete();

            $table->unsignedInteger('required_members')->default(1);

            $table->unique(['project_id', 'skill_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_skills');
    }
};
