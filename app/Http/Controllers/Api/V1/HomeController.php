<?php

namespace App\Http\Controllers\Api\V1;
use App\Models\Setting;
use App\Http\Resources\SettingResource;
use Illuminate\Http\Request;
/**
 * @OA\Info(
 *     description="real state setting service docs",
 *     version="1.0.0",
 *     title="real state setting service",
 *     @OA\Contact(
 *         email="isaacghorbani@gmail.com"
 *     )
 * )
 * @OA\Tag(
 *     name="Setting",
 *     description="Everything about Setting",
 *     @OA\ExternalDocumentation(
 *         description="docs",
 *         url="/api/documentation"
 *     )
 * )
 * @OA\Server(
 *     description="setting.vsupp.ir",
 *     url="/api/v1"
 * )
 * @OAS\SecurityScheme(
 *   securityDefinition="apiKey",
 *   type="apiKey",
 *   in="header",
 *   name="Authorization"
 * )
 */
class HomeController extends BaseController
{
   
    public function index()
    { 
        return app()->version();
    }
    /**
      * @OA\Get(
      *     path="/settings",
      *     tags={"get settings"},
      *     operationId="get_settings",
      *     security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="Settings List With Pagination"
      *     ),
      * )
      */
    public function getAllSettings(Request $request)
    {
        $settings = Setting::when($request->list, function ($q) use ($request) {
            $q->whereIn('key', $request->list);
        })->get();

        return $this->successResponse(SettingResource::collection($settings));
    }

     /**
      * @OA\Get(
      *     path="/settings/{key}",
      *     tags={"get settings"},
      *     operationId="get_setting",
      *     @OA\Parameter(
      *         description="setting key",
      *         in="path",
      *         name="key",
      *         required=true,
      *         @OA\Schema(type="string"),
      *         @OA\Examples(example="string", value="TEST", summary="key"),
      *     ),
      *      security={{"apiKey":{}}},
      *     @OA\Response(
      *         response="200",
      *         description="Get setting"
      *     ),
      * )
      */
      public function getSetting(Request $request, $key)
      {
          $setting = Setting::query()->where('key', $key)->firstOrFail();
          return $this->successResponse(new SettingResource($setting->value));
      }
    
}
