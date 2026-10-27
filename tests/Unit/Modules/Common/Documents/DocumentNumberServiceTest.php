<?php

use App\Modules\Common\Documents\DocumentNumberService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::dropIfExists('equipment_movements');
    Schema::dropIfExists('document_sequences');

    Schema::create('document_sequences', function ($table) {
        $table->id();
        $table->string('type');
        $table->string('scope')->default('');
        $table->string('period', 20);
        $table->string('prefix', 50);
        $table->unsignedBigInteger('number')->default(0);
        $table->timestamps();
        $table->unique(['type', 'scope', 'period']);
    });

    Schema::create('equipment_movements', function ($table) {
        $table->id();
        $table->string('movement_number', 100)->unique();
        $table->unsignedBigInteger('site_id')->nullable();
        $table->unsignedBigInteger('source_site_id')->nullable();
        $table->unsignedBigInteger('destination_site_id')->nullable();
        $table->timestamps();
    });
});

it('resyncs equipment movement numbers when the stored sequence lags behind real data', function () {
    DB::table('document_sequences')->insert([
        'type' => 'equipment_movement',
        'scope' => '',
        'period' => 'global',
        'prefix' => 'EQM',
        'number' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('equipment_movements')->insert([
        'movement_number' => 'EQM-00001',
        'site_id' => 5,
        'source_site_id' => null,
        'destination_site_id' => 5,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $nextNumber = app(DocumentNumberService::class)->next(
        'equipment_movement',
        scope: '5',
        date: CarbonImmutable::parse('2026-06-22 19:37:31'),
        prefix: 'EQM',
    );

    expect($nextNumber)->toBe('EQM-00002');

    expect(DB::table('document_sequences')
        ->where('type', 'equipment_movement')
        ->where('scope', '')
        ->where('period', 'global')
        ->value('number'))
        ->toBe(2);
});

it('keeps equipment movement numbers unique across different scopes', function () {
    DB::table('equipment_movements')->insert([
        'movement_number' => 'EQM-00001',
        'site_id' => 5,
        'source_site_id' => null,
        'destination_site_id' => 5,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $nextNumber = app(DocumentNumberService::class)->next(
        'equipment_movement',
        scope: '9',
        date: CarbonImmutable::parse('2026-06-22 19:37:31'),
        prefix: 'EQM',
    );

    expect($nextNumber)->toBe('EQM-00002');

    expect(DB::table('document_sequences')
        ->where('type', 'equipment_movement')
        ->where('scope', '')
        ->where('period', 'global')
        ->value('number'))
        ->toBe(2);
});
