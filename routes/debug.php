<?php

use Illuminate\Support\Facades\Route;

// Debug route untuk test login
Route::get('/debug/users', function () {
    $users = \App\Models\User::all();
    return $users->map(function ($user) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'created_at' => $user->created_at,
        ];
    });
})->middleware('web');

Route::get('/debug/test-password', function () {
    $user = \App\Models\User::where('email', 'admin@perpus.local')->first();
    if (!$user) {
        return ['error' => 'User not found'];
    }
    
    return [
        'email' => $user->email,
        'password_hash' => $user->password,
        'test_password_123' => \Illuminate\Support\Facades\Hash::check('password123', $user->password),
    ];
})->middleware('web');
