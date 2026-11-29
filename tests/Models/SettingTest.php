<?php
namespace Tests\Models;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;
use App\Models\Setting;
use Tests\TestCase;
class SettingTest extends TestCase
{
    use DatabaseMigrations;
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testInsertData()
    {
        $data=Setting::factory()->create();   
        $this->seeInDatabase('settings',['key'=>$data['key']]);
    }

  
}
