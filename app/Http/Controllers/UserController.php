<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function register(Request $request)
    {
        try {
            $fields = $request->validate([
                'name' => 'required|string|unique:users,name',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string'
            ]);

            $fields['password'] = bcrypt($fields['password']);

            User::create($fields);

            return response('<p class="text-green-600">User created successfully</p>', 201);
        } catch (ValidationException $e) {

            $html = '<ul class="text-red-600 list-disc pl-5">';
            foreach ($e->errors() as $fieldErrors) {
                foreach ($fieldErrors as $error) {
                    $html .= "<li>{$error}</li>";
                }
            }
            $html .= '</ul>';

            return response($html, 422);
        } catch (Exception $e) {

            return response(
                '<p class="text-red-600">User registration failed</p>',
                500
            );
        }
    }

    public function login(Request $request)
    {
        try {
            $fields = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            $user = User::where('email', $fields['email'])->first();

            if (!$user || !auth()->guard()->attempt($fields)) {
                return response('<p style="color: red;">Login failed</p>', 401);
            }

            auth()->guard()->login($user);
            return redirect('/');
        } catch (Exception $e) {
            return response(
                '<p style="color: red;">Login failed</p>',
                500
            );
        }
    }

    public function logout()
    {
        auth()->guard()->logout();
        return redirect('/');
    }
}
