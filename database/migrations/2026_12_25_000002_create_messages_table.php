<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('messages',function(Blueprint $t){$t->id();$t->string('name',100);$t->text('message');$t->boolean('displayed')->default(false);$t->timestamp('displayed_at')->nullable();$t->timestamps();$t->index(['displayed','created_at']);}); } public function down(): void {Schema::dropIfExists('messages');} };
