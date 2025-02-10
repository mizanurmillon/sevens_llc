<?php
namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderInvoice;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    use ApiResponse;

    public function userOrderSummary()
    {

        $user = auth()->user();

        if (! $user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        $data = Order::with('category:id,name')->where('user_id', $user->id)->select('id', 'category_id', 'image', 'item_type')->get();

        if ($data == null) {
            return $this->error([], 'No Order Found', 404);
        }

        return $this->success($data, 'User Order Summary', 200);
    }

    public function userOrder()
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        $data = Order::with('category:id,name', 'order_invoice')->select('id', 'category_id', 'image', 'item_type', 'quantity')->where('user_id', $user->id)->get();

        if ($data == null) {
            return $this->error([], 'No Order Found', 404);
        }

        return $this->success($data, 'User Order', 200);
    }

    public function userOrderDetails($id)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        $data = Order::with('category:id,name', 'order_invoice')
            ->select('id', 'category_id', 'order_number', 'image', 'item_type', 'quantity', 'status', 'created_at')
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if ($data == null) {
            return $this->error([], 'No Order Found', 404);
        }

        $formattedData               = $data->toArray();
        $formattedData['created_at'] = date('d M Y \a\t h:i A', strtotime($data->created_at));

        return $this->success($formattedData, 'User Order', 200);
    }

    public function userOrderPayment(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        $query = OrderInvoice::with('order:id,user_id,category_id,item_type', 'order.category:id,name')
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate   = Carbon::parse($request->input('end_date'))->endOfDay();

            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Check if 'last_month' is passed in the request
        if ($request->input('key') == 'last_month') {
            // Ensure previous month calculation works in January as well
            $lastMonth = Carbon::now()->subMonth()->month;

            $data = $query->whereMonth('created_at', $lastMonth);
        }

        if ($request->input('key') == 'year_to_date') {
            $data = $query->whereYear('created_at', Carbon::now()->year);
        }

        $data = $query->get();

        if ($data->isEmpty()) {
            return $this->error([], 'No Payment History Found', 404);
        }

        return $this->success($data, 'User Payment History', 200);
    }

    public function userOrderPaymentDelete($id)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], 'User Unauthorized', 404);
        }

        $data = OrderInvoice::where('id', $id)->whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->delete();

        if ($data == null) {
            return $this->error([], 'No Payment History Found', 404);
        }

        return $this->success([], 'Payment History Deleted Successfully', 200);
    }

}
