<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Records that a target submitted the simulated login form (i.e. was
     * willing to enter credentials). This is a deeper level of compromise
     * than merely clicking the link (hooked_at). The submitted credentials
     * themselves are never captured or stored — only this timestamp.
     */
    public function up(): void
    {
        Schema::table('emails', function (Blueprint $table) {
            $table->timestamp('submitted_at')->nullable()->index()->after('hooked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emails', function (Blueprint $table) {
            $table->dropColumn('submitted_at');
        });
    }
};
