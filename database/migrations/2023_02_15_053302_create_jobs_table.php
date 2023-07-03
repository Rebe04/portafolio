<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('project_name');
            $table->string('slug');
            $table->longText('description');
            $table->longText('research')->nullable();
            $table->longText('wireframing')->nullable();
            $table->longText('design')->nullable();
            $table->longText('development')->nullable();
            $table->longText('final_delivery');
            $table->string('created');
            $table->string('budget');
            $table->string('duration');
            $table->string('technologies');
            $table->string('demo_link')->nullable();
            $table->unsignedBigInteger('service_category_id');

            $table->foreign('service_category_id')->references('id')->on('service_categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
