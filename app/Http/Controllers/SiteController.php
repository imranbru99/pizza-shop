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

        return back()->with('success', 'Thanks! Brickember will follow up within one business day.');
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
            'whole-pies' => [
                'title' => 'Whole Pies',
                'summary' => 'Round pies with topping notes and bake priority.',
                'body' => 'Brickember queues pies against peel capacity so tickets do not outrun the deck.',
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1600&q=80',
            ],
            'slice-window' => [
                'title' => 'Slice Window',
                'summary' => 'By-the-slice service with hourly bake tops.',
                'body' => 'Slice tops refresh on a schedule managers can see in ERP.',
                'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1600&q=80',
            ],
            'sicilian-sheets' => [
                'title' => 'Sicilian Sheets',
                'summary' => 'Thick square pies for share tables and catering.',
                'body' => 'Sheets need longer bake slots — booked before round pies when capacity is tight.',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80',
            ],
            'catering-trays' => [
                'title' => 'Catering Party Trays',
                'summary' => 'Cut sheets with plates and delivery windows.',
                'body' => 'Catering jobs store headcount, cut style, and route notes.',
                'image' => 'https://images.unsplash.com/photo-1593560708920-61dd98c46a4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'lunch-specials' => [
                'title' => 'Lunch Specials',
                'summary' => 'Timed combos that protect midday throughput.',
                'body' => 'Specials expire on the clock so prep stays aligned.',
                'image' => 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?auto=format&fit=crop&w=1600&q=80',
            ],
            'gluten-conscious' => [
                'title' => 'Gluten-Conscious Crust',
                'summary' => 'Separate-prep crust option with clear labeling.',
                'body' => 'GF tickets carry prep notes so the line does not cross tools.',
                'image' => 'https://images.unsplash.com/photo-1534308983496-4fabb3a6873d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
