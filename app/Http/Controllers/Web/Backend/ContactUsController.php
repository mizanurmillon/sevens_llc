<?php
namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ContactUsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ContactUs::latest()->get();
            if (! empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('message', function ($data) {
                    $message       = $data->message;
                    $short_message = strlen($message) > 80 ? substr($message, 0, 80) . '...' : $message;
                    return '<p>' . $short_message . '</p>';
                })
                ->addColumn('action', function ($data) {
                    return '
                     <button type="button" data-id="' . $data->id . '" class="view btn btn-primary text-white btn-sm" title="view"> <i class="bi bi-eye"></i></button>

                    <button type="button" class="btn btn-danger btn-sm" title="Delete" onclick="showDeleteConfirm(' . $data->id . ')">
                    <i class="bi bi-trash"></i>
                    </button>';
                })
                ->rawColumns(['message', 'action'])
                ->make();
        }
        return view('backend.layouts.contact-us.index');
    }

    public function destroy($id)
    {
        $data = ContactUs::find($id);
        $data->delete();
        return response()->json([
            'success' => true,
            'message' => 'Contact Us deleted successfully!',
        ]);
    }

    public function show($id)
    {
        $data = ContactUs::find($id);
        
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
}
