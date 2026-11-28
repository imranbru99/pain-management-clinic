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

        return back()->with('success', 'Thanks! Northspan will follow up within one business day.');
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
            'pain-consult' => [
                'title' => 'Pain Consult',
                'summary' => 'History, imaging review, and function-goal setting before procedures.',
                'body' => 'Northspan ranks options against your walk, work, and sleep goals so procedures are tools — not defaults.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'image-guided-injection' => [
                'title' => 'Image-Guided Injection',
                'summary' => 'Scheduled injection days with consent, imaging, and recovery notes.',
                'body' => 'Procedure kits and injectables are logged so inventory and billing stay aligned with what was delivered.',
                'image' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'nerve-block' => [
                'title' => 'Nerve Block',
                'summary' => 'Diagnostic and therapeutic blocks with clear response windows.',
                'body' => 'We document response timelines so next-step decisions are evidence-based, not guesswork.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'rfa-pathway' => [
                'title' => 'Radiofrequency Pathway',
                'summary' => 'Evaluation and scheduling for RFA when indicated after diagnostic success.',
                'body' => 'RFA pathways include prior-auth notes and follow-up checkpoints inside the ERP case.',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80',
            ],
            'pt-coordination' => [
                'title' => 'PT Coordination',
                'summary' => 'Warm handoffs to physical therapy with shared function metrics.',
                'body' => 'PT goals sync to the pain plan so progress is measured the same way across clinics.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80',
            ],
            'med-stewardship' => [
                'title' => 'Medication Stewardship',
                'summary' => 'Structured reviews for multimodal regimens with safety checks.',
                'body' => 'Stewardship visits document goals and taper or non-opioid options without moralizing lectures.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
