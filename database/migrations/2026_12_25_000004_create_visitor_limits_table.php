<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('visitor_limits',function(Blueprint $t){$t->id();$t->char('browser_token_hash',64)->unique();$t->timestamp('last_submitted_at');$t->timestamps();}); } public function down(): void {Schema::dropIfExists('visitor_limits');} };
