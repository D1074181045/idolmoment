<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class ServiceController extends Controller
{
    public function getSitemap(): Response
    {
        $lastmod = Carbon::now()->toAtomString();
        $urls = [
            url('/'),
            url('/login'),
            url('/register'),
            url('/password/reset'),
        ];

        $entries = array_map(function (string $loc) use ($lastmod): string {
            $escapedLoc = htmlspecialchars($loc, ENT_XML1 | ENT_COMPAT, 'UTF-8');

            return "    <url>\n        <loc>{$escapedLoc}</loc>\n        <lastmod>{$lastmod}</lastmod>\n    </url>";
        }, $urls);

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            ."<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            .implode("\n", $entries)."\n"
            ."</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
