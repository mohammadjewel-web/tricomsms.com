<?php

namespace App\Http\Controllers;

use App\Models\ServiceTwo;
use Illuminate\Http\Request;

class ServiceTwoController extends Controller
{
    public function indexTwo(){
        return view('admin.servicetwo.add-service',[
            'services'=>ServiceTwo::all(),
        ]);
    }
    public function saveServiceTwo(Request $request){
        ServiceTwo::saveService($request);
        if ($request->ser_id){
            return redirect('/manage/service/two')->with('message','Info Update successfully');
        }else{
            return redirect('/manage/service/two')->with('message','Info save successfully');
        }

    }
    public function manageServiceTwo()
    {
        return view('admin.servicetwo.manage-service',[
            'services' => ServiceTwo::all(),
        ]);
    }
    public function statusTwo($id){
        ServiceTwo::status($id);
        return back()->with('message','status Info update successfully');
    }

    public function serviceDeleteTwo(Request $request){
        ServiceTwo::serviceDelete($request);
        return back()->with('message','Info Delete successfully');
    }
    public function serviceEditTwo($id){
        return view('admin.servicetwo.edit-service',[
            'service'=>ServiceTwo::find($id),
        ]);
    }

}
