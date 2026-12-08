<?php

namespace HexletBasics\Basics\Comments;

use HexletBasics\Exercise\TestCase;

class SolutionTest extends TestCase
{
    public function test()
    {
        $this->assertOutput('');
        $content = file_get_contents('Solution.php');
        // A single-line TODO comment with a note after it
        $this->assertMatchesRegularExpression('~//[ \t]*TODO\b(?::|[ \t])[ \t]*\S~', $content);
    }
}
