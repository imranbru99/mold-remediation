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

        return back()->with('success', 'Thanks! SporeShield will follow up within one business day — or sooner for moisture emergencies.');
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
            'moisture-inspection-ir' => [
                'title' => 'Moisture Inspection & IR Scanning',
                'summary' => 'Meter readings and infrared imaging to locate hidden dampness before mold spreads.',
                'body' => 'SporeShield technicians map moisture with pin and pinless meters plus thermal imaging. We document wet materials, plumbing or roof leak indicators, and humidity patterns so remediation targets the source — not just visible growth.',
                'image' => 'https://images.unsplash.com/photo-1621905252507-b35492ccde53?auto=format&fit=crop&w=1600&q=80',
            ],
            'containment-negative-air' => [
                'title' => 'Containment & Negative Air',
                'summary' => 'Sealed work zones and HEPA negative air so spores do not migrate into clean rooms.',
                'body' => 'We build polyethylene barriers, seal HVAC returns in the work zone, and establish negative pressure with HEPA air scrubbers. Containment protects living spaces while crews remove contaminated materials and clean salvageable surfaces.',
                'image' => 'https://images.unsplash.com/photo-1581578017093-cd30efabea45?auto=format&fit=crop&w=1600&q=80',
            ],
            'black-mold-remediation' => [
                'title' => 'Black Mold Remediation',
                'summary' => 'HEPA removal and antimicrobial treatment for Stachybotrys and related toxic growth.',
                'body' => 'Black mold often thrives on chronically wet cellulose. SporeShield isolates the zone, removes unsalvageable materials under containment, HEPA-vacuums and treats remaining surfaces, and documents the work for clearance and insurance files.',
                'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80',
            ],
            'attic-crawlspace-mold' => [
                'title' => 'Attic / Crawlspace Mold',
                'summary' => 'Ventilation, insulation, and structural cleaning for Georgia attic and crawlspace growth.',
                'body' => 'Attics and crawlspaces trap humidity after leaks or poor ventilation. We assess vapor barriers, insulation, and framing, remove contaminated materials when needed, treat salvageable wood, and recommend drying and airflow fixes so growth does not return.',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80',
            ],
            'hvac-mold-cleaning' => [
                'title' => 'HVAC Mold Cleaning',
                'summary' => 'Coil, plenum, and duct evaluation so cleaned rooms are not re-contaminated by air systems.',
                'body' => 'Mold spores travel through returns and supply ducts. SporeShield inspects coils and plenums, coordinates duct cleaning when indicated, and seals systems during remediation so HEPA-cleaned rooms stay clean after re-occupancy.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'clearance-testing' => [
                'title' => 'Clearance Testing Coordination',
                'summary' => 'Third-party sampling and documentation so you know the space is ready for re-occupancy.',
                'body' => 'When independent clearance is required, we stage the property, coordinate with indoor air quality consultants, and provide remediation logs, photos, and moisture readings so sampling reflects a completed scope — not a half-finished job.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdbc?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
