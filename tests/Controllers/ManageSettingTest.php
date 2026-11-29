<?php

namespace Tests\Controllers;
use App\Lib\Helpers;
use Database\Factories\UserFactory;
use Illuminate\Support\Facades\Artisan;
use Laravel\Lumen\Testing\DatabaseMigrations;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
class ManageSettingTest extends TestCase
{
    use DatabaseMigrations;
    
    private function  getToken()
    {
        $secrets=env('ACCEPTED_SECRETS');
        $s=explode(',',$secrets);
        return $s[0];
    }
    
    public function testGetSettings()
    {
        $this->json('GET', route('api.v1.panel.settings.getAll'),[],['Authorization'=>$this->getToken()])->assertResponseStatus(200);
    }
    public function testGetSetting()
    {   
        $setting_temp=Setting::factory()->make()->toArray();
        $this->json('POST', route('api.v1.panel.settings.store'),  $setting_temp,['Authorization'=>$this->getToken()]);
        $setting=Setting::first();
        $this->json('GET', route('api.v1.panel.settings.get',['key'=>$setting->key]),[],['Authorization'=>$this->getToken()])->assertResponseStatus(200);
    }
    public function testStoreSetting()
    {
        $setting_temp=Setting::factory()->make()->toArray();
        $this->json('POST', route('api.v1.panel.settings.store'), $setting_temp,['Authorization'=>$this->getToken()])->assertResponseStatus(200);
    }

    

    public function testDeleteSetting()
    {
        $setting_temp=Setting::factory()->make()->toArray();
        $this->json('POST', route('api.v1.panel.settings.store'), $setting_temp,['Authorization'=>$this->getToken()]);
        $setting=Setting::first();
        $this->json('DELETE', route('api.v1.panel.settings.delete',['key'=>$setting->key]),[],['Authorization'=>$this->getToken()])->assertResponseStatus(200);
    }

  
}