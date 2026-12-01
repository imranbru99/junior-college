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
            'q' => 'junior college sacramento two year admissions',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'liberal arts sciences general education',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'transfer preparation csu uc tag',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'athletics student life roster eligibility',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'counseling wellness academic support',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'registrar athletics transcript holds',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'elk grove roseville folsom capital region',
            'a' => 'Twinbrook Junior College offers junior college programs and ERP-ready services across Sacramento, Elk Grove, Roseville, Folsom & Capital Region.',
        ],
        [
            'q' => 'whatsapp book book a transfer planning session',
            'a' => 'Message Twinbrook on WhatsApp or call (916) 555-4702 to book a transfer planning session.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Twinbrook Junior College. We help Sacramento, Elk Grove, Roseville, Folsom learners with two-year admissions, liberal arts programs, transfer preparation, athletics, counseling, and summer bridge intensives. Ask about book a transfer planning session — or call (916) 555-4702.';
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
                        'content' => 'You are the Twinbrook Junior College assistant for a Sacramento, CA junior college. Be concise about two-year admissions, liberal arts programs, transfer preparation, athletics, counseling, and summer bridge intensives. Never invent guaranteed employment, licensure, or financial aid outcomes.',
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
                            ['text' => "You are the Twinbrook Junior College assistant for a Sacramento, CA junior college. Be concise about two-year admissions, liberal arts programs, transfer preparation, athletics, counseling, and summer bridge intensives. Never invent guaranteed employment, licensure, or financial aid outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
