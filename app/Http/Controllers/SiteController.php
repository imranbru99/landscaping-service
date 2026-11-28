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

        return back()->with('success', 'Thanks! Terraline will follow up within one business day.');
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
            'landscape-design-consult' => [
                'title' => 'Landscape Design Consult',
                'summary' => 'Site walk with planting and hardscape options matched to soil and sun.',
                'body' => 'Terraline sketches rain-aware layouts and plant palettes so quotes match the yard you have — not a generic board.',
                'image' => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=1600&q=80',
            ],
            'planting-install' => [
                'title' => 'Planting Install',
                'summary' => 'Beds, trees, and mulch installs with staking and first-season care notes.',
                'body' => 'Planting days include soil amendments suited to PNW clay and a care sheet stored on the job record.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'hardscape-build' => [
                'title' => 'Hardscape Build',
                'summary' => 'Patios, paths, and retaining edges with proper base and drainage.',
                'body' => 'Hardscape packages specify base depth and edge restraints so winter heave does not undo summer work.',
                'image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1600&q=80',
            ],
            'irrigation-tune' => [
                'title' => 'Irrigation Tune',
                'summary' => 'Zone checks, head adjustments, and seasonal start/stop for existing systems.',
                'body' => 'We tune zones to plant needs and rain patterns so you are not watering through November.',
                'image' => 'https://images.unsplash.com/photo-1466692476866-aef53df3f1f7?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-maintenance' => [
                'title' => 'Seasonal Maintenance',
                'summary' => 'Mow, edge, leaf, and bed care on a recurring schedule.',
                'body' => 'Maintenance routes keep photos and notes per visit so yards stay consistent through moss season.',
                'image' => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?auto=format&fit=crop&w=1600&q=80',
            ],
            'drainage-correction' => [
                'title' => 'Drainage Correction',
                'summary' => 'French drains, regrades, and downspout routing away from foundations.',
                'body' => 'Drainage jobs start with where water actually goes in a storm — then we correct grade and outlets.',
                'image' => 'https://images.unsplash.com/photo-1557429287-b2e26467fc2b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
