<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_workspaces', function (Blueprint $table) {
            $table->id();
            $table->string('workspace_key')->unique();
            $table->boolean('is_baseline')->default(false)->index();
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_workspaces');
    }
};

