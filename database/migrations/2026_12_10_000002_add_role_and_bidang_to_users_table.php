<?php

use App\Enums\UserRole;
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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable()->after('email');
            $table->string('role')->default(UserRole::AdminBidang->value)->after('nip');
            $table->foreignId('bidang_id')->nullable()->after('role')->constrained('bidangs')->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('bidang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_id');
            $table->dropColumn(['nip', 'role', 'is_active']);
        });
    }
};
