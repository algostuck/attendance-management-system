<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendence_raw_logs', function (Blueprint $table) {
            $table->id();

            $table->string('PersonID')->nullable();
            $table->string('PersonName')->nullable();

            $table->string('CardNo')->nullable();

            $table->dateTime('AuthDateTime')->nullable()->comment('Person authenticated date and time.');
            $table->date('AuthDate')->nullable()->comment('Person authenticated date.');
            $table->time('AuthTime')->nullable()->comment('Person authenticated time.');

            $table->string('DeviceName')->nullable()->comment('On which device the person authenticated.');
            $table->string('DeviceSN')->nullable()->comment('Device Serial Number.');
            $table->string('Direction')->nullable()->comment('Person entered or exited the door.');

            $table->string('Temperature')->nullable()->comment('This field may not be used. Depends on HCPLicense.');
            $table->string('TemperatureStatus')->nullable()->comment('This field may not be used. Depends on HCPLicense.');
            $table->string('FaceMaskStatus')->nullable()->comment('This field may not be used. Depends on HCPLicense.');

            $table->enum('type', ['D', 'M'])->default('D');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendence_raw_logs');
    }
};
