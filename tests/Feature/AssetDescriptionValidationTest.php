<?php

namespace Tests\Feature;

use App\Http\Requests\StoreBarangRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AssetDescriptionValidationTest extends TestCase
{
    public function test_asset_description_requires_at_least_five_words(): void
    {
        $rules = (new StoreBarangRequest())->rules()['spesifikasi'];

        $this->assertTrue(Validator::make(
            ['spesifikasi' => 'Satu dua tiga empat lima'],
            ['spesifikasi' => $rules]
        )->passes());

        $this->assertFalse(Validator::make(
            ['spesifikasi' => 'Satu dua tiga empat'],
            ['spesifikasi' => $rules]
        )->passes());
    }
}
