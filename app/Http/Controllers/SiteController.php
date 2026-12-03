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
                'title' => 'Multi Currency Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Chart, Clinician, Fee, Channel, Window end, Tax',
                'body' => 'Juniperandco records Multi Currency Clinic for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Multi Currency Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Consent, Patient note, Source',
                'body' => 'Juniperandco records Accounts · Multi Currency Clinic for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Juniperandco',
                'category' => 'Healthcare',
                'blurb' => 'Reference, Chase on, Currency, Issued, Tax, Money state',
                'body' => 'Juniperandco records Money · Juniperandco for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dublin',
                'category' => 'Healthcare',
                'blurb' => 'Badge, Language, Shift, Hours this week, Active, Overtime ok',
                'body' => 'Juniperandco records Crew · Dublin for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Multi Currency Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Preferred, Minimum order, Ships from, Tax number, Currency',
                'body' => 'Juniperandco records Suppliers · Multi Currency Clinic for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Juniperandco',
                'category' => 'Healthcare',
                'blurb' => 'Owner, Location, Follow up, What happened, Cost impact, Visible to the team',
                'body' => 'Juniperandco records Diary · Juniperandco for Multi Currency Clinic in Dublin.',
                'image' => '',
            ],
        ];
    }
}
