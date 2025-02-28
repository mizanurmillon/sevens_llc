<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class ContactUsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ContactUs::latest()->get();
            if (!empty($request->input('search.value'))) {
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
                    return ' <a href="" type="button" class="btn btn-primary text-white btn-sm" title="Edit">
                              <i class="bi bi-eye"></i>
                              </a> 
                              <button type="button" class="btn btn-danger btn-sm" title="Delete" onclick="showDeleteConfirm(' . $data->id . ')">
                              <i class="bi bi-trash"></i>
                              </button>';
                })
                ->rawColumns(['message', 'action'])
                ->make();
        }
        return view('backend.layouts.contact-us.index');
    }
}
