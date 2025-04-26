<?php

namespace App\Http\Controllers\Api\Web;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    use ApiResponse;
    public function placeOrder(Request $request)
    {
        $validator =Validator::make($request->all(),[
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'shipping_user_f_name' => 'required|string|max:255',
            'shipping_user_l_name' => 'nullable|string|max:255',
            'shipping_phone' => 'required|numeric',
            'shipping_email' => 'required|email',
            'shipping_company_name' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'design_options' => 'required|string|max:255',
            'design_details' => 'required|string',
            'color_code' => 'required|string|max:255',
            'preferred_finish' => 'nullable|string|max:255',
            'logo_included' => 'nullable|boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'brand_text' => 'nullable|string|max:255',
            'design_placement' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'item_type' => 'required|string|max:255',
            'material' => 'nullable|string|max:255',
            'accessories' => 'nullable|string|max:255',
            'size' => 'required|string|max:255',
            'thickness_in_micron' => 'nullable|string|max:255',
            'quantity' => 'required|integer',
            'label' => 'nullable|boolean',
            'reoccurring' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,pdf,ai,psd|max:20480',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 400);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = uploadImage($logo, 'order');
        }else{
            $logoName = null;
        }

        $order = Order::create([
            'order_number' => generateCode('Order', ''),
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'shipping_user_f_name' => $request->shipping_user_f_name,
            'shipping_user_l_name' => $request->shipping_user_l_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_email' => $request->shipping_email,
            'shipping_company_name' => $request->shipping_company_name,
            'country' => $request->country,
            'state' => $request->state,
            'zip' => $request->zip,
            'city' => $request->city,
            'company_name' => $request->company_name,
            'design_options' => $request->design_options,
            'design_details' => $request->design_details,
            'color_code' => $request->color_code,
            'preferred_finish' => $request->preferred_finish,
            'logo_included' => $request->logo_included,
            'logo' => $logoName,
            'brand_text' => $request->brand_text,
            'design_placement' => $request->design_placement,
            'category_id' => $request->category_id,
            'item_type' => $request->item_type,
            'material' => $request->material,
            'accessories' => $request->accessories,
            'size' => $request->size,
            'thickness_in_micron' => $request->thickness_in_micron,
            'quantity' => $request->quantity,
            'label' => $request->label,
            'reoccurring' => $request->reoccurring,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = uploadImage($image, 'order');
                $order->images()->create([
                    'images' => $imageName,
                ]);
            }
        }


        if (!$order) {
            return $this->error([], 'Data Not Found', 404);
        }

        $order->load('images');

        return $this->success($order, 'Order Placed Successfully', 200);

    }
}
