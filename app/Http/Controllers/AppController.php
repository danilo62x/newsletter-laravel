<?php

namespace App\Http\Controllers;

use App\Support\NlData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function campaigns(): View
    {
        return view('pages.app.campaigns', ['pageTitle' => 'Campanhas']);
    }

    public function campaignEditor(string $id): View
    {
        $isNew = $id === 'nova';
        $campaign = $isNew ? null : NlData::campaignById((int) $id);

        return view('pages.app.campaign-editor', [
            'pageTitle' => $campaign ? $campaign['title'] : 'Nova campanha',
            'campaignId' => $campaign ? $campaign['id'] : null,
            'isNew' => $isNew,
        ]);
    }

    public function subscribers(): View
    {
        return view('pages.app.subscribers', ['pageTitle' => 'Assinantes']);
    }

    public function segments(): View
    {
        return view('pages.app.segments', ['pageTitle' => 'Segmentos']);
    }

    public function automations(): View
    {
        return view('pages.app.automations', ['pageTitle' => 'Automações']);
    }

    public function reports(): View
    {
        return view('pages.app.reports', ['pageTitle' => 'Relatórios']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
