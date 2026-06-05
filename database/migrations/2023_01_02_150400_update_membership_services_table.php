<?php

use App\Models\BannerService;
use App\Models\ItTakhfifService;
use App\Models\MembershipService;
use App\Models\SalesExpertStore;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateMembershipServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->index('created_at','idx_created_at');
        });
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->index('created_at','idx_created_at');
        });
        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->index('created_at','idx_created_at');
        });

        $membershipServices = MembershipService::whereNull('sales_expert_id')->get();
        foreach ($membershipServices as $membershipService) {
            $salesExpert = SalesExpertStore::where('store_id', $membershipService->user_id)
                ->whereNotNull('sales_expert_id')
                ->where(DB::raw('CAST(created_at AS DATE)'),'<=', $membershipService->created_at->toDateString())
                ->orderBy('id','desc')
                ->first();

            if ($salesExpert) {
                try {
                    $membershipService->sales_expert_id = $salesExpert->sales_expert_id;
                    $membershipService->save();
                } catch (Exception $e) {}
            }
        }

        $bannerServices = BannerService::whereNull('sales_expert_id')->get();
        foreach ($bannerServices as $bannerService) {
            $salesExpert = SalesExpertStore::where('store_id', $bannerService->user_id)
                ->whereNotNull('sales_expert_id')
                ->where(DB::raw('CAST(created_at AS DATE)'),'<=', substr($bannerService->start_at_en,0,10))
                ->orderBy('id','desc')
                ->first();
            if ($salesExpert) {
                try {
                    $bannerService->sales_expert_id = $salesExpert->sales_expert_id;
                    $bannerService->save();
                } catch (Exception $e) {}
            }
        }
        $itTakhfifServices = ItTakhfifService::whereNull('sales_expert_id')->get();
        foreach ($itTakhfifServices as $itTakhfifService) {
            $salesExpert = SalesExpertStore::where('store_id', $itTakhfifService->user_id)
                ->whereNotNull('sales_expert_id')
                ->where(DB::raw('CAST(created_at AS DATE)'),'<=', $itTakhfifService->created_at->toDateString())
                ->orderBy('id','desc')
                ->first();
            if ($salesExpert) {
                try {
                    $itTakhfifService->sales_expert_id = $salesExpert->sales_expert_id;
                    $itTakhfifService->save();
                } catch (Exception $e) {}
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->dropIndex('idx_created_at');
        });
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->dropIndex('idx_created_at');
        });
        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->dropIndex('idx_created_at');
        });
    }
}
