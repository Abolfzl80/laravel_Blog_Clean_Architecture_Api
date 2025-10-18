<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\CCRequest;
use Illuminate\Support\Facades\Validator;

class Validation_Category_Test extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_validation_category_passed(): void
    {

        $data = [
            'category' => 'jasm',
        ];

        $valid = new CCRequest();
        $rule = Validator::make($data, $valid->rules());

        $this->assertTrue($rule->passes());
    }

    public function test_validation_category_filed(): void
    {

        $data = [
            'category' => '',
        ];

        $valid = new CCRequest();
        $rule = Validator::make($data, $valid->rules());

        $this->assertFalse($rule->passes());
    }
}
