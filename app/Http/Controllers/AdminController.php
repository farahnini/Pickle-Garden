<?php

namespace App\Http\Controllers;

use App\CourtRates;
use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Member;
use App\Models\MembershipTier;
use App\Models\OperatingHour;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\SpecialRate;
use App\Models\User;
use App\Rules\Captcha;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    private const ADMIN_ROLES = ['super_admin', 'admin', 'staff'];

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'captcha' => ['required', new Captcha],
        ]);

        $user = User::where('name', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        // Members have accounts too; only staff roles may enter the admin.
        if ($user && Hash::check($credentials['password'], $user->password) && in_array($user->role, self::ADMIN_ROLES, true)) {
            $request->session()->regenerate();
            $request->session()->put('admin_id', $user->id);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Invalid username or password.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_id');

        return redirect()->route('admin.login');
    }

    private function guard()
    {
        // Logged-out visitors go to the login page instead of a bare 403 error.
        if (! session('admin_id') || ! User::whereKey(session('admin_id'))->whereIn('role', self::ADMIN_ROLES)->exists()) {
            throw new HttpResponseException(redirect()->route('admin.login'));
        }
    }

    public function dashboard()
    {
        $this->guard();

        return view('admin.dashboard', [
            'pendingMembers' => Member::where('status', 'pending')->count(),
            'recentMembers' => Member::with('tier')->latest()->take(6)->get(),
            'upcomingEvents' => Event::where('status', 'published')->upcoming()->get()
                ->sortBy(fn ($event) => $event->nextDate()?->timestamp ?? PHP_INT_MAX)->take(4),
            'activePromos' => Promotion::where('active', true)->take(4)->get(),
            'operatingHours' => OperatingHour::orderBy('id', 'asc')->get(),
            'stats' => [
                'members' => Member::count(),
                'events' => Event::where('status', 'published')->count(),
                'promotions' => Promotion::where('active', true)->count(),
                'gallery' => GalleryItem::count(),
            ],
        ]);
    }

    public function members(Request $request)
    {
        $this->guard();

        $query = Member::with('tier');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('member_no', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('tier_id')) {
            $query->where('tier_id', $request->input('tier_id'));
        }

        $members = $query->latest()->get();
        $tiers = MembershipTier::where('is_active', true)->orderBy('display_order', 'asc')->get();

        return view('admin.members', compact('members', 'tiers'));
    }

    public function storeMember(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email',
            'phone' => 'required|string|max:50',
            'tier_id' => 'nullable|integer|exists:membership_tiers,id',
            'skill_level' => 'required|in:beginner,intermediate,advanced',
            'status' => 'required|in:active,pending',
            'notes' => 'nullable|string|max:1000',
            'consent' => 'accepted',
        ], [
            'consent.accepted' => 'Please confirm the member has agreed to the terms and PDPA notice.',
        ]);

        $nextId = (Member::max('id') ?? 0) + 1;

        Member::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'tier_id' => $data['tier_id'] ?? null,
            'skill_level' => $data['skill_level'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'member_no' => 'PG-'.now()->format('Y').'-'.str_pad($nextId, 4, '0', STR_PAD_LEFT),
            'preferred_times' => [],
            'join_date' => now()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'consent_waiver' => true,
            'consent_pdpa' => true,
        ]);

        return redirect()->route('admin.members')->with('success', $data['name'].' has been registered as a member.');
    }

    public function updateMemberStatus(Request $request, $id)
    {
        $this->guard();

        $data = $request->validate([
            'status' => 'required|in:active,pending,expired,suspended',
        ]);

        $member = Member::findOrFail($id);
        $member->update(['status' => $data['status']]);

        return redirect()->back()->with('success', $member->name.' is now '.$data['status'].'.');
    }

    public function events()
    {
        $this->guard();
        $events = Event::orderBy('event_date', 'desc')->get();
        // ?edit={id} fills the form with that event instead of a blank one.
        $editing = request('edit') ? Event::find(request('edit')) : null;

        return view('admin.events', compact('events', 'editing'));
    }

    public function promotions()
    {
        $this->guard();
        $promotions = Promotion::orderBy('display_order', 'asc')->orderBy('created_at', 'desc')->get();
        $editing = request('edit') ? Promotion::find(request('edit')) : null;

        return view('admin.promotions', compact('promotions', 'editing'));
    }

    public function gallery()
    {
        $this->guard();
        $galleryItems = GalleryItem::orderBy('display_order', 'asc')->orderBy('created_at', 'desc')->get();

        return view('admin.gallery', compact('galleryItems'));
    }

    public function hours()
    {
        $this->guard();
        // One schedule per facility (courts, café), each listing its own week.
        $facilities = Facility::whereHas('operatingHours')
            ->with(['operatingHours' => fn ($q) => $q->orderBy('id')])
            ->orderBy('id')
            ->get();

        return view('admin.hours', [
            'facilities' => $facilities,
            'announcement' => Setting::get('announcement_banner_text'),
            'announcementOn' => Setting::get('announcement_banner_enabled') === 'true',
        ]);
    }

    public function updateAnnouncement(Request $request)
    {
        $this->guard();

        $data = $request->validate(['announcement' => 'nullable|string|max:200']);

        Setting::set('announcement_banner_text', $data['announcement'] ?? '', 'announcement');
        Setting::set('announcement_banner_enabled', $request->boolean('enabled') ? 'true' : 'false', 'announcement');

        return redirect()->route('admin.hours')->with('success', 'Website notice saved.');
    }

    public function exportMembers()
    {
        $this->guard();

        // A leading =, +, - or @ would run as a formula when the file is opened in a spreadsheet.
        $safe = fn ($value) => preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'".$value : (string) $value;

        return response()->streamDownload(function () use ($safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Member no.', 'Name', 'Email', 'Phone', 'Tier', 'Status', 'Joined'], escape: '');
            foreach (Member::with('tier')->orderBy('id')->lazy() as $member) {
                fputcsv($out, array_map($safe, [
                    $member->member_no,
                    $member->name,
                    $member->email,
                    $member->phone,
                    $member->tier?->name,
                    $member->status,
                    ($member->join_date ?? $member->created_at)?->toDateString(),
                ]), escape: '');
            }
            fclose($out);
        }, 'pickle-garden-members-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function storePromotion(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        Promotion::create($data);

        return redirect()->route('admin.promotions')->with('success', 'Promotion added successfully.');
    }

    public function updatePromotion(Request $request, $id)
    {
        $this->guard();
        $promotion = Promotion::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // No new file means the current banner stays.
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $promotion->update($data);

        return redirect()->route('admin.promotions')->with('success', 'Promotion updated.');
    }

    public function destroyPromotion($id)
    {
        $this->guard();
        Promotion::destroy($id);

        return redirect()->route('admin.promotions')->with('success', 'Promotion removed.');
    }

    public function storeEvent(Request $request)
    {
        $this->guard();

        $event = $this->eventData($request) + ['status' => 'published', 'active' => true];
        Event::create($event);

        return redirect()->route('admin.events')->with('success', '"'.$event['title'].'" is now published.');
    }

    public function updateEvent(Request $request, $id)
    {
        $this->guard();

        // Status is left alone, so editing a hidden event does not publish it.
        $event = Event::findOrFail($id);
        $event->update($this->eventData($request));

        return redirect()->route('admin.events')->with('success', '"'.$event->title.'" updated.');
    }

    /** Validate the event form and turn it into model attributes. */
    private function eventData(Request $request): array
    {
        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedule_type' => 'required|in:once,weekly,monthly,custom',
            'event_date' => 'required_if:schedule_type,once|nullable|date',
            'recurrence_days' => 'required_if:schedule_type,weekly|array',
            'recurrence_days.*' => 'in:'.implode(',', $weekdays),
            'custom_dates' => 'required_if:schedule_type,custom|array',
            'custom_dates.*' => 'nullable|date',
            'starts_on' => 'required_if:schedule_type,monthly|nullable|date',
            'ends_on' => 'nullable|date|after_or_equal:starts_on',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'nullable|string|max:255',
            'audience' => 'required|in:all,kids,adults,ladies,beginners',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'event_date.required_if' => 'Pick the date for a one-off event.',
            'recurrence_days.required_if' => 'Pick at least one day for a weekly event.',
            'end_time.after' => 'The end time must be after the start time.',
            'custom_dates.required_if' => 'Add at least one date for a custom event.',
            'starts_on.required_if' => 'Pick the first date for a monthly event.',
        ]);

        $type = $data['schedule_type'];
        $weekly = $type === 'weekly';

        $dates = [];
        if ($type === 'custom') {
            $dates = collect($data['custom_dates'])->filter()
                ->map(fn ($date) => Carbon::parse($date)->toDateString())
                ->unique()->sort()->values()->all();

            if (! $dates) {
                throw ValidationException::withMessages(['custom_dates' => 'Add at least one date for a custom event.']);
            }
        }

        $firstDay = match ($type) {
            'once' => $data['event_date'],
            'custom' => $dates[0],
            default => $data['starts_on'] ?? now()->toDateString(),
        };

        // "until" is what hides a repeating event once it is over.
        $rule = match ($type) {
            'once' => null,
            'custom' => ['freq' => 'custom', 'dates' => $dates, 'until' => end($dates)],
            default => ['freq' => $type, 'until' => $data['ends_on'] ?? null],
        };

        $event = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'location' => $data['location'] ?? null,
            'audience' => $data['audience'],
            'is_recurring' => $type !== 'once',
            // Keep the days in calendar order, whatever order they were ticked in.
            'recurrence_days' => $weekly ? array_values(array_intersect($weekdays, $data['recurrence_days'])) : null,
            'recurrence_rule' => $rule,
            'event_date' => $firstDay.' '.$data['start_time'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $event['image'] = $this->storeImage($request->file('image'));
        }

        return $event;
    }

    public function toggleEvent($id)
    {
        $this->guard();

        $event = Event::findOrFail($id);
        $event->update(['status' => $event->status === 'published' ? 'hidden' : 'published']);

        return redirect()->route('admin.events')->with('success', '"'.$event->title.'" is now '.($event->status === 'published' ? 'shown on the website.' : 'hidden from the website.'));
    }

    public function destroyEvent($id)
    {
        $this->guard();
        Event::destroy($id);

        return redirect()->route('admin.events')->with('success', 'Event removed.');
    }

    public function storeGalleryItem(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'caption' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        GalleryItem::create($data);

        return redirect()->route('admin.gallery')->with('success', 'Gallery photo added.');
    }

    public function updateGalleryItem(Request $request, $id)
    {
        $this->guard();
        $item = GalleryItem::findOrFail($id);

        $data = $request->validate([
            'caption' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $data['display_order'] ??= 0;

        // No new file means the current photo stays.
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $item->update($data);

        return redirect()->route('admin.gallery')->with('success', 'Gallery photo updated.');
    }

    public function destroyGalleryItem($id)
    {
        $this->guard();
        GalleryItem::destroy($id);

        return redirect()->route('admin.gallery')->with('success', 'Gallery photo removed.');
    }

    public function updateOperatingHours(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'hours' => 'required|array',
            'hours.*.id' => 'required|integer|exists:operating_hours,id',
            'hours.*.open_time' => 'nullable|string',
            'hours.*.close_time' => 'nullable|string',
            'hours.*.is_closed' => 'nullable',
        ]);

        foreach ($data['hours'] as $hourData) {
            $hour = OperatingHour::findOrFail($hourData['id']);
            $hour->update([
                'open_time' => $hourData['open_time'] ?: null,
                'close_time' => $hourData['close_time'] ?: null,
                'is_closed' => isset($hourData['is_closed']) && $hourData['is_closed'] == '1',
            ]);
        }

        return redirect()->route('admin.hours')->with('success', 'Operating hours updated.');
    }

    public function rates()
    {
        $this->guard();

        return view('admin.rates', [
            'rates' => CourtRates::all(),
            'specialRates' => SpecialRate::orderByDesc('starts_on')->get(),
            // ?edit={id} fills the form with that special rate instead of a blank one.
            'editing' => request('edit') ? SpecialRate::find(request('edit')) : null,
        ]);
    }

    public function updateRates(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'promo_until' => 'required|date_format:Y-m-d',
            'promo' => 'required|array',
            'promo.*' => 'nullable|string|max:1000',
            'normal' => 'required|array',
            'normal.*' => 'nullable|string|max:1000',
        ]);

        CourtRates::save([
            'promo_until' => $data['promo_until'],
            'promo' => array_map(CourtRates::parse(...), $data['promo']),
            'normal' => array_map(CourtRates::parse(...), $data['normal']),
        ]);

        return redirect()->route('admin.rates')->with('success', 'Court rates saved.');
    }

    public function storeSpecialRate(Request $request)
    {
        $this->guard();
        SpecialRate::create($this->specialRateData($request));

        return redirect()->route('admin.rates')->with('success', 'Special rate added.');
    }

    public function updateSpecialRate(Request $request, $id)
    {
        $this->guard();
        SpecialRate::findOrFail($id)->update($this->specialRateData($request));

        return redirect()->route('admin.rates')->with('success', 'Special rate updated.');
    }

    public function destroySpecialRate($id)
    {
        $this->guard();
        SpecialRate::destroy($id);

        return redirect()->route('admin.rates')->with('success', 'Special rate removed.');
    }

    /** @return array<string, string> */
    private function specialRateData(Request $request): array
    {
        // A single date only needs "from".
        $request->merge(['ends_on' => $request->input('ends_on') ?: $request->input('starts_on')]);

        $data = $request->validate([
            'flag' => 'required|string|max:40',
            'title' => 'required|string|max:100',
            'starts_on' => 'required|date_format:Y-m-d',
            'ends_on' => 'required|date_format:Y-m-d|after_or_equal:starts_on',
            'prices' => 'nullable|string|max:1000',
        ]);

        // No prices means the website sends people to Courtsite for them.
        $data['prices'] ??= '';

        return $data;
    }

    private function storeImage($file): string
    {
        $filename = $file->hashName();
        $file->move(public_path('uploads'), $filename);

        return $filename;
    }
}
