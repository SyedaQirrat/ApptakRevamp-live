<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMobileSliderAndBannerPositionToBusinessSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_settings', function (Blueprint $table) {
            $table->string('mobile_slider_name')
                  ->nullable()
                  ->after('some_existing_column');
            $table->enum('banner_position', ['top','bottom','left','right','center'])
                  ->default('center')
                  ->after('mobile_slider_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_settings', function (Blueprint $table) {
            $table->dropColumn(['mobile_slider_name','banner_position']);
        });
    }
}
