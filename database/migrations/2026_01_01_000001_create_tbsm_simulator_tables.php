<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nis_nip', 32)->unique();
            $table->string('name', 120);
            $table->string('password');
            $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->index();
            $table->string('class_name', 40)->nullable()->index();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('subsystems', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subsystem_id')->constrained('subsystems')->cascadeOnDelete();
            $table->string('code', 32)->unique();
            $table->string('name', 100);
            $table->string('sprite_path', 200)->nullable();
            $table->string('glb_model_path', 200)->nullable();
            $table->float('pos_x')->default(0);
            $table->float('pos_y')->default(0);
            $table->boolean('is_busbar')->default(false);
            $table->timestamps();
        });

        Schema::create('terminals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('component_id')->constrained('components')->cascadeOnDelete();
            $table->string('terminal_key', 64)->unique(); // e.g., HORN:G
            $table->string('pin_label', 24);
            $table->string('wire_color_code', 16);
            $table->string('wire_color_hex', 16);
            $table->string('electrical_type', 32)->index();
            $table->float('rel_x')->default(0);
            $table->float('rel_y')->default(0);
            $table->timestamps();
            $table->index('component_id');
        });

        Schema::create('scenarios', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique(); // BL-01..35, TR-01..40
            $table->foreignId('subsystem_id')->constrained('subsystems')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->enum('mode', ['build', 'troubleshoot'])->index();
            $table->unsignedTinyInteger('difficulty')->default(1);
            $table->string('title', 160);
            $table->text('symptom_text');
            $table->text('hint_text')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('scenario_wires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->constrained('scenarios')->cascadeOnDelete();
            $table->enum('wire_role', ['expected', 'initial_fault']);
            $table->string('from_terminal_key', 64);
            $table->string('to_terminal_key', 64);
            $table->string('wire_color_hex', 16)->default('#dc2626');
            $table->timestamps();
            $table->index(['scenario_id', 'wire_role']);
        });

        Schema::create('hazard_rules', function (Blueprint $table) {
            $table->id();
            $table->string('source_elec_type', 32);
            $table->string('target_elec_type', 32);
            $table->enum('severity', ['L1', 'L2', 'L3', 'L4', 'L5']);
            $table->string('effect_anim', 32)->default('spark');
            $table->text('warning_message');
            $table->timestamps();
        });

        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('scenario_id')->constrained('scenarios')->cascadeOnDelete();
            $table->json('submitted_wires_json');
            $table->json('hazard_log_json')->nullable();
            $table->unsignedTinyInteger('score')->default(0);
            $table->unsignedInteger('duration_sec')->default(0);
            $table->boolean('hint_used')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'scenario_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('hazard_rules');
        Schema::dropIfExists('scenario_wires');
        Schema::dropIfExists('scenarios');
        Schema::dropIfExists('terminals');
        Schema::dropIfExists('components');
        Schema::dropIfExists('subsystems');
        Schema::dropIfExists('users');
    }
};
