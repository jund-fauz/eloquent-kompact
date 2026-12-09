<?php

namespace JundFauz\EloquentKompact\Tests\Unit;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use JundFauz\EloquentKompact\Column\ColumnListing;
use JundFauz\EloquentKompact\Model\KompactModel;
use JundFauz\EloquentKompact\Tests\Fixtures\AutoCast\OrderStatus;
use JundFauz\EloquentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class AutoCastTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['eloquent-kompact.path.database_enum' => 'JundFauz\EloquentKompact\Tests\Fixtures\AutoCast']);
        ColumnListing::flush();
        KompactModel::flushKompactCache();

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('status_enum');
            $table->string('kind_enum');
            $table->text('tags_array');
            $table->boolean('active_is');
            $table->decimal('weight_gram', 15, 7);
            $table->decimal('tax_percentage', 5, 2);
            $table->integer('stock_pcs');
            $table->string('note');
            $table->timestamp('paid_at')->nullable();
        });
    }

    protected function tearDown(): void
    {
        ColumnListing::flush();
        KompactModel::flushKompactCache();

        parent::tearDown();
    }

    #[Test]
    public function it_casts_the_columns_by_their_token(): void
    {
        $casts = (new AutoCastTestOrder)->getCasts();

        $this->assertSame('array', $casts['tags_array']);
        $this->assertSame('boolean', $casts['active_is']);
        $this->assertSame('decimal:7', $casts['weight_gram']);
        $this->assertSame('decimal:2', $casts['tax_percentage']);
        $this->assertSame('datetime', $casts['paid_at']);
        $this->assertArrayNotHasKey('stock_pcs', $casts);
        $this->assertArrayNotHasKey('note', $casts);
    }

    #[Test]
    public function it_casts_an_enum_column_to_the_enum_of_the_table(): void
    {
        $casts = (new AutoCastTestOrder)->getCasts();

        $this->assertSame(OrderStatus::class, $casts['status_enum']);
        $this->assertSame('string', $casts['kind_enum']);
    }

    #[Test]
    public function it_casts_columns_that_are_not_fillable(): void
    {
        $order = new AutoCastTestOrder;

        $this->assertNotContains('paid_at', $order->getFillable());
        $this->assertSame('datetime', $order->getCasts()['paid_at']);
    }

    #[Test]
    public function it_lets_the_casts_of_the_model_win(): void
    {
        $casts = (new AutoCastTestOrderWithCasts)->getCasts();

        $this->assertSame('integer', $casts['active_is']);
        $this->assertSame('array', $casts['tags_array']);
    }

    #[Test]
    public function it_applies_the_casts_to_the_attributes(): void
    {
        DB::table('orders')->insert([
            'status_enum' => 'paid',
            'kind_enum' => 'x',
            'tags_array' => '["a","b"]',
            'active_is' => 1,
            'weight_gram' => 2.5,
            'tax_percentage' => 11,
            'stock_pcs' => 3,
            'note' => '-',
            'paid_at' => '2026-01-15 10:20:30',
        ]);

        $order = AutoCastTestOrder::first();

        $this->assertSame(OrderStatus::Paid, $order->status_enum);
        $this->assertSame(['a', 'b'], $order->tags_array);
        $this->assertTrue($order->active_is);
        $this->assertSame('2.5000000', $order->weight_gram);
        $this->assertSame('11.00', $order->tax_percentage);
        $this->assertInstanceOf(Carbon::class, $order->paid_at);
        $this->assertSame('2026-01-15 10:20:30', $order->paid_at->format('Y-m-d H:i:s'));
    }

    #[Test]
    public function it_casts_timestamp_columns_on_create_and_update(): void
    {
        $created = AutoCastTestOrderWithTimestamps::create([
            'status_enum' => OrderStatus::Paid,
            'kind_enum' => 'x',
            'tags_array' => ['a'],
            'active_is' => true,
            'weight_gram' => 1.5,
            'tax_percentage' => 10,
            'stock_pcs' => 1,
            'note' => '-',
            'paid_at' => '2026-02-01 08:30:00',
        ]);

        $this->assertInstanceOf(Carbon::class, $created->paid_at);
        $this->assertSame('2026-02-01 08:30:00', $created->paid_at->format('Y-m-d H:i:s'));

        $created->update(['paid_at' => Carbon::parse('2026-03-02 09:45:00')]);
        $created->refresh();

        $this->assertInstanceOf(Carbon::class, $created->paid_at);
        $this->assertSame('2026-03-02 09:45:00', $created->paid_at->format('Y-m-d H:i:s'));
    }
}

class AutoCastTestOrder extends KompactModel
{
    protected $table = 'orders';

    protected static bool $useSoftDelete = false;
}

class AutoCastTestOrderWithCasts extends KompactModel
{
    protected $table = 'orders';

    protected static bool $useSoftDelete = false;

    protected $casts = ['active_is' => 'integer'];
}

class AutoCastTestOrderWithTimestamps extends KompactModel
{
    protected $table = 'orders';

    public $timestamps = false;

    protected static bool $useSoftDelete = false;

    protected static bool $includeTimestampColumn = true;
}
