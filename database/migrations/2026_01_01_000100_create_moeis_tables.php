<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['moeis_guardians','moeis_children','moeis_admissions','moeis_students','moeis_demo_users','moeis_records'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->string('id', 80)->primary();
                $table->string('name', 180);
                $table->string('detail', 255);
                $table->string('status', 50);
                if ($name === 'moeis_students') {
                    $table->string('admission_id', 80)->nullable()->unique();
                    $table->foreign('admission_id')->references('id')->on('moeis_admissions')->nullOnDelete();
                }
                if ($name === 'moeis_records') $table->string('collection', 40)->index();
                $table->timestamps();
            });
        }
        Schema::create('moeis_integrations', function (Blueprint $table) {
            $table->string('system', 120)->primary();
            $table->timestamp('tested_at');
        });
        Schema::create('moeis_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 255);
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['moeis_activity_logs','moeis_integrations','moeis_records','moeis_demo_users','moeis_students','moeis_admissions','moeis_children','moeis_guardians'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
