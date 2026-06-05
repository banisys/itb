<?php

use App\Models\State;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_states', function (Blueprint $table) {
            $table->string('lat')->nullable()->after('bounds');
            $table->string('lon')->nullable()->after('lat');
            $table->smallInteger('zoom')->default(12)->after('lon');
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_states', function (Blueprint $table) {
            $table->dropColumn('lat');
            $table->dropColumn('lon');
            $table->dropColumn('zoom');
        });
    }

    /**
     *
     * March 04, 2024
     */
    private function populate(): void
    {
        $data = [
            [
                "alias" => "tehran",
                "lat" => "35.7075738",
                "lon" => "51.4176931",
                "zoom" => 10
            ],
            [
                "alias" => "markazi",
                "lat" => "35.02182741",
                "lon" => "50.33143917",
                "zoom" => 10
            ],
            [
                "alias" => "gilan",
                "lat" => "37.29998293",
                "lon" => "49.62998328",
                "zoom" => 10
            ],
            [
                "alias" => "isfahan",
                "lat" => "32.6408",
                "lon" => "51.7241",
                "zoom" => 10
            ],
            [
                "alias" => "mazandaran",
                "lat" => "36.4713255",
                "lon" => "52.36330481",
                "zoom" => 10
            ],
            [
                "alias" => "sistan-and-baluchestan",
                "lat" => "25.30040529",
                "lon" => "60.62993201",
                "zoom" => 10
            ],
            [
                "alias" => "razavi-khorasan",
                "lat" => "36.22002301",
                "lon" => "58.82001664",
                "zoom" => 10
            ],
            [
                "alias" => "kerman",
                "lat" => "29.46996991",
                "lon" => "55.73002437",
                "zoom" => 10
            ],
            [
                "alias" => "east-azerbaijan",
                "lat" => "38.48290814",
                "lon" => "47.06290482",
                "zoom" => 10
            ],
            [
                "alias" => "west-azerbaijan",
                "lat" => "37.52999473",
                "lon" => "44.99998165",
                "zoom" => 10
            ],
            [
                "alias" => "ardabil",
                "lat" => "38.25000246",
                "lon" => "48.30003861",
                "zoom" => 10
            ],
            [
                "alias" => "alborz",
                "lat" => "35.7999",
                "lon" => "50.9869",
                "zoom" => 10
            ],
            [
                "alias" => "ilam",
                "lat" => "33.63041363",
                "lon" => "46.43002356",
                "zoom" => 10
            ],
            [
                "alias" => "bushehr",
                "lat" => "28.91997764",
                "lon" => "50.83001339",
                "zoom" => 10
            ],
            [
                "alias" => "chaharmahal-and-bakhtiari",
                "lat" => "32.32099805",
                "lon" => "50.85399659",
                "zoom" => 10
            ],
            [
                "alias" => "south-khorasan",
                "lat" => "33.50649355",
                "lon" => "60.89379187",
                "zoom" => 10
            ],
            [
                "alias" => "north-khorasan",
                "lat" => "37.46999839",
                "lon" => "57.32000484",
                "zoom" => 10
            ],
            [
                "alias" => "khuzestan",
                "lat" => "31.97999758",
                "lon" => "49.2999259",
                "zoom" => 10
            ],
            [
                "alias" => "zanjan",
                "lat" => "36.67002138",
                "lon" => "48.50002641",
                "zoom" => 10
            ],
            [
                "alias" => "semnan",
                "lat" => "36.42287884",
                "lon" => "54.96288773",
                "zoom" => 10
            ],
            [
                "alias" => "fars",
                "lat" => "29.80144838",
                "lon" => "52.82146806",
                "zoom" => 10
            ],
            [
                "alias" => "qazvin",
                "lat" => "36.27001996",
                "lon" => "49.99998653",
                "zoom" => 10
            ],
            [
                "alias" => "qom",
                "lat" => "34.65001548",
                "lon" => "50.95000606",
                "zoom" => 10
            ],
            [
                "alias" => "kurdistan",
                "lat" => "35.30000165",
                "lon" => "47.02001339",
                "zoom" => 10
            ],
            [
                "alias" => "kermanshah",
                "lat" => "34.5123753",
                "lon" => "45.5772074",
                "zoom" => 10
            ],
            [
                "alias" => "kohgiluyeh-and-boyer-ahmad",
                "lat" => "30.65900412",
                "lon" => "51.59400361",
                "zoom" => 10
            ],
            [
                "alias" => "golestan",
                "lat" => "37.25182049",
                "lon" => "55.17145382",
                "zoom" => 10
            ],
            [
                "alias" => "lorestan",
                "lat" => "33.91995668",
                "lon" => "48.8000081",
                "zoom" => 10
            ],
            [
                "alias" => "hormozgan",
                "lat" => "27.20405978",
                "lon" => "56.27213554",
                "zoom" => 10
            ],
            [
                "alias" => "hamadan",
                "lat" => "34.31998395",
                "lon" => "48.84997921",
                "zoom" => 10
            ],
            [
                "alias" => "yazd",
                "lat" => "31.92005292",
                "lon" => "54.37000403",
                "zoom" => 10
            ]
        ];

        foreach ($data as $item) {
            if ($state = State::where('alias', $item['alias'])) {
                $state->update([
                    'lat' => $item['lat'],
                    'lon' => $item['lon'],
                    'zoom' => $item['zoom'],
                ]);
            }
        }
    }
};
