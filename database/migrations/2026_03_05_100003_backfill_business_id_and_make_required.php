<?php

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        User::query()->whereNull('business_id')->each(function (User $user) {
            $business = Business::create([
                'name' => $user->name . "'s Business",
                'owner_id' => $user->id,
                'email' => $user->email,
            ]);
            $user->update(['business_id' => $business->id]);
            DB::table('customers')->where('user_id', $user->id)->update(['business_id' => $business->id]);
            DB::table('services')->where('user_id', $user->id)->update(['business_id' => $business->id]);
            DB::table('bookings')->where('user_id', $user->id)->update(['business_id' => $business->id]);
            DB::table('payments')->where('user_id', $user->id)->update(['business_id' => $business->id]);
        });
    }

    public function down(): void
    {
        // Reversing would require clearing business_id and deleting businesses; leave as no-op for safety.
    }
};
