<?php

namespace App\Http\Controllers\Vendor;

use App\BusinessCard;
use App\Classes\VendorSaleAttribution;
use App\Http\Controllers\Controller;
use App\Plan;
use App\Setting;
use App\Theme;
use App\User;
use App\VendorProfile;
use App\VendorSale;
use App\VendorThemeSelection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VendorMarketplaceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'vendor']);
    }

    public function dashboard(): View
    {
        $settings = Setting::where('status', 1)->first();
        $config = DB::table('config')->get();
        $vendor = $this->getOrCreateVendorProfile();
        $assignedPlan = null;

        if (!empty(Auth::user()->plan_id)) {
            $assignedPlan = Plan::where('plan_id', Auth::user()->plan_id)
                ->where('status', 1)
                ->first();
        }

        $selectedThemes = VendorThemeSelection::with('theme')
            ->where('vendor_user_id', Auth::user()->user_id)
            ->where('status', 1)
            ->latest()
            ->get();

        $sales = VendorSale::with(['theme', 'businessCard'])
            ->where('vendor_user_id', Auth::user()->user_id)
            ->latest('sold_at')
            ->get();

        $vendorCards = BusinessCard::with('theme')
            ->where('vendor_user_id', Auth::user()->user_id)
            ->where('card_type', 'vcard')
            ->where('card_status', '!=', 'deleted')
            ->latest()
            ->get();

        $themePerformance = $sales
            ->groupBy('theme_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'theme_name' => optional($first->theme)->theme_name ?? $first->theme_id,
                    'sales_count' => $items->count(),
                    'gross_amount' => $items->sum(fn ($sale) => (float) $sale->gross_amount),
                ];
            })
            ->sortByDesc('sales_count')
            ->values();

        $topSoldTemplate = $themePerformance->first();

        $stats = [
            'selected_theme_count' => $selectedThemes->count(),
            'sold_template_count' => $sales->count(),
            'top_sold_template_name' => $topSoldTemplate['theme_name'] ?? __('No sales yet'),
            'top_sold_template_count' => $topSoldTemplate['sales_count'] ?? 0,
            'gross_sales' => $sales->sum(fn ($sale) => (float) $sale->gross_amount),
            'vendor_card_count' => $vendorCards->count(),
        ];

        return view('vendor.dashboard', compact(
            'settings',
            'config',
            'vendor',
            'selectedThemes',
            'sales',
            'vendorCards',
            'themePerformance',
            'stats',
            'assignedPlan'
        ));
    }

    public function themes(): View
    {
        $settings = Setting::where('status', 1)->first();
        $vendor = $this->getOrCreateVendorProfile();
        $maxSelectable = max((int) ($vendor->theme_limit ?? 0), 0);
        $selectedSelections = VendorThemeSelection::where('vendor_user_id', Auth::user()->user_id)
            ->where('status', 1)
            ->get()
            ->keyBy('theme_id');

        $selectedThemeIds = $selectedSelections->keys()->toArray();

        $themes = Theme::where('theme_description', 'vCard')
            ->where('status', 1)
            ->orderBy('theme_name')
            ->get();

        return view('vendor.pages.themes.index', compact('settings', 'vendor', 'themes', 'selectedThemeIds', 'selectedSelections', 'maxSelectable'));
    }

    public function updateThemes(Request $request): RedirectResponse
    {
        $vendor = $this->getOrCreateVendorProfile();
        $maxSelectable = max((int) ($vendor->theme_limit ?? 0), 0);
        $themeIds = array_values(array_unique(array_filter($request->input('theme_ids', []))));

        if ($maxSelectable === 0) {
            return back()->with('failed', __('Template selection limit has not been assigned yet. Please contact the admin.'));
        }

        $validator = Validator::make(
            ['theme_ids' => $themeIds],
            [
                'theme_ids' => 'array|max:' . $maxSelectable,
                'theme_ids.*' => 'exists:themes,theme_id',
            ]
        );

        if ($validator->fails()) {
            return back()->with('failed', $validator->messages()->first());
        }

        $validThemeIds = Theme::whereIn('theme_id', $themeIds)
            ->where('theme_description', 'vCard')
            ->where('status', 1)
            ->pluck('theme_id')
            ->toArray();

        DB::transaction(function () use ($validThemeIds) {
            VendorThemeSelection::where('vendor_user_id', Auth::user()->user_id)->delete();

            foreach ($validThemeIds as $themeId) {
                $theme = Theme::where('theme_id', $themeId)->first();

                VendorThemeSelection::create([
                    'selection_id' => uniqid('vts_'),
                    'vendor_user_id' => Auth::user()->user_id,
                    'theme_id' => $themeId,
                    'template_price' => (float) ($theme->theme_price ?? 0),
                    'status' => 1,
                ]);
            }
        });

        return redirect()->route('vendor.themes')->with('success', __('Vendor templates updated successfully.'));
    }

    public function cards(): View
    {
        $settings = Setting::where('status', 1)->first();
        $config = DB::table('config')->get();
        $cards = BusinessCard::with('theme')
            ->where('vendor_user_id', Auth::user()->user_id)
            ->where('card_type', 'vcard')
            ->where('card_status', '!=', 'deleted')
            ->latest()
            ->get();

        return view('vendor.pages.cards.index', compact('settings', 'config', 'cards'));
    }

    public function createCard(): RedirectResponse|View
    {
        $settings = Setting::where('status', 1)->first();
        $themes = Theme::join('vendor_theme_selections', 'themes.theme_id', '=', 'vendor_theme_selections.theme_id')
            ->where('vendor_theme_selections.vendor_user_id', Auth::user()->user_id)
            ->where('vendor_theme_selections.status', 1)
            ->where('themes.status', 1)
            ->where('themes.theme_description', 'vCard')
            ->select('themes.*', 'vendor_theme_selections.selection_id')
            ->orderBy('themes.theme_name')
            ->get();

        if ($themes->isEmpty()) {
            return redirect()->route('vendor.themes')->with('failed', __('Please select at least one template before creating a vendor card.'));
        }

        return view('vendor.pages.cards.create', compact('settings', 'themes'));
    }

    public function storeCard(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'theme_id' => 'required|exists:themes,theme_id',
            'card_lang' => 'required',
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'required|string',
            'cover_type' => 'required|string',
            'type' => 'required|string',
            'link' => 'nullable|string|max:255',
            'cover' => 'nullable|string',
            'cover_url' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->with('failed', $validator->messages()->first())->withInput();
        }

        $selection = VendorThemeSelection::where('vendor_user_id', Auth::user()->user_id)
            ->where('theme_id', $request->theme_id)
            ->where('status', 1)
            ->first();

        if (!$selection) {
            return back()->with('failed', __('You can only create vendor cards from your selected templates.'))->withInput();
        }

        $cardId = uniqid();
        $personalizedLink = $request->link ?: $cardId;
        $cardUrl = strtolower(preg_replace('/\s+/', '-', trim($personalizedLink)));
        $cardExists = BusinessCard::where('card_url', $cardUrl)->where('card_status', '!=', 'deleted')->exists();

        if ($cardExists) {
            return back()->with('failed', __('Sorry, the personalized link was already registered.'))->withInput();
        }

        $cover = $request->cover;
        $coverType = in_array($request->cover_type, ['youtube', 'youtube-ap', 'vimeo', 'vimeo-ap', 'photo', 'none'], true)
            ? $request->cover_type
            : 'photo';

        if ($coverType !== 'photo' && $coverType !== 'none' && $request->filled('cover_url')) {
            if (str_starts_with($coverType, 'youtube')) {
                $cover = str_replace(
                    ['https://youtube.com/watch?v=', 'https://www.youtube.com/watch?v=', 'https://youtu.be/', 'https://www.youtu.be/'],
                    '',
                    $request->cover_url
                );
            }

            if (str_starts_with($coverType, 'vimeo')) {
                $cover = str_replace(
                    ['https://vimeo.com/', 'https://www.vimeo.com/', 'https://vimeo.com/album/', 'https://www.vimeo.com/album/'],
                    '',
                    $request->cover_url
                );
            }
        }

        DB::transaction(function () use ($request, $selection, $cardId, $cardUrl, $cover, $coverType) {
            $card = new BusinessCard();
            $card->card_id = $cardId;
            $card->user_id = Auth::user()->user_id;
            $card->vendor_user_id = Auth::user()->user_id;
            $card->type = $request->type;
            $card->theme_id = $request->theme_id;
            $card->vendor_theme_selection_id = $selection->selection_id;
            $card->card_lang = $request->card_lang;
            $card->cover_type = $coverType;
            $card->cover = $cover;
            $card->profile = $request->logo;
            $card->card_url = $cardUrl;
            $card->card_type = 'vcard';
            $card->title = $request->title;
            $card->sub_title = $request->subtitle;
            $card->description = $request->description;
            $card->save();
        });

        return redirect()->route('vendor.cards')->with('success', __('Vendor card created successfully.'));
    }

    public function toggleCardStatus(string $cardId): RedirectResponse
    {
        $card = BusinessCard::where('vendor_user_id', Auth::user()->user_id)
            ->where('card_id', $cardId)
            ->where('card_type', 'vcard')
            ->firstOrFail();

        $card->card_status = $card->card_status === 'activated' ? 'inactive' : 'activated';
        $card->save();

        return redirect()->route('vendor.cards')->with('success', __('Card status updated successfully.'));
    }

    public function deleteCard(string $cardId): RedirectResponse
    {
        BusinessCard::where('vendor_user_id', Auth::user()->user_id)
            ->where('card_id', $cardId)
            ->where('card_type', 'vcard')
            ->update(['card_status' => 'deleted']);

        return redirect()->route('vendor.cards')->with('success', __('Card deleted successfully.'));
    }

    public function sales(): View
    {
        $settings = Setting::where('status', 1)->first();
        $sales = VendorSale::with(['theme', 'businessCard'])
            ->where('vendor_user_id', Auth::user()->user_id)
            ->latest('sold_at')
            ->get();

        return view('vendor.pages.sales.index', compact('settings', 'sales'));
    }

    public function profile(): View
    {
        $settings = Setting::where('status', 1)->first();
        $vendor = $this->getOrCreateVendorProfile();

        return view('vendor.pages.profile.index', compact('settings', 'vendor'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'business_address' => 'nullable|string',
            'about' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->with('failed', $validator->messages()->first())->withInput();
        }

        $vendor = $this->getOrCreateVendorProfile();
        $vendor->update($validator->validated());

        return redirect()->route('vendor.profile')->with('success', __('Vendor profile updated successfully.'));
    }

    private function getOrCreateVendorProfile(): VendorProfile
    {
        return VendorProfile::firstOrCreate(
            ['vendor_user_id' => Auth::user()->user_id],
            [
                'vendor_code' => 'VND-' . Str::upper(Str::random(6)),
                'company_name' => Auth::user()->name,
                'contact_email' => Auth::user()->email,
                'contact_phone' => Auth::user()->mobile_number,
                'commission_rate' => 20,
            ]
        );
    }

    public function publicTemplates(string $vendorCode): View
    {
        $settings = Setting::where('status', 1)->first();
        $vendor = VendorProfile::where('vendor_code', $vendorCode)
            ->where('status', 1)
            ->firstOrFail();

        $templates = VendorThemeSelection::with('theme')
            ->where('vendor_user_id', $vendor->vendor_user_id)
            ->where('status', 1)
            ->latest()
            ->get();

        return view('vendor.pages.public.templates', compact('settings', 'vendor', 'templates'));
    }

    public function startTemplatePurchase(string $selectionId): RedirectResponse
    {
        $selection = VendorThemeSelection::with('theme')
            ->where('selection_id', $selectionId)
            ->where('status', 1)
            ->firstOrFail();

        VendorSaleAttribution::rememberSelection($selection);

        if (Auth::check()) {
            return redirect()->route('user.plans')->with('success', __('Vendor template selected. Complete your plan purchase to credit this vendor.'));
        }

        return redirect()->route('register')->with('success', __('Vendor template selected. Register or log in, then complete your plan purchase.'));
    }
}
