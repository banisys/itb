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
            $table->string('bounds')->nullable()->after('status');
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_states', function (Blueprint $table) {
            $table->dropColumn('bounds');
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
                "name" => "tehran",
                "bounds" => [
                    [
                        "35.922368",
                        "50.707994"
                    ],
                    [
                        "35.214157",
                        "52.910753"
                    ]
                ]
            ],
            [
                "name" => "markazi",
                "bounds" => [
                    [
                        "35.339801",
                        "49.082260"
                    ],
                    [
                        "33.587195",
                        "50.916977"
                    ]
                ]
            ],
            [
                "name" => "gilan",
                "bounds" => [
                    [
                        "38.434941",
                        "48.556273"
                    ],
                    [
                        "36.625075",
                        "50.404723"
                    ]
                ]
            ],
            [
                "name" => "isfahan",
                "bounds" => [
                    [
                        "34.366092",
                        "49.888320"
                    ],
                    [
                        "31.136708",
                        "55.403537"
                    ]
                ]
            ],
            [
                "name" => "mazandaran",
                "bounds" => [
                    [
                        "36.984600",
                        "50.486661"
                    ],
                    [
                        "36.106407",
                        "53.936369"
                    ]
                ]
            ],
            [
                "name" => "sistan-and-baluchestan",
                "bounds" => [
                    [
                        "31.384441",
                        "59.037229"
                    ],
                    [
                        "25.128216",
                        "62.805540"
                    ]
                ]
            ],
            [
                "name" => "razavi-khorasan",
                "bounds" => [
                    [
                        "37.646401",
                        "56.583516"
                    ],
                    [
                        "34.036813",
                        "61.221645"
                    ]
                ]
            ],
            [
                "name" => "kerman",
                "bounds" => [
                    [
                        "31.727046",
                        "54.535129"
                    ],
                    [
                        "26.724110",
                        "59.525832"
                    ]
                ]
            ],
            [
                "name" => "east-azerbaijan",
                "bounds" => [
                    [
                        "39.245301",
                        "45.122537"
                    ],
                    [
                        "37.029163",
                        "48.143777"
                    ]
                ]
            ],
            [
                "name" => "west-azerbaijan",
                "bounds" => [
                    [
                        "39.691606",
                        "43.920970"
                    ],
                    [
                        "36.136305",
                        "47.343610"
                    ]
                ]
            ],
            [
                "name" => "ardabil",
                "bounds" => [
                    [
                        "39.680844",
                        "47.276055"
                    ],
                    [
                        "37.207440",
                        "48.934991"
                    ]
                ]
            ],
            [
                "name" => "alborz",
                "bounds" => [
                    [
                        "36.304383",
                        "50.241077"
                    ],
                    [
                        "35.630839",
                        "51.240833"
                    ]
                ]
            ],
            [
                "name" => "ilam",
                "bounds" => [
                    [
                        "33.924515",
                        "45.612170"
                    ],
                    [
                        "32.083585",
                        "48.029937"
                    ]
                ]
            ],
            [
                "name" => "bushehr",
                "bounds" => [
                    [
                        "30.184045",
                        "50.100085"
                    ],
                    [
                        "27.307224",
                        "52.918447"
                    ]
                ]
            ],
            [
                "name" => "chaharmahal-and-bakhtiari",
                "bounds" => [
                    [
                        "32.625775",
                        "49.900731"
                    ],
                    [
                        "31.220638",
                        "51.383017"
                    ]
                ]
            ],
            [
                "name" => "south-khorasan",
                "bounds" => [
                    [
                        "34.288911",
                        "56.223835"
                    ],
                    [
                        "31.420054",
                        "60.636150"
                    ]
                ]
            ],
            [
                "name" => "north-khorasan",
                "bounds" => [
                    [
                        "38.157551",
                        "55.968762"
                    ],
                    [
                        "36.731500",
                        "58.281384"
                    ]
                ]
            ],
            [
                "name" => "khuzestan",
                "bounds" => [
                    [
                        "32.877853",
                        "47.605623"
                    ],
                    [
                        "30.138591",
                        "50.462069"
                    ]
                ]
            ],
            [
                "name" => "zanjan",
                "bounds" => [
                    [
                        "37.223108",
                        "47.477914"
                    ],
                    [
                        "36.499036",
                        "48.867684"
                    ]
                ]
            ],
            [
                "name" => "semnan",
                "bounds" => [
                    [
                        "36.543875",
                        "51.895715"
                    ],
                    [
                        "35.109827",
                        "56.987879"
                    ]
                ]
            ],
            [
                "name" => "fars",
                "bounds" => [
                    [
                        "31.416661",
                        "50.693195"
                    ],
                    [
                        "27.290953",
                        "55.076740"
                    ]
                ]
            ],
            [
                "name" => "qazvin",
                "bounds" => [
                    [
                        "36.631683",
                        "49.083048"
                    ],
                    [
                        "35.659934",
                        "50.666698"
                    ]
                ]
            ],
            [
                "name" => "qom",
                "bounds" => [
                    [
                        "34.908043",
                        "50.094277"
                    ],
                    [
                        "34.184123",
                        "51.404397"
                    ]
                ]
            ],
            [
                "name" => "kurdistan",
                "bounds" => [
                    [
                        "36.371470",
                        "45.589573"
                    ],
                    [
                        "34.812503",
                        "48.243816"
                    ]
                ]
            ],
            [
                "name" => "kermanshah",
                "bounds" => [
                    [
                        "35.193411",
                        "45.387784"
                    ],
                    [
                        "33.887770",
                        "48.121109"
                    ]
                ]
            ],
            [
                "name" => "kohgiluyeh-and-boyer-ahmad",
                "bounds" => [
                    [
                        "31.371797",
                        "49.905834"
                    ],
                    [
                        "30.234100",
                        "51.794514"
                    ]
                ]
            ],
            [
                "name" => "golestan",
                "bounds" => [
                    [
                        "37.573577",
                        "53.825785"
                    ],
                    [
                        "36.756276",
                        "55.835795"
                    ]
                ]
            ],
            [
                "name" => "lorestan",
                "bounds" => [
                    [
                        "34.230528",
                        "47.159484"
                    ],
                    [
                        "32.953934",
                        "49.838794"
                    ]
                ]
            ],
            [
                "name" => "hormozgan",
                "bounds" => [
                    [
                        "28.799122",
                        "52.825253"
                    ],
                    [
                        "25.393054",
                        "59.282374"
                    ]
                ]
            ],
            [
                "name" => "hamadan",
                "bounds" => [
                    [
                        "35.655693",
                        "47.811131"
                    ],
                    [
                        "34.080928",
                        "49.310690"
                    ]
                ]
            ],
            [
                "name" => "yazd",
                "bounds" => [
                    [
                        "33.123795",
                        "52.906181"
                    ],
                    [
                        "29.807330",
                        "56.454765"
                    ]
                ]
            ]
        ];

        foreach ($data as $item) {
            if ($state = State::where('alias', $item['name'])) {
                $state->update([
                    'bounds' => $item['bounds']
                ]);
            }
        }
    }
};
