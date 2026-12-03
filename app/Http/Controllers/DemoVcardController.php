<?php

namespace App\Http\Controllers;

use App\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DemoVcardController extends Controller
{
    private function demoTheme()
    {
        return Theme::where('theme_id', '588969111127')
            ->where('theme_description', 'vCard')
            ->where('status', 1)
            ->firstOrFail();
    }

    private function applyDemoTheme(?array $demo): ?array
    {
        if ($demo === null) {
            return null;
        }

        $theme = $this->demoTheme();
        $demo['theme'] = [
            'theme_id' => $theme->theme_id,
            'theme_name' => $theme->theme_name,
            'theme_thumbnail' => $theme->theme_thumbnail,
        ];
        $demo['color'] = '#f97316';

        return $demo;
    }

    public function create(Request $request)
    {
        $demo = $this->applyDemoTheme($request->session()->get('demo_vcard'));
        $config = DB::table('config')->get();
        $settings = \App\Setting::where('status', 1)->first();
        $demoTheme = $this->demoTheme();

        return view('website.demo-vcard', compact('demo', 'config', 'settings', 'demoTheme'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:80',
            'job_title' => 'nullable|string|max:100',
            'company' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:120',
            'website' => 'nullable|url|max:200',
            'bio' => 'nullable|string|max:300',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $demo = $validator->validated();
        $demo['color'] = '#f97316';
        $selectedTheme = $this->demoTheme();
        $demo['theme'] = $selectedTheme ? [
            'theme_id' => $selectedTheme->theme_id,
            'theme_name' => $selectedTheme->theme_name,
            'theme_thumbnail' => $selectedTheme->theme_thumbnail,
        ] : null;

        $request->session()->put('demo_vcard', $demo);

        return redirect()->route('demo.vcard.preview');
    }

    public function preview(Request $request)
    {
        $demo = $this->applyDemoTheme($request->session()->get('demo_vcard'));

        if (!$demo) {
            return redirect()->route('demo.vcard');
        }

        $config = DB::table('config')->get();
        $settings = \App\Setting::where('status', 1)->first();
        $demoTheme = $this->demoTheme();

        return view('website.demo-vcard', compact('demo', 'config', 'settings', 'demoTheme'));
    }
}
