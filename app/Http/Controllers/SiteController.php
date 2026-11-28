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

        return back()->with('success', 'Thanks! Lotmark will follow up within one business day.');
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
            'sale-walkthrough' => [
                'title' => 'Sale Walkthrough',
                'summary' => 'On-site assessment of contents, timeline, and commission structure.',
                'body' => 'Lotmark documents rooms and specialty lots so heirs know what to expect before marketing.',
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-home-estate-sale' => [
                'title' => 'Full-Home Estate Sale',
                'summary' => 'Multi-day sale with preview, pricing, staffing, and settlement report.',
                'body' => 'Full sales store lot counts, preview hours, and payout status on the job.',
                'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80',
            ],
            'partial-liquidation' => [
                'title' => 'Partial Liquidation',
                'summary' => 'Focused sale of selected rooms or categories when the house is not emptying entirely.',
                'body' => 'Partial jobs keep scope boundaries clear for families still living on site.',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80',
            ],
            'pricing-staging' => [
                'title' => 'Pricing & Staging',
                'summary' => 'Tagging, display layout, and research for higher-value pieces.',
                'body' => 'Staging notes and research links attach to the sale record.',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80',
            ],
            'sale-weekend-staffing' => [
                'title' => 'Sale Weekend Staffing',
                'summary' => 'Cashiers, floor staff, and security for preview and public hours.',
                'body' => 'Staffing blocks include headcount and cash-handling procedures.',
                'image' => 'https://images.unsplash.com/photo-1567016432949-d2e0f06cd63e?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-sale-cleanout' => [
                'title' => 'Post-Sale Cleanout',
                'summary' => 'Residual removal, donation, and broom-clean handoff for listing agents.',
                'body' => 'Cleanout closes when residuals are hauled and the house is photo-ready.',
                'image' => 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
