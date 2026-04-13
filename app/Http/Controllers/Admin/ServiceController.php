<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Service\CreateServiceRequest;
use App\Models\Service;
use App\Models\ServiceEntry;

class ServiceController extends Controller
{

    public function index()
    {
        //return app()->getLocale();
        //eager loading
        $items = Service::select(['id','created_at'])->with ( [
           'entries'  => function ( $query ) {
               return $query -> select(['id','language_id','service_id','title']) -> with([
                'language'=>function($query){
                    return $query->select(['id','key']);
                }
            ]) -> where ( 'language_id' , 1 );
         }
      ] ) -> orderBy ( 'id' , 'desc' ) -> get ();
      return $items->toArray();
 }

    public function create(CreateServiceRequest $request)
    {
        $service=Service::create([]);
        $service_id = $service->id;

        $services = array_map(function($item) use($service_id){ //qlobaldan funksiyanin blokuna
            return [
                'service_id' => $service_id,
                'language_id' => $item['language_id'],
                'title' => $item['title']
            ];
        }, $request->service);

        $entry = ServiceEntry::insert($services);
       
        if ( !$entry ) {

          return response() -> json([
            'success'=>false,
            'message'=>'Ugursuz'
          ],400);
        }
        
        return response()->json([
            'success'=>true,
            'message'=>'Melumat ugurla yarandi'
        ],201);
    }
}
