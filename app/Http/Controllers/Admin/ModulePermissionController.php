<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\User;
use App\Models\ModulePermission;
use Illuminate\Support\Facades\Auth;
require_once app_path('Helpers/UserActivity.php');
use Yajra\DataTables\Facades\DataTables;

class ModulePermissionController extends Controller
{
    public function moduleListIndex($id){
        $subadmin = User::findOrFail($id);
        $modules = Module::all()->groupBy('type');
        $permissions = ModulePermission::where('user_id', $id)
                    ->get()
                    ->keyBy('module_id');

        return view('admin.module_permission.index',compact('subadmin','modules','permissions'));
    }

    public function store(Request $request)
    {
        $anyPermissions = false;
        $moduleIds = [];
        $subadminId = $request->subadminId;
        ModulePermission::where("user_id" , $request->subadminId)->delete();

        foreach ($request->modules ?? [] as $moduleId => $permissions) {
            // if($permissions['permission']== 0){
            //     $anyPermissions = false;
            // }else{
            //     $anyPermissions = true;
            // }
            // $moduleIds[] = $moduleId;
            // echo '<pre>';
            // print_r($permissions);
            // exit;
            if($permissions){
            //     foreach($request->modules as permission)

            ModulePermission::updateOrCreate(
                [
                    'user_id' => $request->subadminId,
                    'module_id' => $moduleId
                ]
            );
            }
        }
        $moduleName = Module::where('id' , $moduleId)->pluck('name');
        userActivityLog(Auth::id(), 'Module Permission assigned to subadmin = '. $subadminId, $subadminId ,null, 'subadmin' ,json_encode(['Permission to = '=>$moduleName]));
        // if(!$anyPermissions){
        //     return redirect()->back()->with('error','All permissions denied of Module: '.implode(',',$moduleIds));
        // }
        return redirect()->back()->with('success','Permissions saved successfully');
    }

    public function show(){
        return;
    }
}
