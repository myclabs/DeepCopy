<?php declare(strict_types=1);

namespace DeepCopyTest\Matcher;

use DeepCopy\Matcher\PropertyNameMatcher;
use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * @covers \DeepCopy\Matcher\PropertyNameMatcher
 */
class PropertyNameMatcherTest extends TestCase
{
    public function test_it_distinguishes_numeric_property_names(): void
    {
        $object = (object) ['1' => 'first', '01' => 'second'];
        $matcher = new PropertyNameMatcher('1');

        $this->assertTrue($matcher->matches($object, '1'));
        $this->assertFalse($matcher->matches($object, '01'));
    }

    /**
     * @dataProvider providePairs
     */
    public function test_it_matches_the_given_property($object, $prop, $expected)
    {
        $matcher = new PropertyNameMatcher('foo');

        $actual = $matcher->matches($object, $prop);

        $this->assertEquals($expected, $actual);
    }

    public function providePairs()
    {
        return [
            [new stdClass(), 'foo', true],
            [new stdClass(), 'unknown', false],
        ];
    }
}
