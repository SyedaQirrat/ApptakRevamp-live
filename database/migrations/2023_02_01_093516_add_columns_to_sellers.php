<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSellers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('type', 20)->nullable()->default('FMCG');
            $table->integer('create_user')->nullable();
            $table->integer('update_user')->nullable();
            $table->nestedSet();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('create_user');
            $table->dropColumn('update_user');
            $table->dropNestedSet();
        });
    }
}
