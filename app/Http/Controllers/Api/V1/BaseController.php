<?php
namespace App\Http\Controllers\Api\V1;

use Laravel\Lumen\Routing\Controller as LumanController;
use App\Traits\ApiResponser;

class BaseController extends LumanController
{
    use ApiResponser;

    protected function paginatedResponse($query)
    {
        $request = request();
        if ($request->has('limit') && is_numeric($request->limit)) {
            return $query->take($request->limit)->get();
        }

        if ($request->has('pagination') && $request->pagination== 'false') {
            return $query->get();
        }
        return $query->paginate($request->perpage??'20')->appends($request->except('page'));
    }

}
