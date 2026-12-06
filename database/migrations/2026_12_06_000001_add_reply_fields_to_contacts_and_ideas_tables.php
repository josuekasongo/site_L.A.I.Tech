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
        foreach (['contacts', 'ideas'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('reply_subject')->nullable();
                $table->text('reply_message')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->string('replied_by')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['contacts', 'ideas'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn([
                    'reply_subject',
                    'reply_message',
                    'replied_at',
                    'replied_by',
                ]);
            });
        }
    }
};
