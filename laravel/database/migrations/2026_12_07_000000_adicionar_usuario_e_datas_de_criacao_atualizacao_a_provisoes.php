<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('provisoes')) {
            Schema::create('provisoes', function (Blueprint $table) {
                $table->id();
                $table->string('nome', 255);
                $table->string('descricao', 255);
                $table->string('modo');
                $table->decimal('valor', 10, 2);
                $table->string('vencimento');
                $table->string('frequencia');
                $table->date('datainicio');
                $table->date('datafim');
            });
        }

        Schema::table('provisoes', function (Blueprint $table) {
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('provisoes', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
            $table->dropColumn(['usuario_id', 'created_at', 'updated_at']);
        });
    }
};
