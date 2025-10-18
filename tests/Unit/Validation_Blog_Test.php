<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\CBRequest;

class Validation_Blog_Test extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_validation_blog_passed(): void
    {
        $data = [
            'title' => 'sadfxcvxv',
            'content' => 'gfdsyaufyugfncxbvnmxc',
            'category_id' => 5,
        ];

        $val = new CBRequest();
        $rule = Validator::make($data, $val->rules());

        $this->assertTrue($rule->passes());
    }

    public function test_validation_blog_failed(): void
    {
        $data = [
            'title' => '',
            'content' => 'gfwefwefsdfwfwe',
            'category_id' => 5,
        ];

        $val = new CBRequest();
        $rule = Validator::make($data, $val->rules());

        $this->assertFalse($rule->passes());
    }
}
