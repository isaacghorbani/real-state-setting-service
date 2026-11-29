<?php

/** @var \Laravel\Lumen\Routing\Router $router */


/* Api Routes*/

$router->group(['prefix'=>'/api/v1','namespace'=>'\App\Http\Controllers\Api\V1','as'=>'api.v1'], function () use ($router) {
    $router->get('/', ['uses'=>'HomeController@index','as'=>'getHome']);
    $router->get('/settings', ['uses'=>'HomeController@getAllSettings','as'=>'getAllSettings']);
    $router->get('/settings/{key}', ['uses'=>'HomeController@getSetting','as'=>'getSetting']);

    $router->group(['prefix'=>'/panel','namespace'=>'\App\Http\Controllers\Api\V1\Panel','as'=>'panel'], function () use ($router) {
        //Setting
        $router->group(['prefix'=>'settings','as'=>'settings'], function () use ($router) {
            $router->post('', ['as'=>'store','uses'=>'SettingController@post']);
            $router->get('', ['as'=>'getAll','uses'=>'SettingController@getAll']);
            $router->get('{key}', ['as'=>'get','uses'=>'SettingController@get']);
            $router->put('{setting}', ['as'=>'update','uses'=>'SettingController@update']);
            $router->delete('{key}', ['as'=>'delete','uses'=>'SettingController@delete']);
        });
      
    });
});

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/',function(){
    return app()->version();
});


