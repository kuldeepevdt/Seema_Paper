<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
  

class AdminController extends Controller
{

    
    public function dashboard()
    {
        return view('admin.dashboard');
    }
    public function basic_table()
    {
        return view('admin.pages.tables.basic-table');
    }
    public function basic_form()
    {
        return view('admin.pages.forms.form');
    }

    public function login()
    {
        return view('admin.login');
    }

    public function role_view()
    {
        $data['roles'] = Role::get();
        return view('admin.pages.role.role_view', $data);
    }
    public function role_create()
    {
        return view('admin.pages.role.role_create');
    }
    public function role_save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3'
        ]);


        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $role = Role::create([
            'name' => $request->name,
            'created_byy' => 'Superadmin'
        ]);

        return redirect()->route('admin.role.view')->with('success', 'Role Added successfully');
    }
    // Show edit role form
    public function role_edit($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.pages.role.role_edit', compact('role'));

        // return view('admin.role.role_edit', compact('role'));
    }

    // Update role
    public function role_update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
        ]);

        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();

        return redirect()->route('admin.role.view')->with('success', 'Role updated successfully!');
    }

    // Delete role
    public function role_delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('admin.role.view')->with('success', 'Role deleted successfully!');
    }



// permisson work 

        public function assignPermission($roleId)
        {
            $role = Role::find($roleId);
            $permissions = Permission::all();

            return view('admin.pages.role.permisson', compact('role','permissions'));
        }

        public function storePermission(Request $request, $roleId)
        {
            $role = Role::find($roleId);
            $role->permissions()->sync($request->permissions);

             return redirect()->route('admin.role.view')->with('success', 'Permission assigned successfully');
        }


//    staff work

        public function createStaff() 
        {
                // $roles = Role::all();
            $roles = Role::where('name', '!=', 'Super Admin')->get(); // Exclude Super Admin
            return view('admin.pages.staff.staff_create', compact('roles'));
        }

         public function staffSave(Request $request)
         {
                // Validate request
                $request->validate([
                     'name' => 'required|string|max:255',
                    'employee_code' => 'nullable|string|max:50|unique:users,employee_code',
                    'email' => 'required|email|unique:users,email',
                    'phone' => 'nullable|string|max:20',
                    'dob' => 'nullable|date',
                    'anniversary_date' => 'nullable|date',
                    'location' => 'nullable|string|max:255',
                    'experience' => 'nullable|integer|min:0',
                    'role_id' => 'required|exists:roles,id',
                    'designation' => 'nullable|string|max:255',
                    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:512', 

                    // 'reporting_manager_id' => 'nullable|exists:users,id',
                ]);

                $imagePath = null;

                // Handle image upload
                if ($request->hasFile('image')) {
                    $imagePath = $request->file('image')->store('users', 'public');
                }

                // Create user
                User::create([
                    'name' => $request->name,
                    'employee_code' => $request->employee_code,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'dob' => $request->dob,
                    'anniversary_date' => $request->anniversary_date,
                    'location' => $request->location,
                    'experience' => $request->experience,
                    'password' => bcrypt($request->password),
                    'role_id' => $request->role_id,
                    'designation' => $request->designation,
                    'image' => $imagePath, // save image path in DB
                ]);
                // dd($request);
// dd($request);
                // Redirect with success message
                return redirect()->route('staff.create')->with('success', 'User created successfully');
            
        }

/// index
                public function index()
                {
                    $staffs = User::all();
                    return view('admin.pages.staff.staff_view', compact('staffs'));
                }

//update edit and delete staff                
// Edit staff form
            public function staffEdit($id)
            {
                $staff = User::findOrFail($id);
                $roles = Role::where('name', '!=', 'Super Admin')->get();

                return view('admin.pages.staff.staff_edit', compact('staff', 'roles'));
            }

            // Update staff
            public function staffUpdate(Request $request, $id)
            {
                $staff = User::findOrFail($id);

                $request->validate([
                    'name' => 'required|string|max:255',
                    'employee_code' => 'nullable|string|max:50|unique:users,employee_code,' . $id,
                    'email' => 'required|email|unique:users,email,' . $id,
                    'phone' => 'nullable|string|max:20',
                    'dob' => 'nullable|date',
                    'anniversary_date' => 'nullable|date',
                    'location' => 'nullable|string|max:255',
                    'experience' => 'nullable|integer|min:0',
                    'role_id' => 'required|exists:roles,id',
                    'designation' => 'nullable|string|max:255',
                    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:512',
                ]);

                // Image upload
                if ($request->hasFile('image')) {
                    if ($staff->image && Storage::disk('public')->exists($staff->image)) {
                        Storage::disk('public')->delete($staff->image);
                    }
                    $staff->image = $request->file('image')->store('users', 'public');
                }

                $staff->update([
                    'name' => $request->name,
                    'employee_code' => $request->employee_code,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'dob' => $request->dob,
                    'anniversary_date' => $request->anniversary_date,
                    'location' => $request->location,
                    'experience' => $request->experience,
                    'role_id' => $request->role_id,
                    'designation' => $request->designation,
                ]);

                return redirect()->route('staff.index')->with('success', 'Staff updated successfully');
            }

            // Delete staff
            public function staffDelete($id)
            {
                $staff = User::findOrFail($id);

                if ($staff->image && Storage::disk('public')->exists($staff->image)) {
                    Storage::disk('public')->delete($staff->image);
                }

                $staff->delete();

                return redirect()->route('staff.index')->with('success', 'Staff deleted successfully');
            }


}
