<?php

namespace App\Http\Controllers\Api\Web;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\UserBillingAddress;

class BillingAddressController extends Controller
{
    use ApiResponse;
    
    public function billingAddress()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = UserBillingAddress::where('user_id', $user->id)->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Billing address not found', 404);
        }

        return $this->success($data, 'Billing address fetch successful!', 200);
    }

    public function billingAddressShow($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = UserBillingAddress::where('user_id', $user->id)->where('id', $id)->first();

        if (!$data) {
            return $this->error([], 'Billing address not found', 404);
        }

        return $this->success($data, 'Billing address fetch successful!', 200);
    }
}
