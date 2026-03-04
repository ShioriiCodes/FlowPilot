<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $ownerRoleId = DB::table('roles')->where('name', 'owner')->value('id');
        $staffRoleId = DB::table('roles')->where('name', 'staff')->value('id');
        if (!$ownerRoleId || !$staffRoleId) {
            return;
        }
        $ownerUserIds = DB::table('businesses')->pluck('owner_id')->unique()->values()->all();
        foreach ($ownerUserIds as $userId) {
            DB::table('users')->where('id', $userId)->update(['role_id' => $ownerRoleId]);
        }
        DB::table('users')->whereNull('role_id')->update(['role_id' => $staffRoleId]);
    }

    public function down(): void
    {
        DB::table('users')->update(['role_id' => null]);
    }
};
