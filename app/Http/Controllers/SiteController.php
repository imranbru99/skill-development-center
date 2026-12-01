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

        return back()->with('success', 'Thanks! Craftspan will follow up within one business day.');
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
            'skills-center-intake' => [
                'title' => 'Skills Center Intake',
                'summary' => 'Skills Center Intake intake with ERP tracking.',
                'body' => 'Craftspan skills center intake desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43fc2e71f0?auto=format&fit=crop&w=1600&q=80',
            ],
            'competency-module-tracks' => [
                'title' => 'Competency Module Tracks',
                'summary' => 'Competency Module Tracks intake with ERP tracking.',
                'body' => 'Craftspan competency module tracks desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'hands-on-skills-labs' => [
                'title' => 'Hands-On Skills Labs',
                'summary' => 'Hands-On Skills Labs intake with ERP tracking.',
                'body' => 'Craftspan hands-on skills labs desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1583847268969-b962dc3beca1?auto=format&fit=crop&w=1600&q=80',
            ],
            'employer-skills-desk' => [
                'title' => 'Employer Skills Desk',
                'summary' => 'Employer Skills Desk intake with ERP tracking.',
                'body' => 'Craftspan employer skills desk desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1600&q=80',
            ],
            'classroom-registrar' => [
                'title' => 'Classroom & Registrar',
                'summary' => 'Classroom & Registrar intake with ERP tracking.',
                'body' => 'Craftspan classroom & registrar desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1486718440542-33cf1954ed1c?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-skills-boosters' => [
                'title' => 'Continuing Skills Boosters',
                'summary' => 'Continuing Skills Boosters intake with ERP tracking.',
                'body' => 'Craftspan continuing skills boosters desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1511818965426-df641848d794?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
