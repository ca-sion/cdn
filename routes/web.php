<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\Entry;

Route::get('/sitemap.xml', function () {
    $urls = Entry::all()
        ->filter(fn ($entry) => $entry->published()
            && $entry->uri()
            && ! $entry->get('no_index_page')
            && ! $entry->get('redirect'))
        ->map(function ($entry) {
            $loc = htmlspecialchars($entry->absoluteUrl(), ENT_XML1);
            $lastmod = $entry->lastModified()->toAtomString();
            $changefreq = htmlspecialchars((string) ($entry->get('sitemap_changefreq') ?: 'weekly'), ENT_XML1);
            $priority = htmlspecialchars((string) ($entry->get('sitemap_priority') ?: '0.5'), ENT_XML1);

            return "  <url>\n"
                ."    <loc>{$loc}</loc>\n"
                ."    <lastmod>{$lastmod}</lastmod>\n"
                ."    <changefreq>{$changefreq}</changefreq>\n"
                ."    <priority>{$priority}</priority>\n"
                ."  </url>";
        })
        ->implode("\n");

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
        ."<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
        ."{$urls}\n"
        ."</urlset>\n";

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});
