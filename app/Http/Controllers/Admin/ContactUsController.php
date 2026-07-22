<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactUs;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
require_once app_path('Helpers/HasPermission.php');
require_once app_path('Helpers/UserActivity.php');

class ContactUsController extends Controller
{
    public function index(){
        if(Auth::user()->role === 'subadmin'){
            userActivityLog(Auth::id(), 'SubAdmin visited the contact us list',Auth::id(), null ,'subadmin' , json_encode(['SubAdmin ID'=>Auth::id(),'Viewed at'=>now()->toDateTimeString()]));
        }
        return view('admin.contactUs.index');
    }
    public function list(Request $request){
        if (!auth()->check()) {
            return response()->json(['data' => []]);
        }
        $query = ContactUs::query()->select('id','name', 'email', 'phone','message','created_at');
        return datatables()->of($query)
            ->editColumn('name', function ($row) {
                if (!isset($row->name)) {
                    return '-';
                }
                return hasModulePermission([81])
                    ? $row->name
                    : '-';
            })
            ->editColumn('email', function ($row) {
                if (!isset($row->email)) {
                    return '-';
                }
                return hasModulePermission([82])
                    ? $row->email
                    : maskEmail($row->email);
            })
            ->editColumn('phone', function ($row) {
                if (!isset($row->phone)) {
                    return '-';
                }
                return hasModulePermission([83])
                    ? $row->phone
                    : maskEmail($row->phone);
            })
            ->editColumn('message', function ($row) {
                if (!isset($row->message)) {
                    return '-';
                }
                return hasModulePermission([84])
                    ? $row->message
                    : '-';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d h:i:s') : '';
            })
            ->filter(function ($query) use ($request) {
                if ($search = $request->get('search')['value']) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%")
                        ->orWhere('message', 'LIKE', "%{$search}%")
                        ->orWhere('created_at', 'LIKE', "%{$search}%");
                    });
                }
            })
            ->make(true);
    }
}
