<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\ValidationException;
use App\Models\User;


class UserController extends Controller
{
    public function getUser()
    {

        // $user = DB::table('users')->get();

        $user = User::get()->first();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched',
            'data' => $user
        ]);
    }
    public function register(Request $request)
    {

        try {


            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8'
            ]);

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()

                ]);
            }

            $user = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'created_at' => now(),
                'updated_at' => now()
            ];

            $insertedID = DB::table('users')->insert($user);

            return response()->json([
                'status' => true,
                'message' => 'User created successfully',
                'data' => $insertedID,

            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Server Error',
                'errors' => $e->getMessage()

            ]);
        }
    }
    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|string|max:255',
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid Username or Email !'
            ]);
        }

        if (!Hash::check($request->password, $user->password)) {

            return response()->json([
                'status' => false,
                'message' => 'Password does not match !'
            ]);
        }

        $token = $user->createToken('ism')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'User Login Successfully.',
            'token' => $token,
            'user' => $user->name
        ]);
    }
    public function logout(Request $request)
    {
        try {
            $user = auth('sanctum')->user();

            // print_r($user); exit;

            if ($user) {
                // Revoke the current token that was used to authenticate the request
                $request->user()->currentAccessToken()->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'User logged out successfully.',
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'User not authenticated.',
            ], 401);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }
    public function product(Request $request)
    {
        try {

            $validate = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'amount' => 'required|numeric|min:0',
                'category' => 'required|string',
                'status' => 'required|in:active,inactive',
                'description' => 'nullable|string',
                'photo_path' => 'nullable|image|max:2048', // max 2MB
            ]);

            if($validate->fails()) {

                return response()->json([
                'status' => false,
                'message' => 'Error',
                'errors' => $validate->errors()
            ]);
            }

            $photoPath = null;

            if ($request->hasFile('photo_path')) {
                $photoPath = $request->file('photo_path')->store('products', 'public');
            }

            $product = [
                'name' => $request->name,
                'amount' => $request->amount,
                'category' => $request->category,
                'status' => $request->status,
                'description' => $request->description,
                'photo_path' => $photoPath,
            ];

            $lastID = DB::table('product')->insertGetId($product);

            return response()->json([
                'status' => true,
                'message' => 'Product created successfully',
                'product' => $product,
            ]);
        } 
        catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Error',
                'errors' => $e->getMessage(),
            ]);
        }
    }
    public function productList() {

        $data = DB::table('product')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched',
            'data' => $data
        ]);
    }
    public function deleteProduct(Request $request, $id) {

        try {
        
        $delete = DB::table('product')->where('id', $id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'dd',
            'data' => $delete
        ]);

        }
        catch(\Exception $e) {

            return response()->json([
            'status' => false,
            'message' => 'Error',
            'data' => $e->getMessage()
        ]);
        }
    }

}
