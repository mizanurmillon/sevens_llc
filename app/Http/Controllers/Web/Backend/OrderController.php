<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Order;
use App\Enum\OrderStatus;
use App\Models\OrderInvoice;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Mail;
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
                        $url = 'backend/images/placeholder/image_placeholder.png';
                    }
                    $image       = "<img src='$url' width='50' height='50'>";
                    return $image;
                })
                ->addColumn('logo', function ($row) {
                    $url = asset($row->logo);
                    if(empty($row->logo)){
                        $image = "No Logo";
                        return $image;
                    }else{
                        $image       = "<img src='$url' width='50' height='50' alt='Logo'>";
                        return $image;
                    }
                   
                })

                ->addColumn('category_name', function ($row) {
                    return $row->category->name;
                })
                ->addColumn('color_code', function ($row) {
                    return "<div style='background-color: " . $row->color_code . "; width: 100px; height: 20px; border-radius: 5px; color: #fff; text-align: center;'>". $row->color_code ."</div>";
                })
                ->addColumn('invoice_status', function ($row) {
                    if (isset($row->order_invoice) && $row->order_invoice->status == 'paid') {
                        return '<span class="badge badge-success">Paid</span>';
                    } elseif(isset($row->order_invoice) && $row->order_invoice->status == 'sent'){
                        return '<span class="badge badge-info">Sent</span>';
                    }  elseif(isset($row->order_invoice) && $row->order_invoice->status == 'cancelled'){
                        return '<span class="badge badge-danger">Cancelled</span>';
                    }else {
                        return '<span class="badge badge-warning">Pending</span>';
                    }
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
                              <button type="button" class="btn btn-danger btn-sm" title="Delete" onclick="showDeleteConfirm(' . $data->id . ')" title="Delete">
                              <i class="bi bi-trash"></i>
                              </button>
                            </div>';
                    return $edit;
                })
                ->rawColumns(['status', 'action', 'image', 'logo', 'category_name', 'color_code', 'invoice_status'])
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

    public function destroy($id)
    {
        $data = Order::findOrFail($id);

        if($data->image){
            $previousImagePath = public_path($data->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        if($data->logo){
            $previousImagePath = public_path($data->logo);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully!'
        ]);
    }

    public function invoice($id)
    {
        $data = Order::findOrFail($id);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'notes' => 'nullable|string|max:4000',
        ]);

        $order = Order::find($id);
        // dd($order);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $data = new OrderInvoice();
        $data->order_id = $order->id;
        $data->invoice_number = uniqid();
        $data->amount = $request->amount;
        $data->total_amount = $request->amount * $order->quantity;
        $data->quantity = $order->quantity;
        $data->notes = $request->notes;
        $data->save();

        Mail::to($data->order->email)->send(new InvoiceMail($data));

        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully!',
        ]);
    }

}
