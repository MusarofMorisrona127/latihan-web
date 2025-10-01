<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
public function up(): void
{
Schema::create('sales', function (Blueprint $table) {
$table->id();
$table->string('invoice_number')->unique();
$table->unsignedBigInteger('total')->default(0);
$table->decimal('pay', 10, 2)->nullable();    // jumlah bayar
$table->decimal('change', 10, 2)->nullable(); // kembalian
$table->timestamps();

});
}


public function down(): void
{
Schema::dropIfExists('sales');
}
};