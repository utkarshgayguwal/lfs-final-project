<?php

use App\Models\Idea;
use App\Models\Step;

test('it belongs to idea', function () {
    $step = Step::factory()->create();

    expect($step->idea)->toBeInstanceOf(Idea::class);
});
