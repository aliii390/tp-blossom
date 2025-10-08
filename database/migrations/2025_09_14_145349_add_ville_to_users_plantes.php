<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users_plantes', function (Blueprint $table) {
            $table->string('ville')->after('plante_id');
        });
    }

    public function down()
    {
        Schema::table('users_plantes', function (Blueprint $table) {
            $table->dropColumn('ville');
        });
    }
};
