<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
require_once app_path('Helpers/HasPermission.php');

class CategoryController extends Controller
{
    public function index(Request $request){
        if(!hasModulePermission([1,2,3]))
            return redirect()->back();
        $categories = Category::where('status',1)->select('id','name','created_at')->orderBy('created_at' , 'desc')->paginate(10);
        if ($request->ajax()) {
            return view('partials.category_table', compact('categories'))->render();
        }
        return view('admin.category.index', compact('categories'))->render();
    }

    public function store(Request $request){
        try{
            $data = Validator::make($request->all(), [
                'name' => 'required|string|max:100',
                // 'name' => 'required|string|max:255|regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9]+$/',
            ]);
            if ($data->fails()) {
                \Log::warning("category can not be added");
               return response()->json(['success' => false, 'errors'  => $data->errors(), 'message' => 'Please correct the errors below.'], 422);
            }
            Category::create($data->validated());
           return response()->json(['success' => true, 'message' => 'Category Added Successfully' ]);
        }catch(Exception $e){
            \Log::warning("category can not be added as ".$e.getMessage());
        }
    }

    public function edit(Request $request , $id){
        $categories = Category::findOrFail($id);
        return view('admin.category.edit', compact('categories'));
    }

    public function update(Request $request,$id){
        $categories = Category::findOrFail($id);
        $data = $request->validate([
                'name'=> 'required|string|max:255|regex:/^[\p{L}\s\'\.-]+$/u',
        ]);
        $updated = $categories->update($data);

        return redirect()->route('category.categories.index');
    }

    public function destroy(Request $request , $id){
        $category = Category::where('id', $id)->update([
            'status' => 0
        ]);
    }

    public function search(Request $request){
        $query = $request->search;
        $categories = Category::where('status' , 1)->where('name' , 'LIKE' , "%{$query}%")->orderBy('name' , 'asc')->paginate(10);
        if($request->ajax()){
            return view('partials.category_table', compact('categories'))->render();
        }

        return view('admin.category.index', compact('categories'))->render();
    }
}
