<?php

namespace App\Http\Controllers\Admin;

use App\Plan;
use App\User;
use App\Setting;
use App\VendorProfile;
use App\Classes\CreateUser;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    // All Users
    public function users(Request $request)
    {
        if ($request->ajax()) {
            $plans = Plan::where('status', 1)->pluck('plan_name', 'plan_id');
            $data = User::where('id', '!=', '1')
                ->where('role_id', 2); // ONLY USERS

            return DataTables::of($data)
                ->addIndexColumn('id')
                ->addColumn('role', function ($row) {
                    return $row->role_label;
                })
                ->addColumn('name', function ($row) {
                    $viewUrl = route('admin.view.user', $row->user_id);
                    return '<a href="' . $viewUrl . '">' . $row->name . '</a>';
                })
                ->addColumn('email', function ($row) {
                    return $row->email;
                })
                ->addColumn('plan', function ($row) use ($plans) {
                    if (empty($row->plan_id)) {
                        return '-';
                    }

                    return $plans[$row->plan_id] ?? $row->plan_id;
                })
                ->addColumn('created_at', function ($row) {
                    return formatDateForUser($row->created_at);
                })
                ->orderColumn('created_at', function ($query, $order) {
                    $query->orderBy('created_at', $order);
                })
              ->addColumn('status', function ($row) {

    return $row->status == 1
    ? '<span class="badge bg-green text-white">Activated</span>'
    : '<span class="badge bg-red text-white">Deactivated</span>';

})
->addColumn('action', function ($row) {

    $editUrl = route('admin.edit.user', $row->user_id);

    $status = $row->status;

    $activateDeactivate = $status == 0 ? 'Activate' : 'Deactivate';

    return '
        <div class="dropdown text-end">
            <button class="btn small-btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">
                Actions
            </button>
            <div class="dropdown-menu">

                <a class="dropdown-item" href="' . $editUrl . '">
                    Edit
                </a>

                <a class="dropdown-item" href="' . route('admin.update.user.status', ['id' => $row->user_id]) . '">
                    ' . $activateDeactivate . '
                </a>

                <a class="dropdown-item" href="#" onclick="deleteUser(\'' . $row->user_id . '\'); return false;">
                    Delete
                </a>

            </div>
        </div>';
})
                ->rawColumns(['name', 'plan', 'status', 'action'])
                ->make(true);
        }

        $settings = Setting::where('status', 1)->first();
        $config = DB::table('config')->get();
        $pageTitle = __('Users');
        $createButtonLabel = __('Create User');
        $ajaxRoute = route('admin.users');
        $createRoute = route('admin.create.user');

        return view('admin.pages.users.index', compact('settings', 'config', 'pageTitle', 'createButtonLabel', 'ajaxRoute', 'createRoute'));
    }

    // All Vendors
    public function vendors(Request $request)
    {
        if ($request->ajax()) {
            $plans = Plan::where('status', 1)->orderBy('plan_name')->get(['plan_id', 'plan_name', 'no_of_vcards']);

            $data = User::with('vendorProfile')
                ->where('id', '!=', '1')
                ->where('role_id', '=', '3')
                ->whereHas('vendorProfile', function ($query) {
                    $query->whereNotNull('vendor_code')
                        ->where('vendor_code', '!=', '');
                });

            return DataTables::of($data)
                ->addIndexColumn('id')
                ->addColumn('role', function ($row) {
                    return __('Vendor');
                })
                ->addColumn('vendor_id', function ($row) {
                    return optional($row->vendorProfile)->vendor_code ?? '-';
                })
                ->addColumn('name', function ($row) {
                    $viewUrl = route('admin.view.user', $row->user_id);
                    return '<a href="' . $viewUrl . '">' . $row->name . '</a>';
                })
                ->addColumn('email', function ($row) {
                    return $row->email;
                })
                ->addColumn('created_at', function ($row) {
                    return formatDateForUser($row->created_at);
                })
                ->orderColumn('created_at', function ($query, $order) {
                    $query->orderBy('created_at', $order);
                })
                ->addColumn('plan', function ($row) use ($plans) {
                    $options = '<option value="">' . __('Select plan') . '</option>';

                    foreach ($plans as $plan) {
                        $selected = $row->plan_id === $plan->plan_id ? 'selected' : '';
                        $options .= '<option value="' . e($plan->plan_id) . '" ' . $selected . '>' . e(__($plan->plan_name)) . '</option>';
                    }

                    return '
                        <select class="form-select form-select-sm vendor-plan-select"
                            data-user-id="' . e($row->user_id) . '"
                            data-update-url="' . route('admin.update.vendor.plan') . '">
                            ' . $options . '
                        </select>';
                })
                ->addColumn('theme_limit', function ($row) {
                    $themeLimit = optional($row->vendorProfile)->theme_limit ?? 0;

                    return '
                        <form method="POST" action="' . route('admin.update.vendor.plan') . '" class="d-flex gap-2 align-items-center vendor-theme-limit-form">
                            ' . csrf_field() . '
                            <input type="hidden" name="user_id" value="' . e($row->user_id) . '">
                            <input type="hidden" name="plan_id" value="' . e($row->plan_id) . '">
                            <input type="number" min="0" name="theme_limit" value="' . e($themeLimit) . '" class="form-control form-control-sm" style="max-width: 90px;">
                            <button type="submit" class="btn btn-sm btn-primary">' . __('Save') . '</button>
                        </form>';
                })

                ->addColumn('sold_themes', function ($row) {

    $count = \App\VendorSale::where('vendor_user_id', $row->user_id)->count();

    return $count;

})

               ->addColumn('status', function ($row) {

                $status = optional($row->vendorProfile)->status ?? 0;

                return $status == 0
                ? '<span class="badge bg-red text-white">Deactivated</span>'
                : '<span class="badge bg-green text-white">Activated</span>';
                })
->addColumn('action', function ($row) {

    $editUrl = route('admin.edit.user', $row->user_id);

    $status = optional($row->vendorProfile)->status ?? 0;

    $activateDeactivate = $status == 0 ? 'Activate' : 'Deactivate';
    $activateDeactivateFunction = $status == 0 ? 'activateVendor' : 'deactivateVendor';

    return '
        <div class="dropdown text-end">
            <button class="btn small-btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">
                Actions
            </button>
            <div class="dropdown-menu">

                <a class="dropdown-item" href="' . $editUrl . '">
                    Edit
                </a>

                <a class="dropdown-item" href="#" onclick="' . $activateDeactivateFunction . '(\'' . $row->user_id . '\'); return false;">
                    ' . $activateDeactivate . '
                </a>

                <a class="dropdown-item" href="#" onclick="deleteUser(\'' . $row->user_id . '\'); return false;">
                    Delete
                </a>

            </div>
        </div>';
})
->rawColumns(['name', 'plan', 'theme_limit', 'sold_themes', 'status', 'action'])->make(true);
        }

        $settings = Setting::where('status', 1)->first();
        $config = DB::table('config')->get();
        $pageTitle = __('Vendors');
        $createButtonLabel = __('Create Vendor');
        $ajaxRoute = route('admin.vendors');
        $createRoute = route('admin.create.user');
        $isVendorsPage = true;

        return view('admin.pages.users.index', compact('settings', 'config', 'pageTitle', 'createButtonLabel', 'ajaxRoute', 'createRoute', 'isVendorsPage'));
    }

    public function updateVendorPlan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,user_id',
            'plan_id' => 'nullable|exists:plans,plan_id',
            'theme_limit' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.vendors')->with('failed', $validator->messages()->first());
        }

        $vendor = User::where('user_id', $request->input('user_id'))
            ->where('role_id', 3)
            ->first();

        if (!$vendor || !$vendor->vendorProfile || empty($vendor->vendorProfile->vendor_code)) {
            return redirect()->route('admin.vendors')->with('failed', __('Vendor not found.'));
        }

        $planId = $request->input('plan_id');
        if (!empty($planId)) {
            $plan = Plan::where('plan_id', $planId)
                ->where('status', 1)
                ->first();

            if (!$plan) {
                return redirect()->route('admin.vendors')->with('failed', __('Selected plan not found.'));
            }

            $vendor->plan_id = $plan->plan_id;
            $vendor->plan_details = $plan->toJson();
            $vendor->save();
        }

        $vendorProfile = $vendor->vendorProfile;
       if ($request->filled('theme_limit')) {

    $totalThemes = DB::table('themes')->count();
    $enteredLimit = (int) $request->input('theme_limit');

    if ($enteredLimit > $totalThemes) {
        return redirect()->route('admin.vendors')
            ->with('failed', 'Limit cannot exceed total templates (' . $totalThemes . ')');
    }

    $vendorProfile->theme_limit = $enteredLimit;
    $vendorProfile->save();

    return redirect()->route('admin.vendors')->with('success', __('Vendor theme limit updated successfully.'));
}
        return redirect()->route('admin.vendors')->with('success', __('Vendor plan updated successfully.'));
    }

    // Create User
    public function createUser()
    {
        // Queries
        $config = DB::table('config')->get();
        $settings = Setting::where('status', 1)->first();

        return view('admin.pages.users.create', compact('settings', 'config'));
    }

    // Save User
    public function saveUser(Request $request)
    {
        // Queries
        $emailExists = User::where('email', $request->email)->count();

        if ($emailExists != 1) {
            // Save
            $user = new CreateUser;
            $user->create($request);

            // Check result
            if ($user == true) {
                return redirect()->route('admin.create.user')->with('success', trans('Created!'));
            } else {
                return redirect()->route('admin.create.user')->with('failed', trans('There is an error in the create.'));
            }
        } else {
            return redirect()->route('admin.create.user')->with('failed', trans('This email address already registered. Try to another email address.'));
        }
    }

    // View User
    public function viewUser(Request $request, $id)
    {
        // Queries
        $user_details = User::where('user_id', $id)->first();

        if ($user_details == null) {
            return redirect()->route('admin.users')->with('failed', trans('Not Found!'));
        } else {
            $settings = Setting::where('status', 1)->first();

            return view('admin.pages.users.view', compact('user_details', 'settings'));
        }
    }

    // Edit User
    public function editUser(Request $request, $id)
    {
        // Queries
        $user_details = User::where('user_id', $id)->first();
        $settings = Setting::where('status', 1)->first();

        if ($user_details == null) {
            return redirect()->route('admin.users')->with('failed', trans('Not Found!'));
        } else {
            return view('admin.pages.users.edit', compact('user_details', 'settings'));
        }
    }

    // Update User
    public function updateUser(Request $request)
    {
        // Queries
        $emailExists = User::where('email', $request->email)->count();
        $user_details = User::where('user_id', $request->user_id)->first();

        if ($emailExists != 1 || $request->email == $user_details->email) {

            if ($request->password == null) {
                // Validate
                $validator = Validator::make($request->all(), [
                    'user_id' => 'required',
                    'role' => 'required',
                    'name' => 'required',
                    'email' => 'required'
                ]);

                if ($validator->fails()) {
                    return back()->with('failed', $validator->messages()->all()[0])->withInput();
                }

                // Update
                User::where('user_id', $request->user_id)->update([
                    'role_id' => $request->role,
                    'name' => $request->name,
                    'email' => $request->email
                ]);
            } else {
                // Validate
                $validator = Validator::make($request->all(), [
                    'user_id' => 'required',
                    'role' => 'required',
                    'name' => 'required',
                    'email' => 'required',
                    'password' => 'required'
                ]);

                if ($validator->fails()) {
                    return back()->with('failed', $validator->messages()->all()[0])->withInput();
                }

                // Update
                User::where('user_id', $request->user_id)->update([
                    'role_id' => $request->role,
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password)
                ]);
            }

            // List of permissions to check
            $fields = [
                'themes', 'plans', 'customers', 'payment_methods', 'coupons', 'transactions',
                'pages', 'blogs', 'users', 'custom_domain', 'backup', 'general_settings', 'translations',
                'marketing', 'sitemap', 'invoice_tax', 'maintenance_mode', 'demo_mode', 'software_update',
                'nfc_card_design', 'nfc_card_orders', 'nfc_card_order_transactions', 'nfc_card_key_generations', 'referral_system', 'email_templates', 'plugins'
            ];

            // Initialize an empty array for permissions
            $permissions = [];

            // Loop through each field and set the corresponding value in the permissions array
            foreach ($fields as $field) {
                // Check if the field exists in the request and handle its value
                $permissions[$field] = $request->has($field) && $request->$field === 'on' ? 1 : 0;
            }

            // Convert the permissions array to a JSON string
            $permissionsJson = json_encode($permissions);

            // Update
            User::where('user_id', $request->user_id)->update([
                'permissions' => $permissionsJson
            ]);

            return redirect()->route('admin.edit.user', $request->user_id)->with('success', trans('Updated!'));
        } else {
            return redirect()->route('admin.edit.user', $request->user_id)->with('failed', trans('This email address already registered. Try to another email address.'));
        }
    }

    // Update user status
    public function updateUserStatus(Request $request)
    {
        // Queries
        $user_details = User::where('user_id', $request->query('id'))->first();

        if ($user_details->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }

        // Update
        User::where('user_id', $request->query('id'))->update(['status' => $status]);

        return redirect()->route('admin.users')->with('success', trans('Updated!'));
    }

    // Delete User
    public function deleteUser(Request $request)
    {
        // Delete
        User::where('user_id', $request->query('id'))->delete();

        return redirect()->route('admin.users')->with('success', trans('Removed!'));
    }

    // Login As User
    public function authAsUser(Request $request, $id)
    {
        // Queries
        $user_details = User::where('user_id', $id)->where('status', 1)->first();

        if (isset($user_details)) {
            // Login
            Auth::loginUsingId($user_details->id);

            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('admin.users')->with('failed', trans('Unable to find user account!'));
        }
    }

    public function activateVendor(Request $request)
{
    \App\VendorProfile::where('vendor_user_id', $request->query('id'))
        ->update(['status' => 1]);

    return redirect()->route('admin.vendors')->with('success', 'Vendor Activated');
}

public function deactivateVendor(Request $request)
{
    \App\VendorProfile::where('vendor_user_id', $request->query('id'))
        ->update(['status' => 0]);

    return redirect()->route('admin.vendors')->with('success', 'Vendor Deactivated');
}
}
