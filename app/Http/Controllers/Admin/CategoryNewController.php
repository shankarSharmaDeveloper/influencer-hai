<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
require_once app_path('Helpers/HasPermission.php');
require_once app_path('Helpers/UserActivity.php');
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class CategoryNewController extends Controller
{
    public function index()
    {
        if(!hasModulePermission([1,2,3]))
            return redirect()->back();
        if(Auth::user()->role === 'subadmin'){
            userActivityLog(Auth::id(), 'SubAdmin visited the category list',Auth::id(), null ,'subadmin' , json_encode(['SubAdmin ID'=>Auth::id(),'Viewed at'=>now()->toDateTimeString()]));
        }
        return view('admin.categories_new.index');
    }

    public function list(Request $request)
    {
        $data = Category::query()->where('status',1);
        if($request->name){
            $data->where('name','like','%'.$request->name.'%');
        }
        if($request->status != ''){
            $data->where('status',$request->status);
        }
        if($request->date){
            $data->whereDate('created_at',$request->date);
        }
        if(Auth::user()->role === 'subadmin'){
            $filters = collect([
                'name' => $request->name,
                'status' => $request->status,
                'date' => $request->date,
            ])->filter(function ($value, $key) {
                // remove null, empty, and apply custom conditions
                if (is_null($value) || $value === '') {
                    return false;
                }
                return true;
            })
            ->toArray();
            userActivityLog(Auth::id(), 'SubAdmin Searched for a Category',Auth::id(), null ,'subadmin' , json_encode(['SubAdmin ID'=>Auth::id(),'Keyword Searched'=>$filters]));
        }
        return DataTables::eloquent($data)
            // ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
            })
            ->orderColumn('created_at', function ($query, $order) {
                $query->orderBy('created_at', $order);
            })
            // ->editColumn('status', function ($row) {
            //     $checked = $row->status ? 'checked' : '';
            //     $title = $row->status ? 'Active (Click to deactivate)' : 'Inactive (Click to activate)';
            //     return '
            //     <div class="form-check form-switch">
            //         <input class="form-check-input toggle-status"
            //             type="checkbox"
            //             data-id="'.$row->id.'"
            //             '.$checked.'
            //             title="'.$title.'">
            //     </div>';
            // })
            ->addColumn('action', function($row){

                // $editButton = '';
                // if(hasModulePermission([2])){
                //     $editButton = '<a href="'.route('categorynew.edit',$row->id).'" class="btn btn-sm btn-primary">Edit</a>';
                // }
                $deleteButton = '';
                if(hasModulePermission([3])){
                    $deleteButton = '<button class="btn btn-sm btn-danger deleteBtn" data-id="'.$row->id.'">Delete</button>';
                }else{
                    $deleteButton = '-';
                }

                return $deleteButton;


            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function status($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status ? 0 : 1;
        $category->save();
        return response()->json(['success' => true,'status' => $category->status]);
    }

    public function create()
    {
        if(!hasModulePermission([1]))
            return redirect()->back();
        return view('admin.categories_new.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:category,name'
        ]);
        $categoryCreated = Category::create([
            'name'=>$request->name,
            'status'=>1
        ]);
        if($categoryCreated){
            userActivityLog(Auth::id(), 'Category Added by '.Auth::id() ,null, null ,null, json_encode(['Value'=>$categoryCreated->name]));
        }
        return redirect()->route('categorynew.index')->with('success','Category added successfully');
    }

    // public function edit($id)
    // {
    //     if(!hasModulePermission([2]))
    //         return redirect()->back();
    //     $category = Category::findOrFail($id);
    //     return view('admin.categories_new.edit',compact('category'));
    // }

    public function update(Request $request,$id)
    {
        $request->validate([
        'name' => 'required|min:2|max:100|unique:category,name,'.$id
        ]);
        $category = Category::findOrFail($id);
        $category->update(['name'=>$request->name]);

        return redirect()->route('categorynew.index')->with('success','Category updated successfully');
    }

    public function delete($id)
    {
        if(!hasModulePermission([3]))
            return redirect()->back();
        $category = Category::findOrFail($id);
        $category->status = 0;
        $category->save();
        if($category){
            userActivityLog(Auth::id(), 'Category Deleted by '.Auth::id() ,null, null ,null, json_encode(['Deleted'=>$category->id,'value'=>$category->name]));
        }
        return response()->json(['success' => true]);
    }
}







