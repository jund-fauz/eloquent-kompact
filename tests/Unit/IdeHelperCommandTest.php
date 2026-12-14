<?php

namespace JundFauz\EloquentKompact\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use JundFauz\EloquentKompact\Console\IdeHelperCommand;
use JundFauz\EloquentKompact\Model\Builder;
use JundFauz\EloquentKompact\Model\KompactModel;
use JundFauz\EloquentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class IdeHelperCommandTest extends TestCase
{
    private function invoke(string $method, mixed ...$arguments): mixed
    {
        return (fn () => $this->{$method}(...$arguments))->call(new IdeHelperCommand);
    }

    #[Test]
    public function it_prefixes_the_mixin_class_inside_the_mixin_namespace(): void
    {
        $this->assertSame('EloquentKompact\IdeHelper\App\Models\_EK_User', $this->invoke('mixinFqn', 'App\Models\User'));
        $this->assertSame('EloquentKompact\IdeHelper\App\Models\Shop\_EK_Product', $this->invoke('mixinFqn', 'App\Models\Shop\Product'));
    }

    #[Test]
    public function it_renders_a_mixin_block(): void
    {
        $block = $this->invoke('renderMixin', 'App\Models\Post', [
            'authorUser' => ['type' => 'belongsTo', 'class' => 'App\Models\User'],
            'comments' => ['type' => 'hasMany', 'class' => IdeHelperPlainModel::class],
        ]);

        $this->assertSame(implode("\n", [
            'namespace EloquentKompact\IdeHelper\App\Models {',
            '    /**',
            '     * @property-read \App\Models\User|null $authorUser',
            '     * @method \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\User, \App\Models\Post> authorUser()',
            '     * @property-read \Illuminate\Database\Eloquent\Collection<int, \\'.IdeHelperPlainModel::class.'> $comments',
            '     * @method \Illuminate\Database\Eloquent\Relations\HasMany<\\'.IdeHelperPlainModel::class.', \App\Models\Post> comments()',
            '     */',
            '    class _EK_Post {}',
            '}',
        ]), $block);
    }

    #[Test]
    public function it_renders_singular_relations_as_nullable_models(): void
    {
        $block = $this->invoke('renderMixin', 'App\Models\User', [
            'profile' => ['type' => 'hasOne', 'class' => 'App\Models\Profile'],
        ]);

        $this->assertStringContainsString('@property-read \App\Models\Profile|null $profile', $block);
        $this->assertStringContainsString('@method \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Profile, \App\Models\User> profile()', $block);
    }

    #[Test]
    public function it_renders_belongs_to_many_relations_as_collections(): void
    {
        $block = $this->invoke('renderMixin', 'App\Models\Article', [
            'labels' => ['type' => 'belongsToMany', 'class' => IdeHelperKompactModel::class],
            'customLabels' => ['type' => 'belongsToMany', 'class' => IdeHelperKompactModel::class, 'pivot' => 'App\Models\ArticleLabelConnector'],
        ]);

        $this->assertStringContainsString('@property-read \JundFauz\EloquentKompact\Model\Collection<int, \\'.IdeHelperKompactModel::class.'> $labels', $block);
        $this->assertStringContainsString('@method \Illuminate\Database\Eloquent\Relations\BelongsToMany<\\'.IdeHelperKompactModel::class.', \App\Models\Article> labels()', $block);
        $this->assertStringContainsString('@method \Illuminate\Database\Eloquent\Relations\BelongsToMany<\\'.IdeHelperKompactModel::class.', \App\Models\Article, \App\Models\ArticleLabelConnector> customLabels()', $block);
    }

    #[Test]
    public function it_adds_the_builder_of_the_related_model_to_the_relation_method(): void
    {
        $block = $this->invoke('renderMixin', 'App\Models\Post', [
            'comments' => ['type' => 'hasMany', 'class' => IdeHelperKompactModel::class, 'builder' => Builder::class],
            'authorUser' => ['type' => 'belongsTo', 'class' => 'App\Models\User', 'builder' => null],
        ]);

        $this->assertStringContainsString('     * @method \Illuminate\Database\Eloquent\Relations\HasMany<\\'.IdeHelperKompactModel::class.', \App\Models\Post>|\JundFauz\EloquentKompact\Model\Builder comments()', $block);
        $this->assertStringContainsString('     * @method \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\User, \App\Models\Post> authorUser()', $block);
    }

    #[Test]
    public function it_uses_the_related_models_custom_collection_for_morph_many(): void
    {
        $block = $this->invoke('renderMixin', IdeHelperKompactModel::class, [
            'images' => ['type' => 'morphMany', 'class' => IdeHelperCustomCollectionModel::class],
        ]);

        $this->assertStringContainsString(
            '@property-read \\'.IdeHelperCustomCollection::class.'<int, \\'.IdeHelperCustomCollectionModel::class.'> $images',
            $block
        );
    }

    #[Test]
    public function it_finds_the_builder_that_the_model_uses(): void
    {
        $this->assertSame(Builder::class, $this->invoke('builderOf', IdeHelperKompactModel::class));
        $this->assertSame(IdeHelperCustomBuilder::class, $this->invoke('builderOf', IdeHelperCustomBuilderModel::class));
        $this->assertNull($this->invoke('builderOf', IdeHelperPlainModel::class));
    }

    #[Test]
    public function it_renders_the_file_header(): void
    {
        $this->assertSame(implode("\n", [
            '<?php',
            '/** @noinspection all */',
            '',
            '// @formatter:off',
            '// phpcs:ignoreFile',
            "// Generated by `php artisan make:ide-helper`, don't edit manually.",
            '',
            'BLOCK',
            '',
        ]), $this->invoke('renderFile', ['BLOCK']));
    }
}

class IdeHelperCustomCollection extends \Illuminate\Database\Eloquent\Collection
{
}

class IdeHelperCustomCollectionModel extends Model
{
    protected static string $collectionClass = IdeHelperCustomCollection::class;
}

class IdeHelperKompactModel extends KompactModel
{
    protected $table = 'ide_helper_kompact_models';
}

class IdeHelperCustomBuilder extends \Illuminate\Database\Eloquent\Builder
{
    //
}

class IdeHelperCustomBuilderModel extends Model
{
    protected static string $builder = IdeHelperCustomBuilder::class;
}

class IdeHelperPlainModel extends Model
{
    //
}
