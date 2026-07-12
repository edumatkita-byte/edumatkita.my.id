<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssignmentSubmissionIdToAttachments extends Migration
{
    public function up()
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->foreignId('assignment_submission_id')
                  ->nullable()
                  ->after('id') // opsional, biar rapi
                  ->constrained()
                  ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->dropForeign(['assignment_submission_id']);
            $table->dropColumn('assignment_submission_id');
        });
    }
}