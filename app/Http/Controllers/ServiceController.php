<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller

{
    public function index(){
        return view('admin.service.add-service',[
            'services'=>Service::all(),
        ]);
    }
    public function saveService(Request $request){
        Service::saveService($request);
        if ($request->ser_id){
            return redirect('/manage/service')->with('message','Info Update successfully');
        }else{
            return redirect('/manage/service')->with('message','Info save successfully');
        }

    }
    public function manageService()
    {
        return view('admin.service.manage-service',[
            'services' => Service::all(),
        ]);
    }
    public function status($id){
        Service::status($id);
        return back()->with('message','status Info update successfully');
    }

    public function serviceDelete(Request $request){
        Service::serviceDelete($request);
        return back()->with('message','Info Delete successfully');
    }
    public function serviceEdit($id){
        return view('admin.service.edit-service',[
            'service'=>Service::find($id),
        ]);
    }

}
