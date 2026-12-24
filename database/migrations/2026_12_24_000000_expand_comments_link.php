<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ExpandCommentsLink extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE comments MODIFY link VARCHAR(125) NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE comments MODIFY link VARCHAR(55) NULL');
    }
}
