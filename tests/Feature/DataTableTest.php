<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;
use Tests\TestDataTable;
use Workbench\App\Models\TestModel;

class DataTableTest extends TestCase
{
    public function test_it_renders()
    {
        // Renders with no results
        Livewire::test(TestDataTable::class)
            ->assertOk();

        // Renders with results
        TestModel::factory(15)->create();
        Livewire::test(TestDataTable::class)
            ->assertOk();
    }

    public function test_it_paginates()
    {
        TestModel::factory(15)->create();

        Livewire::test(TestDataTable::class)
            ->assertViewHas('rows', fn ($rows) => $rows->count() === 10 && $rows->total() === 15)
            ->set('perPage', 25)
            ->assertViewHas('rows', fn ($rows) => $rows->count() === 15)
            ->set('perPage', 10)
            ->call('gotoPage', 2)
            ->assertViewHas('rows', fn ($rows) => $rows->count() === 5);
    }

    public function test_it_searches()
    {
        TestModel::create(['name' => 'Alice']);
        TestModel::create(['name' => 'Bob']);

        Livewire::test(TestDataTable::class)
            ->set('search', 'Ali')
            ->assertViewHas('rows', fn ($rows) => $rows->pluck('name')->all() === ['Alice'])
            ->assertSee('Alice')
            ->assertDontSee('Bob')
            ->set('search', '')
            ->assertViewHas('rows', fn ($rows) => $rows->count() === 2);
    }

    public function test_it_sorts()
    {
        TestModel::create(['name' => 'Bob']);
        TestModel::create(['name' => 'Alice']);

        Livewire::test(TestDataTable::class)
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'asc'])
            ->assertViewHas('rows', fn ($rows) => $rows->pluck('name')->all() === ['Alice', 'Bob'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'desc'])
            ->assertViewHas('rows', fn ($rows) => $rows->pluck('name')->all() === ['Bob', 'Alice'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', []);
    }

    public function test_it_sets_and_resets_filters()
    {
        Livewire::test(TestDataTable::class)
            ->set('filters.name', 'one')
            ->assertSet('filters', ['name' => 'one'])
            ->call('resetFilters')
            ->assertSet('filters', []);
    }

    public function test_it_refreshes_on_event()
    {
        Livewire::test(TestDataTable::class)
            ->dispatch('refreshDatatable')
            ->assertOk();
    }
}
