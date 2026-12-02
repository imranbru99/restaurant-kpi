<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Restaurant KPI',
                'category' => 'Restaurant',
                'blurb' => 'Ticket, Table, Course, Bill, Owner, Renewal',
                'body' => 'Pebbledesk records Restaurant KPI for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Restaurant KPI',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, Account, Renewal, Source',
                'body' => 'Pebbledesk records Accounts · Restaurant KPI for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Pebbledesk',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Tax, Method, Reference, Late fee, Money note',
                'body' => 'Pebbledesk records Money · Pebbledesk for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Kathmandu',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hours this week, Active, Review, Overtime ok, Language',
                'body' => 'Pebbledesk records Crew · Kathmandu for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Restaurant KPI',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Preferred, Minimum order, Contract until, Tax number, Currency',
                'body' => 'Pebbledesk records Suppliers · Restaurant KPI for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Pebbledesk',
                'category' => 'Restaurant',
                'blurb' => 'Owner, Location, Cost impact, Visible to the team, Happened, Time',
                'body' => 'Pebbledesk records Diary · Pebbledesk for Restaurant KPI in Kathmandu.',
                'image' => '',
            ],
        ];
    }
}
