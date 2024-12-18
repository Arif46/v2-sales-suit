<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostmarkWebhookResponsesTable extends Migration{

    public function up(){

        Schema::create(
            'postmark_webhook_responses',
        function(Blueprint $table){

            $table->increments('id');

            //$table->integer('ID')->unsigned()->nullable();
            //$table->string('Name')->nullable();
           // $table->string('Type')->nullable();
            $table->string('RecordType')->nullable();
            $table->integer('ServerID')->unsigned()->nullable();
            $table->string('MessageID')->nullable();
            $table->string('MessageStream')->nullable();
            $table->string('Metadata')->nullable();
            $table->string('Tag')->nullable();
            //$table->string('Recipient')->nullable();
            //$table->text('Description')->nullable();
            $table->text('RespondedJsonData')->nullable();
            $table->timestamps();

        });

    }

    public function down(){
        Schema::dropIfExists('postmark_webhook_responses');
    }

}
