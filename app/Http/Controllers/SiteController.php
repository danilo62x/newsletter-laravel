<?php

namespace App\Http\Controllers;

use App\Support\NlData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $published = NlData::publishedCampaigns();

        return view('pages.home', [
            'pageTitle' => null,
            'latest' => $published[0] ?? null,
            'recent' => array_slice($published, 1, 6),
            'issueCount' => count($published),
        ]);
    }

    public function archive(): View
    {
        return view('pages.archive', [
            'pageTitle' => 'Arquivo de edições',
            'series' => NlData::allSeries(),
            'tags' => NlData::allCampaignTags(),
        ]);
    }

    public function issue(string $slug): View
    {
        $campaign = NlData::campaignBySlug($slug);
        $published = $campaign && $campaign['status'] === 'enviada';

        return view('pages.issue', [
            'pageTitle' => $published ? $campaign['title'] : 'Edição não encontrada',
            'slug' => $slug,
            'campaign' => $published ? $campaign : null,
            'related' => $published ? NlData::relatedCampaigns($campaign, 3) : [],
            'minutes' => $published ? NlData::readingMinutes($campaign['blocks']) : 0,
        ]);
    }

    public function subscribe(): View
    {
        return view('pages.subscribe', ['pageTitle' => 'Assinar o Boletim']);
    }

    public function about(): View
    {
        return view('pages.about', [
            'pageTitle' => 'Sobre o Boletim',
            'author' => NlData::author(),
            'timeline' => NlData::timeline(),
        ]);
    }
}
