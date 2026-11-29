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
            'q' => 'canal-boat tour operator albany lock vessel towpath',
            'a' => 'Lockspan runs lock briefs, vessel-match desks, towpath stacks, kit routing, transfer logistics, and trip-week support for Albany canal travelers.',
        ],
        [
            'q' => 'lock brief lockages dates guest count',
            'a' => 'Lockspan stores vessel windows and the first kit hold with the brief.',
        ],
        [
            'q' => 'vessel match desk berth notes',
            'a' => 'Match jobs publish call times and berth notes.',
        ],
        [
            'q' => 'towpath stack stop quieter backup',
            'a' => 'Towpath jobs store stop notes and quieter backups.',
        ],
        [
            'q' => 'albany troy schenectady cohoes service area',
            'a' => 'We serve Albany, Erie Canal, and Upstate New York canal-boat corridors.',
        ],
        [
            'q' => 'cost price canal tour estimate',
            'a' => 'Fees depend on nights and vessel depth. Lockspan quotes after the brief.',
        ],
        [
            'q' => 'whatsapp canal tour status',
            'a' => 'Message Lockspan on WhatsApp or call (518) 555-3004 for tour status.',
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
            'blog' => "Write a concise blog post outline and intro for a canal-boat tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a canal-boat tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a canal-boat tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this canal-boat tour operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Lockspan Canal Tours. We run Albany canal weeks and vessel matches. Ask about planning - or call (518) 555-3004.';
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
                        'content' => 'You are the Lockspan Canal Tours assistant for an Albany, NY canal-boat tour operator. Be concise about locks, vessels, and kits. Never invent lockage availability, water-level guarantees, or unsafe boating advice.',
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
                            ['text' => "You are the Lockspan Canal Tours assistant for an Albany, NY canal-boat tour operator. Be concise about locks, vessels, and kits. Never invent lockage availability, water-level guarantees, or unsafe boating advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
