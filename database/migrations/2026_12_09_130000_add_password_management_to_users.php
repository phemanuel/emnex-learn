<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('users',function(Blueprint $t){$t->boolean('must_change_password')->default(false);$t->unsignedBigInteger('credential_version')->default(0);}); }
 public function down(): void { Schema::table('users',fn(Blueprint $t)=>$t->dropColumn(['must_change_password','credential_version'])); }
};
