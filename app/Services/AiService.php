<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'moisture inspection infrared ir scanning meter leak',
            'a' => 'Call SporeShield Remediation at (404) 555-0192 to book a moisture inspection. We use pin/pinless meters and IR scanning to find hidden dampness before recommending containment or removal.',
        ],
        [
            'q' => 'containment negative air hepa scrubber spores migrate',
            'a' => 'We build sealed work zones, cover HVAC returns in the area, and run HEPA negative air so spores do not migrate into clean rooms during remediation.',
        ],
        [
            'q' => 'cost price estimate insurance mold remediation',
            'a' => 'Scope depends on square footage affected, materials involved, and whether attic, crawlspace, or HVAC work is needed. SporeShield provides written estimates after inspection and documents the job for insurance when applicable.',
        ],
        [
            'q' => 'black mold stachybotrys toxic removal',
            'a' => 'Black mold often grows on chronically wet cellulose. We contain the zone, remove unsalvageable materials under HEPA control, treat remaining surfaces, and prepare the space for clearance testing.',
        ],
        [
            'q' => 'attic crawlspace mold insulation ventilation georgia',
            'a' => 'Atlanta attics and crawlspaces commonly see growth from roof leaks or poor ventilation. SporeShield assesses insulation and framing, remediates contaminated materials, and recommends drying and airflow fixes.',
        ],
        [
            'q' => 'atlanta peachtree service area schedule booking',
            'a' => 'SporeShield serves Atlanta, GA and the metro area from 920 Peachtree Street NE, Suite 310. Moisture inspections are usually same-day or next-day; emergencies are prioritized Mon–Sat.',
        ],
        [
            'q' => 'what to do after water leak mold steps',
            'a' => '1) Stop the water source if safe. 2) Document damage with photos. 3) Call SporeShield for moisture inspection. 4) Avoid scrubbing visible mold without containment — that can spread spores. 5) Ask about clearance testing if required by your insurer or landlord.',
        ],
        [
            'q' => 'hvac duct coil mold cleaning air quality',
            'a' => 'HVAC systems can re-contaminate cleaned rooms. We evaluate coils and plenums, coordinate duct cleaning when needed, and seal returns during remediation so HEPA work holds after re-occupancy.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for a mold remediation company about: {$prompt}",
            'description' => "Write a compelling service description for mold and moisture remediation: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a mold remediation SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this mold remediation operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching SporeShield Remediation. We provide moisture inspection & IR scanning, containment, black mold remediation, attic/crawlspace work, HVAC mold cleaning, and clearance testing coordination across Atlanta, GA. Ask about booking — or call (404) 555-0192.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the SporeShield Remediation assistant for an Atlanta, GA mold remediation company. Be concise and practical about moisture inspection, IR scanning, containment, black mold remediation, attic/crawlspace mold, HVAC mold cleaning, and clearance testing. Never invent illegal or unsafe claims.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are SporeShield Remediation assistant (Atlanta mold & moisture remediation). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
