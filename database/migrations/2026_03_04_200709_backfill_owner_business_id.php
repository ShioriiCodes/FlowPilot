<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure owner users have business_id set from their owned business,
     * so dashboard/data scoping works without relying on getBusinessId() fallback.
     */
    public function up(): void
    {
        $ownerRoleId = DB::table('roles')->where('name', 'owner')->value('id');
        if (!$ownerRoleId) {
            return;
        }
        $businesses = DB::table('businesses')->select('id', 'owner_id')->get();
        foreach ($businesses as $b) {
            DB::table('users')
                ->where('id', $b->owner_id)
                ->whereNull('business_id')
                ->update(['business_id' => $b->id]);
        }
    }

    public function down(): void
    {
        // Cannot safely reverse without knowing which business_id were set by this migration.
    }
};
