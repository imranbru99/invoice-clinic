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
                'title' => 'Invoice Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Invoice number, Bill to, Due, Paid, Consent, Source',
                'body' => 'Silverandco records Invoice Clinic for Invoice Clinic in Auckland.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Invoice Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Next visit, Customer since, Renewal',
                'body' => 'Silverandco records Accounts · Invoice Clinic for Invoice Clinic in Auckland.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Silverandco',
                'category' => 'Healthcare',
                'blurb' => 'Currency, Late fee, Issued, Net, Method, Money state',
                'body' => 'Silverandco records Money · Silverandco for Invoice Clinic in Auckland.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Auckland',
                'category' => 'Healthcare',
                'blurb' => 'Emergency contact, Shift, Hired, Hours this week, Active, Overtime ok',
                'body' => 'Silverandco records Crew · Auckland for Invoice Clinic in Auckland.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Invoice Clinic',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Lead days, Supplier contact, Minimum order, Ships from, Currency',
                'body' => 'Silverandco records Suppliers · Invoice Clinic for Invoice Clinic in Auckland.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Silverandco',
                'category' => 'Healthcare',
                'blurb' => 'File reference, Minutes, Visible to the team, Time, Closed, Severity',
                'body' => 'Silverandco records Diary · Silverandco for Invoice Clinic in Auckland.',
                'image' => '',
            ],
        ];
    }
}
