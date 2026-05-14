<?php

namespace App\Http\Controllers;

use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::orderBy('id', 'desc')->get();
        return view('backend.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'username' => ['required', 'max:100'],
            'email' => ['required', 'max:150'],
            'password' => ['required', 'min:8'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $admin = new Admin();
        $admin->name = $request->name;
        $admin->username = $request->username;
        $admin->email = $request->email;
        $admin->password = $request->password;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $book->publisher = $request->publisher;
        $admin->save();

        return redirect()
            ->route('admins.index')
            ->with('success', 'Succes add admin data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(admin $admin)
    {
        return view('backend.admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, admin $admin)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'username' => ['required', 'max:100'],
            'email' => ['required', 'max:150'],
            'password' => ['required', 'min:8'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $admin->name = $request->name;
        $admin->username = $request->username;
        $admin->email = $request->email;
        $admin->email = $request->email;
        $admin->password = $request->password;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $author->publisher = $request->publisher;
        $admin->save();

        return redirect()
            ->route('admins.index')
            ->with('success', 'Succes edit admin data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(admin $admin)
    {
        $admin->delete();

        return back()->with('success', 'Success to delete.');
    }
}
