<?php

namespace App\Http\Controllers\Api\Test;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class TestApiController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/test",
     *     summary="Test API Endpoint",
     *     tags={"Test"},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(type="string"),
     *                 example={}
     *             ),
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="API is working!"
     *             )
     *         )
     *     )
     * )
     */
    public function testApi(Request $request) : JsonResponse
    {
        return response()->json(['status' => true,'data'=>[],'message'=>'Successfull'],200);
    }
}
