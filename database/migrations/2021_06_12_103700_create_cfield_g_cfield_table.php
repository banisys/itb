<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\GCfield;

/**
 * Class CreateCfieldGCfieldTable
 */
class CreateCfieldGCfieldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cfield_g_cfield', function (Blueprint $table) {
            $table->unsignedInteger('cfield_id');
            $table->unsignedInteger('g_cfield_id');
            $table->unsignedInteger('ordering')->default(0);

            // index
            $table->index('ordering');

            // foreign
            $table->foreign('cfield_id')->references('id')->on('api_cfields');
            $table->foreign('g_cfield_id')->references('id')->on('api_g_cfields');
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_cfield_g_cfield');
    }

    /**
     * @return void
     */
    public function populate(): void
    {
        $items = DB::table('api_category_cfield')->get();

        foreach ($items as $item) {
            // make base g_cfield
            $g_cfield = GCfield::where('category_id', $item->category_id)
                ->first();

            if (!$g_cfield) {
                $g_cfield = GCfield::create(
                    [
                        'category_id' => $item->category_id,
                        'label' => '-',
                        'name' => '',
                        'ordering' => 0,
                    ]
                );
            }

            // add cfields to g_cfield
            DB::table('api_cfield_g_cfield')->insert([
                'cfield_id' => $item->cfield_id,
                'g_cfield_id' => $g_cfield->id,
                'ordering' => $item->ordering,
            ]);
        }
    }

}
