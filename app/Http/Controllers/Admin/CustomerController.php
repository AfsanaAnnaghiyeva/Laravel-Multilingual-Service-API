<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Http\Resources\Customer\CustomerResource;


class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $sort= $request->get('sort','id');
        $order=$request->get('order','desc');
        //$page=$request->get('page',1);
        $limit=$request->get('limit',5);
         
        $customers = Customer::select(
            [
            'id',
            'first_name',
            'last_name',
            'email',
            'phone'
            ]
            )->orderBy($sort,$order)->paginate($limit);
          

        return response()->json([
        'success'=>true,
        'message'=>'Ugurlu',
        'data' => [
            'items' => CustomerResource::collection($customers)
        ]
        ], 200);
    }

    public function create(CreateCustomerRequest $request)
    {
      $customer = Customer::create($request->all());

      return response()->json([
        'success'=>true,
        'message'=>'Melumat ugurla yarandi',
        'data'=>  [
            'id'=>$customer->id
        ]
      ],201);
    }
    public function read(int $customer_id)
    {
        $item = Customer::select([
            'id',
            'first_name',
            'last_name',
            'email',
            'phone'
           
        ])->where('id',$customer_id)->first();

        return response()->json([
            'success'=>true,
            'message'=>'Ugurlu',
            'data'=>[
                'item'=>new CustomerResource($item)
            ]
        ],200);
    }

    

    public function update(UpdateCustomerRequest $request,int $customer_id)
    {
        $customer = Customer::where('id',$customer_id);
        $update = $customer->update($request->all());
        $item = $customer->select([

            'id',
            'first_name',
            'last_name',
            'email',
            'phone'

        ])->first();

        if(!$update){
          return response()->json([
            'success'=>false,
            'message'=>'Xeta bash verdi'
          ],400);
        }
         return response()->json([
            'success'=>true,
            'message'=>'Melumat ugurla yenilendi',
            'data'=>[
                'item'=> new CustomerResource($item)
            ]
           ],200);
    }

    public function delete(int $customer_id)
    {
        $action = Customer::where('id',$customer_id)->delete();
         if(!$action){
          return response()->json([
            'success'=>false,
            'message'=>'Xeta bash verdi'
          ],400);
        }
        return response()->json([
            'success'=>true,
            'message'=>'Melumat ugurla silindi'
        ],200);
    }
}
