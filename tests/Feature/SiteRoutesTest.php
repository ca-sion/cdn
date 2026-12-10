<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteRoutesTest extends TestCase
{
    public function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[DataProvider('frenchPagesProvider')]
    public function test_french_pages_return_successful_response(string $uri): void
    {
        $this->get($uri)->assertStatus(200);
    }

    public static function frenchPagesProvider(): array
    {
        return [
            ['/'],
            ['/acces-transports'],
            ['/benevoles'],
            ['/contact'],
            ['/courses'],
            ['/entrainements'],
            ['/horaire'],
            ['/impressum'],
            ['/infos-pratiques'],
            ['/inscriptions-et-dossards'],
            ['/la-course-de-noel'],
            ['/medias'],
            ['/objets-trouves'],
            ['/parcours'],
            ['/partenaires'],
            ['/photos'],
            ['/protection-des-donnees'],
            ['/reglement'],
            ['/resultats'],
        ];
    }

    #[DataProvider('germanPagesProvider')]
    public function test_german_pages_return_successful_response(string $uri): void
    {
        $this->get($uri)->assertStatus(200);
    }

    public static function germanPagesProvider(): array
    {
        return [
            ['/de'],
            ['/de/anmeldung-und-startnummern'],
            ['/de/contact'],
            ['/de/fotos'],
            ['/de/freiwillige'],
            ['/de/la-course-de-noel'],
            ['/de/partner'],
            ['/de/praktische-infos-und-plan'],
            ['/de/rennen'],
            ['/de/resultate'],
            ['/de/strecke'],
            ['/de/trainings'],
            ['/de/verordnung'],
            ['/de/zeitplan-und-programm'],
            ['/de/zugang-transport'],
        ];
    }

    #[DataProvider('runsProvider')]
    public function test_runs_pages_return_successful_response(string $uri): void
    {
        $this->get($uri)->assertStatus(200);
    }

    public static function runsProvider(): array
    {
        return [
            ['/courses/adaptee'],
            ['/courses/challenge-entreprises'],
            ['/courses/elites'],
            ['/courses/famigros-run-win'],
            ['/courses/hommes-et-dammes'],
            ['/courses/interclasses'],
            ['/courses/juniors-ecoliers-titi'],
            ['/courses/peres-meres-noel'],
            ['/courses/populaire'],
            ['/de/rennen/challenge-entreprises'],
            ['/de/rennen/famigros-run-win'],
            ['/de/rennen/interklassen'],
        ];
    }

    public function test_banner_is_visible_on_homepage(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Inscriptions ouvertes.');
    }

    public function test_live_iframe_respects_schedule_and_converts_youtube_live_url(): void
    {
        // Outside schedule (Thursday 2026-12-10 14:00 Zurich)
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Europe/Zurich'));
        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('<iframe', false);

        // Inside schedule (Saturday 2026-12-12 10:00 Zurich)
        Carbon::setTestNow(Carbon::create(2026, 12, 12, 10, 0, 0, 'Europe/Zurich'));
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<iframe', false)
            ->assertSee('youtube-nocookie.com/embed/', false);
    }

    public function test_control_panel_login_is_accessible(): void
    {
        $this->get('/cp/auth/login')->assertStatus(200);
    }

    public function test_sitemap_is_accessible(): void
    {
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/courses/elites', false)
            ->assertSee('/de/rennen/interklassen', false);
    }
}
