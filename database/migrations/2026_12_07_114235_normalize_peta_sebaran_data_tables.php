<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peta_sebaran_districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peta_sebaran_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->json('coordinates');
            $table->string('color', 7);
            $table->text('status');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['peta_sebaran_id', 'slug']);
        });

        Schema::create('peta_sebaran_productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peta_sebaran_district_id')->constrained()->cascadeOnDelete();
            $table->string('sector');
            $table->string('production_group');
            $table->string('item');
            $table->text('value');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['peta_sebaran_district_id', 'sector', 'production_group', 'item'], 'peta_sebaran_productions_identity_unique');
        });

        Schema::create('peta_sebaran_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peta_sebaran_district_id')->constrained()->cascadeOnDelete();
            $table->string('sector');
            $table->string('label');
            $table->string('value');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['peta_sebaran_district_id', 'sector', 'label'], 'peta_sebaran_highlights_identity_unique');
        });

        Schema::create('peta_sebaran_city_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peta_sebaran_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['peta_sebaran_id', 'label']);
        });

        $now = now();

        foreach (DB::table('peta_sebarans')->get() as $petaSebaran) {
            $districts = json_decode($petaSebaran->districts, true, flags: JSON_THROW_ON_ERROR);

            foreach ($districts as $districtSortOrder => $district) {
                $coordinates = $district['coordinates'];
                $districtId = DB::table('peta_sebaran_districts')->insertGetId([
                    'peta_sebaran_id' => $petaSebaran->id,
                    'slug' => $district['slug'],
                    'name' => $district['name'],
                    'coordinates' => json_encode([
                        'lat' => $coordinates[0],
                        'lng' => $coordinates[1],
                    ], JSON_THROW_ON_ERROR),
                    'color' => $district['color'],
                    'status' => $district['status'],
                    'sort_order' => $districtSortOrder,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($district['production'] as $sortOrder => $production) {
                    DB::table('peta_sebaran_productions')->insert([
                        'peta_sebaran_district_id' => $districtId,
                        'sector' => $production['sector'],
                        'production_group' => $production['group'],
                        'item' => $production['item'],
                        'value' => $production['value'],
                        'sort_order' => $sortOrder,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                foreach ($district['highlights'] as $sortOrder => $highlight) {
                    DB::table('peta_sebaran_highlights')->insert([
                        'peta_sebaran_district_id' => $districtId,
                        'sector' => $highlight['sector'],
                        'label' => $highlight['label'],
                        'value' => $highlight['value'],
                        'sort_order' => $sortOrder,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $citySummary = json_decode($petaSebaran->city_summary, true, flags: JSON_THROW_ON_ERROR);

            foreach ($citySummary as $sortOrder => $summary) {
                DB::table('peta_sebaran_city_summaries')->insert([
                    'peta_sebaran_id' => $petaSebaran->id,
                    'label' => $summary['label'],
                    'value' => $summary['value'],
                    'sort_order' => $sortOrder,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        Schema::table('peta_sebarans', function (Blueprint $table) {
            $table->dropColumn(['districts', 'city_summary']);
        });
    }

    public function down(): void
    {
        Schema::table('peta_sebarans', function (Blueprint $table) {
            $table->json('districts')->nullable();
            $table->json('city_summary')->nullable();
        });

        foreach (DB::table('peta_sebarans')->get() as $petaSebaran) {
            $districts = [];

            foreach (DB::table('peta_sebaran_districts')
                ->where('peta_sebaran_id', $petaSebaran->id)
                ->orderBy('sort_order')
                ->get() as $district) {
                $coordinates = json_decode($district->coordinates, true, flags: JSON_THROW_ON_ERROR);
                $production = DB::table('peta_sebaran_productions')
                    ->where('peta_sebaran_district_id', $district->id)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (object $item): array => [
                        'sector' => $item->sector,
                        'group' => $item->production_group,
                        'item' => $item->item,
                        'value' => $item->value,
                    ])
                    ->all();

                $highlights = DB::table('peta_sebaran_highlights')
                    ->where('peta_sebaran_district_id', $district->id)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (object $item): array => [
                        'sector' => $item->sector,
                        'label' => $item->label,
                        'value' => $item->value,
                    ])
                    ->all();

                $districts[] = [
                    'slug' => $district->slug,
                    'name' => $district->name,
                    'coordinates' => [
                        (float) $coordinates['lat'],
                        (float) $coordinates['lng'],
                    ],
                    'color' => $district->color,
                    'status' => $district->status,
                    'production' => $production,
                    'highlights' => $highlights,
                ];
            }

            $citySummary = DB::table('peta_sebaran_city_summaries')
                ->where('peta_sebaran_id', $petaSebaran->id)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (object $summary): array => [
                    'label' => $summary->label,
                    'value' => $summary->value,
                ])
                ->all();

            DB::table('peta_sebarans')->where('id', $petaSebaran->id)->update([
                'districts' => json_encode($districts, JSON_THROW_ON_ERROR),
                'city_summary' => json_encode($citySummary, JSON_THROW_ON_ERROR),
            ]);
        }

        Schema::dropIfExists('peta_sebaran_city_summaries');
        Schema::dropIfExists('peta_sebaran_highlights');
        Schema::dropIfExists('peta_sebaran_productions');
        Schema::dropIfExists('peta_sebaran_districts');
    }
};
