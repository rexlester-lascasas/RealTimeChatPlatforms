<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{

public function store(  StoreUserRequest $request) :JsonResponse

{
    
 try{

$validatedData = $request->validatedData(); // Hashed password

 $user = User::create($validatedData);



return response()->json([
    'success' => true,
    'message' => 'User Registered Successfully',
    'data' => $user
   
] , 201);






 }catch(\Exception $e){

    return response()->json([
        'success' => false,
        'message' => 'Registration failed.',
        'error' => $e->getMessage()
    ], 500);

 }




}


    
}
