<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationReadsTable extends Migration
{
    public function up()
    {
        Schema::create('notification_reads', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->unsignedInteger('id_user');
            $table->string('notification_id', 100);
            $table->timestamp('read_at')->useCurrent();
            $table->primary(['id_user', 'notification_id']);
            $table->foreign('id_user')
                ->references('id_user')->on('users')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_reads');
    }
}
