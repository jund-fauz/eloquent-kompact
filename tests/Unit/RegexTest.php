<?php

namespace JundFauz\EloquentKompact\Tests\Unit;

use JundFauz\EloquentKompact\Regex\Quantifier;
use JundFauz\EloquentKompact\Regex\Regex;
use JundFauz\EloquentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class RegexTest extends TestCase
{
    public static function patternProvider(): iterable
    {
        yield 'create empty' => [Regex::create(), '//'];
        yield 'create' => [Regex::create('abc'), '/abc/'];
        yield 'create from regex' => [Regex::create(Regex::create('abc')), '/abc/'];

        yield 'exact' => [Regex::create('id')->exact(), '/^id$/'];
        yield 'exact with parts' => [Regex::create()->exact('a', 'b'), '/^ab$/'];

        yield 'startsWith' => [Regex::create()->startsWith('app'), '/^app/'];
        yield 'startsWith many' => [Regex::create()->startsWith('app', '_'), '/^app_/'];
        yield 'startsWith empty' => [Regex::create()->startsWith(), '/^/'];
        yield 'startsWith after pattern' => [Regex::create('a')->startsWith('b'), '/^ab/'];
        yield 'startsWith nested' => [Regex::create()->startsWith(Regex::create()->range('a', 'z')), '/^a-z/'];

        yield 'endsWith' => [Regex::create()->endsWith('_at'), '/_at$/'];
        yield 'endsWith empty' => [Regex::create()->endsWith(), '/$/'];

        yield 'group' => [Regex::create('a|b')->group(), '/(a|b)/'];
        yield 'group with parts' => [Regex::create()->group('a', '|b'), '/(a|b)/'];
        yield 'group then endsWith' => [Regex::create('_id|_at')->group()->endsWith(), '/(_id|_at)$/'];

        yield 'before' => [Regex::create('id|at')->group()->before('_'), '/_(id|at)/'];
        yield 'before several parts' => [Regex::create('b')->before('^', 'a'), '/^ab/'];
        yield 'before nested' => [Regex::create('b')->before(Regex::create('a')->group()), '/(a)b/'];
        yield 'before then endsWith' => [Regex::create('id')->group()->before('_')->endsWith(), '/_(id)$/'];
        yield 'before empty' => [Regex::create()->before('a'), '/a/'];

        yield 'exceptWord' => [Regex::create()->exceptWord('id'), '/(?!id)/'];
        yield 'contain' => [Regex::create()->contain(Quantifier::oneOrMore, Regex::create()->range('a', 'z')), '/[a-z]+/'];
        yield 'contain string quantifier' => [Regex::create()->contain('{2}', '0-9'), '/[0-9]{2}/'];
        yield 'range' => [Regex::create()->range('0', '9'), '/0-9/'];

        yield 'literal' => [Regex::create('a')->literal('b'), '/ab/'];
        yield 'literal on empty' => [Regex::create()->literal('abc'), '/abc/'];
        yield 'literal is not escaped' => [Regex::create('a')->literal('b.c'), '/ab.c/'];
        yield 'literal then endsWith' => [Regex::create('a')->literal('b')->endsWith(), '/ab$/'];
    }

    #[Test]
    public function it_matches_a_sentence(): void
    {
        $regex = Regex::create('app')->literal('_user')->exact();

        $this->assertTrue($regex->match('app_user'));
        $this->assertFalse($regex->match('my_app_user'));
    }

    #[Test]
    #[DataProvider('patternProvider')]
    public function it_builds_patterns(Regex $regex, string $expected): void
    {
        $this->assertSame($expected, $regex->build());
    }

    #[Test]
    public function it_matches_only_at_the_start(): void
    {
        $regex = Regex::create()->startsWith('app');

        $this->assertSame(1, preg_match($regex, 'app_user'));
        $this->assertSame(0, preg_match($regex, 'my_app'));
    }

    #[Test]
    public function it_returns_a_new_instance_and_keeps_the_original(): void
    {
        $regex = Regex::create('a');
        $started = $regex->startsWith();

        $this->assertNotSame($regex, $started);
        $this->assertSame('/a/', $regex->build());
        $this->assertSame('/^a/', $started->build());
    }

    #[Test]
    public function it_is_restored_from_var_export(): void
    {
        $regex = Regex::create('a')->endsWith();
        $restored = eval('return '.var_export($regex, true).';');

        $this->assertInstanceOf(Regex::class, $restored);
        $this->assertSame('/a$/', $restored->build());
        $this->assertSame('//', Regex::__set_state([])->build());
    }

    #[Test]
    public function it_returns_the_pattern_as_a_str(): void
    {
        $str = Regex::create('a')->endsWith()->asStr();

        $this->assertInstanceOf(\JundFauz\EloquentKompact\Builder\Str::class, $str);
        $this->assertSame('/a$/', $str->toString());
    }

    #[Test]
    public function it_is_created_from_a_str(): void
    {
        $regex = \JundFauz\EloquentKompact\Builder\Str::of('_id')->asRegex()->endsWith();

        $this->assertInstanceOf(Regex::class, $regex);
        $this->assertSame('/_id$/', $regex->build());
    }
}
