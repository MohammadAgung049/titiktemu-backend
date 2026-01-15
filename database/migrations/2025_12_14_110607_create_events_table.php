<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            // User ID (Pemilik Event)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            $table->string('nama_event');
            $table->string('penyelenggara');
            $table->string('lokasi');
            $table->date('tanggal_mulai');
            $table->string('slot_tenant');
            $table->string('harga_tenant');
            
            // Field Tambahan dari AddEvent.jsx
            $table->string('email');      // Baru
            $table->string('no_telepon'); // Baru
            
            $table->text('deskripsi')->nullable();
            
            // Upload Files
            $table->string('poster')->nullable();
            $table->string('bukti_perizinan')->nullable(); // Baru
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};