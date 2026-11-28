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

        return back()->with('success', 'Thanks! Bitforge will follow up within one business day.');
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
            'power-tool-rental' => [
                'title' => 'Power Tool Rental',
                'summary' => 'Circular saws, drills, impacts, and sanders with battery packs.',
                'body' => 'Bitforge power rentals include counted batteries and checkout photos on every ticket.',
                'image' => 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=1600&q=80',
            ],
            'specialty-tool-rental' => [
                'title' => 'Specialty Tool Rental',
                'summary' => 'Demo hammers, tile saws, and pipe threaders for trade jobs.',
                'body' => 'Specialty tools reserve by day with deposit holds for high-value units.',
                'image' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1600&q=80',
            ],
            'flooring-kit' => [
                'title' => 'Flooring Kit',
                'summary' => 'Nailers, underlayment rollers, and moisture meters as a set.',
                'body' => 'Flooring kits leave complete so remodelers are not missing a meter mid-job.',
                'image' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1600&q=80',
            ],
            'landscape-tool-package' => [
                'title' => 'Landscape Tool Package',
                'summary' => 'Aerators, hedge trimmers, and tillers for yard weekends.',
                'body' => 'Landscape packages note fuel mix and return cleaning rules.',
                'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?auto=format&fit=crop&w=1600&q=80',
            ],
            'weekend-diy-package' => [
                'title' => 'Weekend DIY Package',
                'summary' => 'Curated saw + drill + sander bundles for Saturday projects.',
                'body' => 'DIY packages price Friday pickup through Monday return with clear late fees.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'blade-sharpen-swap' => [
                'title' => 'Blade Sharpen / Swap',
                'summary' => 'Dull blades swapped or sharpened while your rental runs.',
                'body' => 'Sharpen tickets attach to the parent rental so stock stays honest.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
