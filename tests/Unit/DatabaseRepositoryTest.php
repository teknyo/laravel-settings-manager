<?php

namespace Teknyo\SettingsManager\Tests\Unit;

use Teknyo\SettingsManager\Repositories\DatabaseRepository;
use Teknyo\SettingsManager\Tests\TestCase;
use Illuminate\Support\Facades\DB;

class DatabaseRepositoryTest extends TestCase
{
    protected DatabaseRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate')->run();
        
        $this->repository = new DatabaseRepository(
            DB::connection(),
            'settings'
        );
    }

    /** @test */
    public function it_can_set_and_get_a_setting()
    {
        $this->repository->set('test_key', 'test_value');
        
        $this->assertEquals('test_value', $this->repository->get('test_key'));
    }

    /** @test */
    public function it_returns_default_value_when_setting_does_not_exist()
    {
        $result = $this->repository->get('non_existent', 'default_value');
        
        $this->assertEquals('default_value', $result);
    }

    /** @test */
    public function it_can_store_and_retrieve_arrays()
    {
        $data = ['foo' => 'bar', 'baz' => 123, 'nested' => ['key' => 'value']];
        
        $this->repository->set('array_test', $data);
        
        $this->assertEquals($data, $this->repository->get('array_test'));
    }

    /** @test */
    public function it_can_store_and_retrieve_booleans()
    {
        $this->repository->set('bool_true', true);
        $this->repository->set('bool_false', false);
        
        $this->assertTrue($this->repository->get('bool_true'));
        $this->assertFalse($this->repository->get('bool_false'));
    }

    /** @test */
    public function it_can_store_and_retrieve_numbers()
    {
        $this->repository->set('integer', 42);
        $this->repository->set('float', 3.14);
        
        $this->assertEquals(42, $this->repository->get('integer'));
        $this->assertEquals(3.14, $this->repository->get('float'));
    }

    /** @test */
    public function it_can_check_if_setting_exists()
    {
        $this->repository->set('existing_key', 'value');
        
        $this->assertTrue($this->repository->has('existing_key'));
        $this->assertFalse($this->repository->has('non_existent_key'));
    }

    /** @test */
    public function it_can_delete_a_setting()
    {
        $this->repository->set('delete_me', 'value');
        $this->assertTrue($this->repository->has('delete_me'));
        
        $result = $this->repository->forget('delete_me');
        
        $this->assertTrue($result);
        $this->assertFalse($this->repository->has('delete_me'));
    }

    /** @test */
    public function it_returns_false_when_deleting_non_existent_setting()
    {
        $result = $this->repository->forget('non_existent');
        
        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_get_all_settings()
    {
        $this->repository->set('key1', 'value1');
        $this->repository->set('key2', 'value2');
        $this->repository->set('key3', ['nested' => 'value']);
        
        $all = $this->repository->all();
        
        $this->assertIsArray($all);
        $this->assertArrayHasKey('key1', $all);
        $this->assertArrayHasKey('key2', $all);
        $this->assertArrayHasKey('key3', $all);
        $this->assertEquals('value1', $all['key1']);
        $this->assertEquals(['nested' => 'value'], $all['key3']);
    }

    /** @test */
    public function it_can_set_multiple_settings_at_once()
    {
        $settings = [
            'bulk_key1' => 'value1',
            'bulk_key2' => 'value2',
            'bulk_key3' => ['array' => 'value'],
        ];
        
        $result = $this->repository->setMany($settings);
        
        $this->assertTrue($result);
        $this->assertEquals('value1', $this->repository->get('bulk_key1'));
        $this->assertEquals('value2', $this->repository->get('bulk_key2'));
        $this->assertEquals(['array' => 'value'], $this->repository->get('bulk_key3'));
    }

    /** @test */
    public function it_can_delete_multiple_settings_at_once()
    {
        $this->repository->set('delete1', 'value1');
        $this->repository->set('delete2', 'value2');
        $this->repository->set('keep', 'value3');
        
        $result = $this->repository->forgetMany(['delete1', 'delete2']);
        
        $this->assertTrue($result);
        $this->assertFalse($this->repository->has('delete1'));
        $this->assertFalse($this->repository->has('delete2'));
        $this->assertTrue($this->repository->has('keep'));
    }

    /** @test */
    public function it_can_clear_all_settings()
    {
        $this->repository->set('key1', 'value1');
        $this->repository->set('key2', 'value2');
        
        $this->repository->clear();
        
        $this->assertEmpty($this->repository->all());
    }

    /** @test */
    public function it_updates_existing_setting_when_key_already_exists()
    {
        $this->repository->set('update_test', 'original_value');
        $this->assertEquals('original_value', $this->repository->get('update_test'));
        
        $this->repository->set('update_test', 'updated_value');
        $this->assertEquals('updated_value', $this->repository->get('update_test'));
        
        // Ensure only one record exists
        $count = DB::table('settings')->where('key', 'update_test')->count();
        $this->assertEquals(1, $count);
    }
}