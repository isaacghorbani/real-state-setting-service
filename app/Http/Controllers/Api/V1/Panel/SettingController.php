<?php

namespace App\Http\Controllers\Api\V1\Panel;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\SettingResource;

class SettingController extends BaseController
{
    /**
      * @OA\Get(
      *     path="/panel/settings/{key}",
      *     tags={"manage settings"},
      *     operationId="panel_get_setting",
      *     @OA\Parameter(
      *         description="setting key",
      *         in="path",
      *         name="key",
      *         required=true,
      *         @OA\Schema(type="int"),
      *         @OA\Examples(example="int", value="1", summary="key"),
      *     ),
      *      security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="Get setting"
      *     ),
      * )
      */
    public function get(Request $request, $key)
    {
        if (!Setting::where('key', $key)->exists()) {
            $setting = new Setting();
            $setting->value=null;
            $setting->key=$key;
            $setting->id=null;
            
            return $this->successResponse(new SettingResource($setting));
        }
        


        $setting = Setting::query()->where('key', $key)->firstOrFail();
 

        return $this->successResponse(new SettingResource($setting));
    }

    /**
      * @OA\Get(
      *     path="/panel/settings",
      *     tags={"manage settings"},
      *     operationId="settingsList",
      *     security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="Settings List With Pagination"
      *     ),
      * )
      */
    public function getAll(Request $request)
    {
        $settings = Setting::when($request->list, function ($q) use ($request) {
            $q->whereIn('key', $request->list);
        })->get();

        return $this->successResponse(SettingResource::collection($settings));
    }
    /**
      * @OA\Post(
      *     path="/panel/settings",
      *     tags={"manage settings"},
      *     operationId="settingCreate",
      *     security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="create setting"
      *     ),
      *     @OA\RequestBody(
      *       required=true,
      *       @OA\JsonContent(
      *         @OA\Property(property="key",example="TEST", type="string"),
      *         @OA\Property(property="value",example="", type="string"),
      *       )
      *     )
      *
      * )
      */
    public function post(Request $request)
    {
        $this->validate($request, Setting::$validations);
        $setting=Setting::firstOrCreate(['key'=>$request->key]);
        $setting->value=$request->value;
        $setting->save();
        return $this->successResponse(new SettingResource($setting));
    }
     /**
      * @OA\Delete(
      *     path="/panel/settings/{key}",
      *     tags={"manage settings"},
      *     operationId="get setting",
      *     @OA\Parameter(
      *         description="setting key to bee delete",
      *         in="path",
      *         name="coupon_id",
      *         required=true,
      *         @OA\Schema(type="int"),
      *         @OA\Examples(example="int", value="1", summary="setting key"),
      *     ),
      *     security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="delete setting"
      *     ),
      * )
      */
    public function delete(Request $request, $key)
    {
        Setting::query()->where('key', $key)->firstOrFail()->delete();
        return $this->successResponse("OK");
    }
}
