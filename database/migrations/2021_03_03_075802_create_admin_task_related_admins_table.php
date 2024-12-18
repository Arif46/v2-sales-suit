<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminTaskRelatedAdminsTable extends Migration{

    public function up(){

        Schema::create('admin_task_related_admins', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('admin_task_id')->unsigned();
            $table->integer('admin_id')->unsigned();

            $table->enum('type', [
                'Creator',
                'Responsible Person',
                'Assisting',
                'Following'
            ])->default('Responsible Person');

            $table->boolean('seen_status')->default(0);
            $table->boolean('is_started')->default(0);

            $table->timestamps();
            $table->softDeletes();

        });

    }

    public function down(){
        Schema::dropIfExists('admin_task_related_admins');
    }
    
}
