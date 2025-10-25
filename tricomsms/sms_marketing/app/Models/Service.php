<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model

{
    use HasFactory;
    private static $service, $image,$imageNewName,$directory,$imgUrl;

    public static function saveService($request){
        if ($request->ser_id){
            self::$service = Service::find($request->ser_id);
        }else{
            self::$service =new Service();
        }
        self::$service->service_name = $request->service_name;
        self::$service->description = $request->description;
        self::$service->shot_description = $request->shot_description;
        self::$service->url = $request->url;
        if ($request->file('image')){
            if (self::$service->image){
                if (file_exists(self::$service->image)){
                    unlink(self::$service->image);
                }
            }
            self::$service->image = self::getImageUrl($request);
        }
        self::$service->save();
    }
    private static function getImageUrl($request){
        self::$image = $request->file('image');
        self::$imageNewName=rand().'.'.self::$image->getClientOriginalExtension();
        self::$directory='adminAssets/service-image/';
        self::$imgUrl=self::$directory.self::$imageNewName;
        self::$image->move(self::$directory,self::$imageNewName);
        return self::$imgUrl;
    }

    public static function status($id){
        self::$service =Service::find($id);
        if (self::$service->status == 1){
            self::$service->status = 0;
        }else{
            self::$service->status = 1;
        }
        self::$service->save();
    }

    public static function serviceDelete($request){
        self::$service =Service::find($request->ser_id);
        if (self::$service->image){
            if (file_exists(self::$service->image)){
                unlink(self::$service->image);
            }
        }
        self::$service->delete();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
