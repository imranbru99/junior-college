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

        return back()->with('success', 'Thanks! Twinbrook will follow up within one business day.');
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
            'two-year-admissions' => [
                'title' => 'Two-Year Admissions',
                'summary' => 'Application intake with placement and orientation routing.',
                'body' => 'Twinbrook admissions desks log high school transcripts, orientation slots, and coach introductions on one ERP record.',
                'image' => 'https://images.unsplash.com/photo-1434030214721-072634204663?auto=format&fit=crop&w=1600&q=80',
            ],
            'liberal-arts-sciences' => [
                'title' => 'Liberal Arts & Sciences',
                'summary' => 'General ed blocks, STEM labs, and honors cohorts.',
                'body' => 'Program pages store catalog years and lab safety notes registrars use before transfer clearance.',
                'image' => 'https://images.unsplash.com/photo-1524174226616-22c86f2dfbd6?auto=format&fit=crop&w=1600&q=80',
            ],
            'transfer-preparation' => [
                'title' => 'Transfer Preparation',
                'summary' => 'CSU/UC maps, TAG coaching, and milestone audits.',
                'body' => 'Transfer jobs track target universities, GPA thresholds, and document deadlines on the student profile.',
                'image' => 'https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1600&q=80',
            ],
            'athletics-life' => [
                'title' => 'Athletics & Student Life',
                'summary' => 'Roster eligibility, intramurals, and club signups.',
                'body' => 'Athletics pages log practice schedules, eligibility holds, and trainer referrals on the ERP.',
                'image' => 'https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80',
            ],
            'counseling-wellness' => [
                'title' => 'Counseling & Wellness',
                'summary' => 'Academic counseling, mental health, and career desks.',
                'body' => 'Counseling cases attach to the same profile registrars and coaches reference.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-bridge' => [
                'title' => 'Summer Bridge Intensives',
                'summary' => 'July refresh cohorts with advising bootcamps.',
                'body' => 'Bridge intensives keep attendance and skill checkpoints visible for fall transfer planning.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
