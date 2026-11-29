<?php

namespace JundFauz\EloquentKompact\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use JundFauz\EloquentKompact\Model\KompactModel;
use JundFauz\EloquentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class SafeBulkProcessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('safe_bulk_orders', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('draft');
            $table->integer('qty')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('safe_bulk_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable();
            $table->string('name');
        });

        SafeBulkOrder::flushEventListeners();
        SafeBulkOrder::clearBootedModels();
        SafeBulkItem::flushEventListeners();
        SafeBulkItem::clearBootedModels();
    }

    #[Test]
    public function it_updates_records_across_chunks_and_fires_model_events(): void
    {
        $updatedIds = [];
        SafeBulkOrder::updated(function (SafeBulkOrder $order) use (&$updatedIds) {
            $updatedIds[] = $order->id;
        });

        for ($i = 0; $i < 5; $i++) {
            SafeBulkOrder::create(['status' => 'draft', 'qty' => $i]);
        }
        SafeBulkOrder::create(['status' => 'cancelled', 'qty' => 99]);

        $count = SafeBulkOrder::where('status', 'draft')->safeUpdate(['status' => 'paid'], 2);

        $this->assertSame(5, $count);
        $this->assertSame([1, 2, 3, 4, 5], $updatedIds);
        $this->assertSame(5, SafeBulkOrder::where('status', 'paid')->count());
        $this->assertSame(1, SafeBulkOrder::where('status', 'cancelled')->count());
    }

    #[Test]
    public function it_does_not_count_updates_vetoed_by_an_observer(): void
    {
        SafeBulkOrder::create(['status' => 'draft', 'qty' => 1]);
        SafeBulkOrder::create(['status' => 'draft', 'qty' => 2]);
        SafeBulkOrder::create(['status' => 'draft', 'qty' => 3]);

        SafeBulkOrder::updating(fn (SafeBulkOrder $order) => $order->qty !== 2);

        $count = SafeBulkOrder::where('status', 'draft')->safeUpdate(['status' => 'paid'], 2);

        $this->assertSame(2, $count);
        $this->assertSame([1, 3], SafeBulkOrder::where('status', 'paid')->pluck('id')->all());
        $this->assertSame([2], SafeBulkOrder::where('status', 'draft')->pluck('id')->all());
    }

    #[Test]
    public function it_returns_zero_when_safe_update_matches_nothing(): void
    {
        $this->assertSame(0, SafeBulkOrder::where('status', 'missing')->safeUpdate(['status' => 'paid']));
    }

    #[Test]
    public function it_soft_deletes_kompact_models_across_chunks_and_fires_events(): void
    {
        for ($i = 0; $i < 5; $i++) {
            SafeBulkOrder::create(['status' => 'draft']);
        }
        SafeBulkOrder::create(['status' => 'paid']);

        $deletedIds = [];
        SafeBulkOrder::deleted(function (SafeBulkOrder $order) use (&$deletedIds) {
            $deletedIds[] = $order->id;
        });

        $count = SafeBulkOrder::where('status', 'draft')->safeDelete(2);

        $this->assertSame(5, $count);
        $this->assertSame([1, 2, 3, 4, 5], $deletedIds);
        $this->assertSame(1, SafeBulkOrder::count());
        $this->assertSame(5, SafeBulkOrder::onlyTrashed()->count());
    }

    #[Test]
    public function it_hard_deletes_plain_eloquent_models_and_skips_vetoed_deletes(): void
    {
        $order = SafeBulkOrder::create(['status' => 'draft']);
        SafeBulkItem::safeCreate([
            ['order_id' => $order->id, 'name' => 'keep'],
            ['order_id' => $order->id, 'name' => 'drop-1'],
            ['order_id' => $order->id, 'name' => 'drop-2'],
        ]);

        SafeBulkItem::deleting(fn (SafeBulkItem $item) => $item->name !== 'keep');

        $count = $order->items()->safeDelete(2);

        $this->assertSame(2, $count);
        $this->assertSame(['keep'], SafeBulkItem::pluck('name')->all());
    }

    #[Test]
    public function it_creates_each_row_with_events_and_returns_the_created_models(): void
    {
        $createdNames = [];
        SafeBulkItem::created(function (SafeBulkItem $item) use (&$createdNames) {
            $createdNames[] = $item->name;
        });

        $models = SafeBulkItem::safeCreate([
            ['name' => 'first', 'id' => 999],
            ['name' => 'second'],
        ]);

        $this->assertCount(2, $models);
        $this->assertContainsOnlyInstancesOf(SafeBulkItem::class, $models);
        $this->assertSame([1, 2], array_map(fn (SafeBulkItem $item) => $item->id, $models));
        $this->assertSame(['first', 'second'], $createdNames);
        $this->assertSame([], SafeBulkItem::safeCreate([]));
    }

    #[Test]
    public function it_preserves_builder_pending_attributes_in_safe_create(): void
    {
        $models = SafeBulkOrder::query()
            ->withAttributes(['status' => 'paid'])
            ->safeCreate([
                ['qty' => 3],
                ['qty' => 5, 'status' => 'sent'],
            ]);

        $this->assertSame('paid', $models[0]->status);
        $this->assertSame('sent', $models[1]->status);
    }
}

class SafeBulkOrder extends KompactModel
{
    protected $table = 'safe_bulk_orders';

    public function items(): HasMany
    {
        return $this->hasMany(SafeBulkItem::class, 'order_id');
    }
}

class SafeBulkItem extends Model
{
    public $timestamps = false;

    protected $table = 'safe_bulk_items';

    protected $fillable = ['order_id', 'name'];
}
