<?php

namespace Teknyo\SettingsManager\Tests\Unit;

use Teknyo\SettingsManager\Repositories\JsonRepository;
use Teknyo\SettingsManager\Tests\TestCase;

class JsonRepositoryTest extends TestCase
{
    protected JsonRepository $repository;
    protected string $testFile;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testFile = sys_get_temp_dir() . '/test_settings_' . uniqid() . '.json';
        $this->repository = new JsonRepository($this->testFile);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testFile)) {
            unlink($this->testFile);
        }

        parent::tearDown();
    }

    /** @test */
    public function it_creates_file_if_not_exists()
    {
        $this->repository->set('test', 'value');
        
        $this->assertFileExists($this->testFile);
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
        $data = ['foo' => 'bar', 'baz' => 123];
        
        $this->repository->set('array_test', $data);
        
        $this->assertEquals($data, $this->repository->get('array_test'));
    }

    /** @test */
    public function it_persists_data_across_instances()
    {
        $this->repository->set('persist_test', 'value');
        
        $newRepository = new JsonRepository($this->testFile);
        
        $this->assertEquals('value', $newRepository->get('persist_test'));
    }

    /** @test */
    public function it_can_get_all_settings()
    {
        $this->repository->set('key1', 'value1');
        $this->repository->set('key2', 'value2');
        
        $all = $this->repository->all();
        
        $this->assertIsArray($all);
        $this->assertCount(2, $all);
        $this->assertEquals('value1', $all['key1']);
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
    public function it_can_clear_all_settings()
    {
        $this->repository->set('key1', 'value1');
        $this->repository->set('key2', 'value2');
        
        $this->repository->clear();
        
        $this->assertEmpty($this->repository->all());
    }
}