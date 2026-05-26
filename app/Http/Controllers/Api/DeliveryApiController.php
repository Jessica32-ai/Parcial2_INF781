<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class DeliveryApiController extends Controller
{
    public function confirm($id)
    {
        return response()->json([
            'message' => 'Entrega confirmada correctamente.',
            'delivery_id' => $id,
        ]);
    }
}