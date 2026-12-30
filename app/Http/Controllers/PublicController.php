<?php

namespace App\Http\Controllers;

use App\Enums\AnnouncementPriority;
use App\Enums\EvaluationCategory;
use App\Http\Requests\StoreEvaluationRequest;
use App\Models\Announcement;
use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Setting;
use App\Support\Ics;
use App\Support\SiteSearch;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PublicController extends Controller
{
    public function home(): View
    {
        $now = now();

        return view('public.home', [
            'pinnedAnnouncements' => Announcement::query()
                ->active()
                ->where(function ($query) {
                    $query->where('is_pinned', true)
                        ->orWhere('priority', AnnouncementPriority::Urgent);
                })
                ->orderByRaw(AnnouncementPriority::orderSql())
                ->latest('published_at')
                ->limit(2)
                ->get(),
            'upcomingEvents' => Event::query()->upcoming($now)->orderBy('start_at')->limit(3)->get(),
            'latestNews' => News::query()->published()->latest('published_at')->limit(4)->get(),
            'galleries' => Gallery::query()->published()->latest('event_date')->limit(3)->get(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $news = News::query()
            ->published()
            ->with('author')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.news-index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $article = News::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.news-show', [
            'article' => $article,
            'related' => News::query()
                ->published()
                ->whereKeyNot($article->getKey())
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function eventsIndex(Request $request): View
    {
        $now = now();
        $filter = $request->query('tampilan') === 'kalender' ? 'kalender' : 'daftar';
        $selectedMonth = $this->parseMonth((string) $request->query('bulan'));
        $search = trim((string) $request->query('q'));

        $events = Event::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            }))
            ->when($filter === 'kalender', fn ($query) => $query
                ->where('end_at', '>=', $selectedMonth->copy()->startOfMonth())
                ->where('start_at', '<=', $selectedMonth->copy()->endOfMonth())
                ->orderBy('start_at'), fn ($query) => $query
                ->where('end_at', '>=', $now)
                ->orderBy('start_at'))
            ->limit($filter === 'kalender' ? 100 : 30)
            ->get();

        $calendarDays = null;

        if ($filter === 'kalender') {
            $calendarDays = $this->buildCalendar($selectedMonth, $events);
        }

        return view('public.events-index', [
            'events' => $events,
            'view' => $filter,
            'now' => $now,
            'selectedMonth' => $selectedMonth,
            'calendarDays' => $calendarDays,
            'search' => $search,
        ]);
    }

    public function eventShow(string $slug): View
    {
        $event = Event::query()->where('slug', $slug)->firstOrFail();

        return view('public.events-show', [
            'event' => $event,
            'status' => $event->statusValue(now()),
            'siteUrl' => config('app.url'),
        ]);
    }

    public function eventIcs(string $slug): Response
    {
        $event = Event::query()->where('slug', $slug)->firstOrFail();

        return response(Ics::forEvent($event), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.Ics::filename($event).'"',
        ]);
    }

    public function announcementsIndex(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('public.announcements-index', [
            'announcements' => Announcement::query()
                ->active()
                ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
                ->orderByRaw(AnnouncementPriority::orderSql())
                ->latest('published_at')
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function galleriesIndex(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('public.galleries-index', [
            'galleries' => Gallery::query()
                ->published()
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                }))
                ->latest('event_date')
                ->paginate(9)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function suggest(Request $request, SiteSearch $search): JsonResponse
    {
        $term = trim((string) $request->query('q'));
        $scope = $request->query('scope');

        return response()->json([
            'query' => $term,
            'groups' => $search->suggest($term, scope: is_string($scope) && $scope !== '' ? $scope : null),
        ]);
    }

    public function evaluationForm(): View
    {
        return view('public.evaluation', [
            'categories' => EvaluationCategory::options(),
            'events' => Event::query()->orderByDesc('start_at')->limit(50)->get(['id', 'title', 'start_at']),
        ]);
    }

    public function evaluationStore(StoreEvaluationRequest $request): RedirectResponse
    {
        Evaluation::query()->create($request->evaluationData());

        return redirect()
            ->route('public.evaluation')
            ->with('evaluation_status', 'Terima kasih. Evaluasi dan saran Anda sudah kami terima.');
    }

    private function parseMonth(string $value): Carbon
    {
        if (preg_match('/^\d{4}-\d{2}$/', $value)) {
            return Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfMonth();
        }

        return now()->startOfMonth();
    }

    /**
     * @param  Collection<int, Event>  $events
     * @return array<int, array{date: Carbon, events: Collection<int, Event>}>
     */
    private function buildCalendar(Carbon $month, $events): array
    {
        $start = $month->copy()->startOfMonth()->startOfWeek(CarbonInterface::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(CarbonInterface::SUNDAY);
        $days = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $days[] = [
                'date' => $day->copy(),
                'events' => $events->filter(fn (Event $event) => $event->start_at->isSameDay($day)
                    || ($event->start_at->lt($day) && $event->end_at->gte($day->copy()->endOfDay()))
                ),
            ];
        }

        return $days;
    }
}
