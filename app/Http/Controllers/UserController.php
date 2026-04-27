<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller {
    function UserRegistration( Request $request ) {
        try {
            $request->validate( [
                'firstName' => 'required|string|max:50',
                'lastName'  => 'required|string|max:50',
                'email'     => 'required|string|email|max:50|unique:users,email',
                'mobile'    => 'required|string|max:50',
                'password'  => 'required|string|min:3',
            ] );

            User::create( [
                'firstName' => $request->input( 'firstName' ),
                'lastName'  => $request->input( 'lastName' ),
                'email'     => $request->input( 'email' ),
                'mobile'    => $request->input( 'mobile' ),
                'password'  => $request->input( 'password' ),
            ] );

            return response()->json( [
                'status'  => 'success',
                'message' => 'User Registration Successfully',
            ], 200 );

        } catch ( Exception $e ) {
            return response()->json( [
                'status'  => 'failed',
                // 'message' => 'User Registration failed',
                'message' => $e->getMessage(),
            ], 401 );
        }
    }
}
