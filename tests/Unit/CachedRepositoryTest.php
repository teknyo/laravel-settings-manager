<?php

namespace Teknyo\SettingsManager\Tests\Unit;

use Illuminate\Support\Facades\Cache;
use Teknyo\SettingsManager\Repositories\CachedRepository;
use Teknyo\SettingsManager\Repositories\DatabaseRepository;
use Teknyo\SettingsManager\Tests\TestCase;
use Illuminate\Support\Facades\DB;

class CachedRepositoryTest extends TestCase
{
    protected CachedRepository $repository;
    protected DatabaseRepository $baseRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate')->run();
        
        $this->baseRepository = new DatabaseRepository(
            DB::connection(),
            'settings'
        );
        
        $this->repository = new CachedRepository(
            $this->baseRepository,
            Cache::store('array'),
            'test_settings'
        );

        Cache::flush();
    }

    /** @test */
    public function it_caches_retrieved_values()
    {
        $this->baseRepository->set('cached_key', 'cached_value');
        
        // First call - should query database
        $value1 = $this->repository->get('cached_key');
        
        // Modify directly in database
        $this->baseRepository->set('cached_key', 'new_value');
        
        // Second call - should return cached value
        $value2 = $this->repository->get('cached_key');
        
        $this->assertEquals('cached_value', $value1);
        $this->assertEquals('cached_value', $value2); // Still cached
    }

    /** @test */
    public function it_invalidates_cache_on_set()
    {
        $this->repository->set('test_key', 'value1');
        $this->assertEquals('value1', $this->repository->get('test_key'));
        
        $this->repository->set('test_key', 'value2');
        $this->assertEquals('value2', $this->repository->get('test_key'));
    }

    /** @test */
    public function it_invalidates_cache_on_forget()
    {
        $this->repository->set('forget_test', 'value');
        $this->repository->get('forget_test'); // Cache it
        
        $this->repository->forget('forget_test');
        
        $result = $this->repository->get('forget_test', 'default');
        $this->assertEquals('default', $result);
    }

    /** @test */
    public function it_invalidates_cache_on_set_many()
    {
        $this->repository->setMany([
            'key1' => 'value1',
            'key2' => 'value2',
        ]);
        
        $this->repository->get('key1'); // Cache it
        
        $this->repository->setMany([
            'key1' => 'new_value1',
            'key3' => 'value3',
        ]);
        
        $this->assertEquals('new_value1', $this->repository->get('key1'));
    }
}