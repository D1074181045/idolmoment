<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFramingAndAssistToCaseFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('case_files', function (Blueprint $table) {
            $table->string('framed', 15)->nullable()->comment('被真兇嫁禍的人');
            $table->string('assistant', 15)->nullable()->comment('作證的貼貼');
            $table->string('cleared', 15)->nullable()->comment('因作證而排除的嫌疑人');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('case_files', function (Blueprint $table) {
            $table->dropColumn(['framed', 'assistant', 'cleared']);
        });
    }
}
