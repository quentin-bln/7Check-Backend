<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\v1\Controller as Controller;
use Illuminate\Support\Facades\Log;

class BaseController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */

    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        Log::debug('',[
            'success' => $result,
            'url' => request()->fullUrl(),
            'ip' => request()->ip(),
            'method' => request()->method(),
        ]);
        Log::debug('The route '. str(request()->route()->uri()) .' has been accessed : '. str(request()->route()->getActionName()));
        return response()->json($response, 200);
    }

    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */

    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }
        Log::debug('',[
            'error' => $error,
            'url' => request()->fullUrl(),
            'ip' => request()->ip(),
            'method' => request()->method(),
        ]);
        Log::debug('The route '. str(request()->route()->uri()) .' has been failed : '. str(request()->route()->getActionName()));
        return response()->json($response, $code);
    }
}
