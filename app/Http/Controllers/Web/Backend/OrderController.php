<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Order;
use App\Enum\OrderStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::latest()->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            });
            $status = $request->status;
            if (in_array($status, OrderStatus::keys())) {
                $data->where('status', $status);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    $url = asset($row->image);
                    if(empty($row->image)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    $image       = "<img src='$url' width='50' height='50'>";
                    return $image;
                })
                ->addColumn('logo', function ($row) {
                    $url = asset($row->logo);
                    if(empty($row->logo)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    $image       = "<img src='$url' width='50' height='50'>";
                    return $image;
                })

                ->addColumn('category_name', function ($row) {
                    return $row->category->name;
                })
                ->addColumn('color_code', function ($row) {
                    return "<div style='background-color: " . $row->color_code . "; width: 100px; height: 20px; border-radius: 5px; color: #fff; text-align: center;'>". $row->color_code ."</div>";
                })
                
                ->addColumn('status', function ($row) {
                    // Map of status to colors
                    $statusColors = OrderStatus::map();
                    $currentColor = $statusColors[$row->status] ?? 'bg-gray';
                    $status = '<select onchange="changeStatus(' . $row->id . ',this)" id="order_status" class=".$currentColor. form-control">';
                    foreach ($statusColors as $key => $color) {
                        $selected = ($key == $row->status) ? 'selected' : '';
                        $status .= '<option class="p-1" ' . $selected . ' value="' . $key . '" style="color: ' . $color . ';" >' . ucfirst($key) . '</option>';
                    }
                    $status .= '</select>';
                    return $status;
                })
                ->addColumn('action', function ($data) {
                    $edit =  '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('order.show', $data->id).'" type="button" class="btn btn-primary text-white btn-sm" title="Edit">
                              <i class="bi bi-eye-fill"></i>
                              </a>
                            </div>';
                    return $edit;
                })
                ->rawColumns(['status', 'action', 'image', 'logo', 'category_name', 'color_code'])
                ->make(true);
        }
        return view('backend.layouts.order.index');
    }

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status'=>'required|in:'.implode(',',OrderStatus::keys()),
        ]);
        try {
           
            $order = Order::with('user')->findOrFail($id);
            if (empty($order)) return response()->json(['message'=>'Order not found'],404);
            $order->status = $request->status;
            $order->save();

            return response()->json([
                'status' => $order->status,
                'message'=>'Status updated successfully.'
            ]);
        }catch (\Exception $exception){
            return response()->json([
                'message'=>$exception->getMessage()
            ],500);
        }
    }

    public function show($id)
    {
        $order = Order::with('user', 'category')->findOrFail($id);
        // dd($order);
        return view('backend.layouts.order.show', compact('order'));
    }

}
