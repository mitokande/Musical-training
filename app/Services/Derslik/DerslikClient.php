<?php

namespace App\Services\Derslik;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Thin wrapper over Derslik's REST API (/api/v1, Bearer key).
 *
 * Every method throws on failure (Illuminate\Http\Client\RequestException /
 * ConnectionException) — callers decide what an outage means. A 404 on end or
 * delete is treated as success: the room is already gone, which is the goal.
 *
 * Room objects carry teacherUrl (contains the teacher key — a credential) and
 * studentUrl. Nothing here logs either.
 */
class DerslikClient
{
    /**
     * The UI locales Derslik ships. Harmoniva's own `locales.supported` list is
     * the same seven, but this stays its own list: it is Derslik's contract, and
     * a locale Harmoniva adds first must not be sent before Derslik has it.
     */
    public const LOCALES = ['tr', 'en', 'es', 'de', 'fr', 'pt', 'it'];

    public function configured(): bool
    {
        return filled(config('services.derslik.url')) && filled(config('services.derslik.api_key'));
    }

    /** The origin the room iframe is served from, e.g. https://meeting.harmoniva.app */
    public function origin(): string
    {
        $parts = parse_url((string) config('services.derslik.url'));

        return ($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? '').(isset($parts['port']) ? ':'.$parts['port'] : '');
    }

    /**
     * The `lang` the room iframe is loaded with: the locale Harmoniva is
     * currently rendering in, narrowed to one Derslik understands. Regional
     * tags resolve to their base language (pt-BR -> pt) and anything unknown
     * falls back to English rather than leaving Derslik to guess.
     */
    public function locale(?string $locale = null): string
    {
        $locale = strtolower(str_replace('_', '-', $locale ?? app()->getLocale()));

        if (in_array($locale, self::LOCALES, true)) {
            return $locale;
        }

        $base = explode('-', $locale)[0];

        return in_array($base, self::LOCALES, true) ? $base : 'en';
    }

    /**
     * @param  array<string, string>  $metadata  free-form string pairs stored on the room (≤20 keys)
     * @return array{id: string, title: string, teacherUrl: string, studentUrl: string}
     */
    public function createRoom(string $title, array $metadata = []): array
    {
        return $this->request()
            ->post('/rooms', array_filter([
                'title' => $title,
                'waitingRoom' => true,
                'metadata' => $metadata ?: null,
            ], fn ($v) => $v !== null))
            ->throw()
            ->json();
    }

    /** @return array<string, mixed> Room object including live{active, participants, teacherPresent} */
    public function room(string $roomId): array
    {
        return $this->request()->get('/rooms/'.rawurlencode($roomId))->throw()->json();
    }

    /**
     * Push a PDF into a room's sheet-music list, where the teacher can open it
     * on everyone's screen and draw on it. Raw body, name in the query string;
     * Derslik caps a sheet at 40 MB and a room at 50 of them.
     *
     * @return array{id: string, name: string, size: int, createdAt: string, url: string}
     */
    public function uploadSheet(string $roomId, string $pdf, string $name): array
    {
        return $this->request(timeout: 120)
            ->withBody($pdf, 'application/pdf')
            ->post('/rooms/'.rawurlencode($roomId).'/sheets?name='.rawurlencode(mb_substr($name, 0, 80)))
            ->throw()
            ->json();
    }

    /** @return array<int, array<string, mixed>> the room's sheets */
    public function sheets(string $roomId): array
    {
        return $this->request()->get('/rooms/'.rawurlencode($roomId).'/sheets')->throw()->json() ?: [];
    }

    /** Disconnect everyone; the room itself stays. */
    public function endRoom(string $roomId): void
    {
        $response = $this->request()->post('/rooms/'.rawurlencode($roomId).'/end');

        if ($response->status() !== 404) {
            $response->throw();
        }
    }

    /** Delete the room — its links stop working. */
    public function deleteRoom(string $roomId): void
    {
        $response = $this->request()->delete('/rooms/'.rawurlencode($roomId));

        if ($response->status() !== 404) {
            $response->throw();
        }
    }

    private function request(int $timeout = 8): PendingRequest
    {
        return Http::baseUrl(config('services.derslik.url').'/api/v1')
            ->withToken((string) config('services.derslik.api_key'))
            ->acceptJson()
            ->timeout($timeout)
            ->connectTimeout(4);
    }
}
