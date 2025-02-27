<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\Subscribe;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SubscribeController extends Controller
{
    use ApiResponse;
    
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(),400);
        }

        $email = $request->email;
        $data = Subscribe::where('email', $email)->first();
        if ($data) {
            return $this->error([],'You are already subscribed.', 404);
        } else {
            $data = new Subscribe;
            $data->email = $email;
            $data->save();
            return $this->success($data,'You are successfully subscribed.', 200);
        }
    }
}
