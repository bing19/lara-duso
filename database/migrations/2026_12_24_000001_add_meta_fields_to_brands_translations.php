<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetaFieldsToBrandsTranslations extends Migration
{
    public function up()
    {
        Schema::table('brands_translations', function (Blueprint $table) {
            $table->string('meta_title', 255)->nullable()->after('full_descr');
            $table->string('meta_description', 255)->nullable()->after('meta_title');
        });
    }

    public function down()
    {
        Schema::table('brands_translations', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
    }
}
