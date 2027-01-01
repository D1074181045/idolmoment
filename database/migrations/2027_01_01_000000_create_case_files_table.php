<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCaseFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('case_files', function (Blueprint $table) {
            $table->id();

            $table->string('victim', 15)->comment('被害人');
            $table->string('culprit', 15)->comment('真兇');
            $table->string('accused', 15)->nullable()->comment('被指認的人');
            $table->string('status', 10)->comment('open / solved / wrong')->default('open');

            $table->json('suspects')->comment('嫌疑人的使用者名稱');
            $table->json('attacks')->comment('各種攻擊的次數');
            $table->json('losses')->comment('累計損失的能力');
            $table->json('clues')->comment('線索');

            $table->timestamp('expires_at')->nullable()->comment('指認期限');
            $table->timestamp('resolved_at')->nullable()->comment('指認時間');

            $table->foreign('victim')->on('game_info')->references('name')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('culprit')->on('game_info')->references('name')->onDelete('cascade')->onUpdate('cascade');
            $table->index(['victim', 'status', 'expires_at']);

            $table->timestamps();
        });

        Schema::table('game_info', function (Blueprint $table) {
            $table->timestamp('black_fan_until')->nullable()->comment('黑粉稱號到期時間');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('case_files');

        Schema::table('game_info', function (Blueprint $table) {
            $table->dropColumn('black_fan_until');
        });
    }
}
