<?php

namespace App\Support;

/**
 * Dados fictícios do Boletim — porte de newsletter/react src/data/mock.ts
 * e da parte de src/data/query.ts que o servidor precisa para montar as
 * páginas (título, lookup por slug, tempo de leitura, edições relacionadas).
 *
 * As datas são relativas ao dia de hoje (self::daysAgo) para que a campanha
 * agendada continue atrasada e a série de crescimento continue cobrindo os
 * últimos 12 meses em qualquer momento da demonstração — igual ao gêmeo React.
 *
 * NENHUMA porcentagem mora aqui: as métricas são números absolutos e toda
 * taxa é derivada (self::rates / o helper equivalente no app.js).
 */
class NlData
{
    /** Conjuntos Unsplash curados (mesmos IDs do mock.ts). */
    private const IMG = [
        'work' => [
            '1497366216548-37526070297c', '1497366811353-6870744d04b2', '1542744173-8e7e53415bb0',
            '1568992687947-868a62a9f521', '1521737711867-e3b97375f902', '1504384308090-c894fdcc538d',
            '1560264280-88b68371db39', '1486312338219-ce68d2c6f44d', '1521791136064-7986c2920216',
            '1560472354-b33ff0c44a43', '1516321318423-f06f85e504b3', '1600880292203-757bb62b4baf',
        ],
        'people' => [
            '1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d',
            '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2',
        ],
    ];

    /** @var array<string,mixed> */
    private static array $cache = [];

    // ─── Imagens ────────────────────────────────────────────────────────────

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = mb_strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + mb_ord(mb_substr($s, $i, 1))) & 0xFFFFFFFF;
        }

        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        return preg_match('/author|avatar|member|people|person|profile|staff|team|user|leitor|assinante/', mb_strtolower($seed))
            ? 'people'
            : 'work';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** URL determinística por seed — capas de edição e avatares. */
    public static function image(string $seed, int $w = 960, int $h = 640): string
    {
        $ids = self::IMG[self::imgCategory($seed)];

        return self::unsplash($ids[self::imgHash('nl-'.$seed) % count($ids)], $w, $h);
    }

    /** Avatar 120×120 determinístico. */
    public static function avatar(string $seed): string
    {
        $ids = self::IMG['people'];

        return self::unsplash($ids[self::imgHash('nl-av-'.$seed) % count($ids)], 120, 120);
    }

    // ─── Datas relativas ────────────────────────────────────────────────────

    /** ISO-8601 de `$days` dias atrás, às `$hour` horas (negativo = no futuro). */
    public static function daysAgo(int $days, int $hour = 9): string
    {
        $d = (new \DateTimeImmutable('today'))
            ->setTime($hour, 0, 0)
            ->modify(($days >= 0 ? '-' : '+').abs($days).' days');

        return $d->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z');
    }

    // ─── Quem escreve ───────────────────────────────────────────────────────

    /** @return array<string,mixed> */
    public static function author(): array
    {
        return self::$cache['author'] ??= ['name' => 'Helena Prado', 'avatar' => self::avatar('helena-autora'), 'since' => 2021];
    }

    /** @return array<string,string> */
    public static function publication(): array
    {
        return self::$cache['publication'] ??= [
            'name' => 'Boletim',
            'domain' => 'boletim.com',
            'senderName' => 'Helena, do Boletim',
            'senderEmail' => 'ola@boletim.com',
            'replyTo' => 'helena@boletim.com',
            'address' => 'Rua das Palmeiras, 220 — São Paulo, SP',
        ];
    }

    /** Planos do site público. Os rótulos ficam no i18n; aqui só o número. */
    /** @return array<int,array<string,mixed>> */
    public static function plans(): array
    {
        return self::$cache['plans'] ??= [
            ['id' => 'gratis', 'price' => 0, 'period' => null, 'featured' => false],
            ['id' => 'mensal', 'price' => 19, 'period' => 'mes', 'featured' => true],
            ['id' => 'anual', 'price' => 190, 'period' => 'ano', 'featured' => false],
        ];
    }

    /** Depoimentos do site: nome e foto aqui, texto e cargo no i18n. */
    /** @return array<int,array<string,mixed>> */
    public static function testimonials(): array
    {
        return self::$cache['testimonials'] ??= [
            [
                'id' => 1,
                'key' => 't1',
                'name' => 'Marina Alves',
                'avatar' => self::avatar('marina-depoimento'),
            ],
            ['id' => 2, 'key' => 't2', 'name' => 'Caio Ferraz', 'avatar' => self::avatar('caio-depoimento')],
            [
                'id' => 3,
                'key' => 't3',
                'name' => 'Larissa Moreira',
                'avatar' => self::avatar('larissa-depoimento'),
            ],
        ];
    }

    /** Linha do tempo da página "Sobre" — o texto de cada marco vem do i18n. */
    /** @return array<int,array<string,mixed>> */
    public static function timeline(): array
    {
        return self::$cache['timeline'] ??= [
            ['key' => 'start', 'year' => 2021],
            ['key' => 'thousand', 'year' => 2023],
            ['key' => 'paid', 'year' => 2024],
            ['key' => 'today', 'year' => 2026],
        ];
    }

    // ─── Coleções ───────────────────────────────────────────────────────────

    /** 90 assinantes — 76 ativos, 9 cancelados, 5 rejeitados. */
    /** @return array<int,array<string,mixed>> */
    public static function subscribers(): array
    {
        return self::$cache['subscribers'] ??= [
            [
                'id' => 1,
                'name' => 'Helena Prado',
                'email' => 'helena.prado@boletim.com',
                'avatar' => self::avatar('helena.prado@boletim.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador', 'produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(358, 11),
                'canceledAt' => null,
                'opens' => 62,
                'clicks' => 31,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 2,
                'name' => 'Rafael Nunes',
                'email' => 'rafael.nunes@gmail.com',
                'avatar' => self::avatar('rafael.nunes@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['produto', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(352, 11),
                'canceledAt' => null,
                'opens' => 48,
                'clicks' => 19,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 3,
                'name' => 'Marina Alves',
                'email' => 'marina.alves@outlook.com',
                'avatar' => self::avatar('marina.alves@outlook.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['design'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(349, 11),
                'canceledAt' => null,
                'opens' => 55,
                'clicks' => 24,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 4,
                'name' => 'Caio Ferraz',
                'email' => 'caio.ferraz@empresa.com.br',
                'avatar' => self::avatar('caio.ferraz@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(344, 11),
                'canceledAt' => null,
                'opens' => 33,
                'clicks' => 9,
                'lastOpenAt' => self::daysAgo(8, 8),
            ],
            [
                'id' => 5,
                'name' => 'Julia Sampaio',
                'email' => 'julia.sampaio@uol.com.br',
                'avatar' => self::avatar('julia.sampaio@uol.com.br'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(340, 11),
                'canceledAt' => self::daysAgo(96, 16),
                'opens' => 12,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(101, 8),
            ],
            [
                'id' => 6,
                'name' => 'Bruno Tavares',
                'email' => 'bruno.tavares@gmail.com',
                'avatar' => self::avatar('bruno.tavares@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['dev', 'rj'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(336, 11),
                'canceledAt' => null,
                'opens' => 44,
                'clicks' => 21,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 7,
                'name' => 'Larissa Moreira',
                'email' => 'larissa.moreira@me.com',
                'avatar' => self::avatar('larissa.moreira@me.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['produto', 'fundador'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(331, 11),
                'canceledAt' => null,
                'opens' => 51,
                'clicks' => 27,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 8,
                'name' => 'Diego Campos',
                'email' => 'diego.campos@protonmail.com',
                'avatar' => self::avatar('diego.campos@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(327, 11),
                'canceledAt' => null,
                'opens' => 29,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(12, 8),
            ],
            [
                'id' => 9,
                'name' => 'Patrícia Rocha',
                'email' => 'patricia.rocha@gmail.com',
                'avatar' => self::avatar('patricia.rocha@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design', 'sp'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(323, 11),
                'canceledAt' => null,
                'opens' => 26,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(16, 8),
            ],
            [
                'id' => 10,
                'name' => 'Vitor Assis',
                'email' => 'vitor.assis@empresa.com.br',
                'avatar' => self::avatar('vitor.assis@empresa.com.br'),
                'status' => 'rejeitado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(319, 11),
                'canceledAt' => null,
                'opens' => 1,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(300, 8),
            ],
            [
                'id' => 11,
                'name' => 'Camila Braga',
                'email' => 'camila.braga@outlook.com',
                'avatar' => self::avatar('camila.braga@outlook.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(314, 11),
                'canceledAt' => null,
                'opens' => 41,
                'clicks' => 17,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 12,
                'name' => 'Eduardo Lima',
                'email' => 'eduardo.lima@gmail.com',
                'avatar' => self::avatar('eduardo.lima@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(310, 11),
                'canceledAt' => null,
                'opens' => 24,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(21, 8),
            ],
            [
                'id' => 13,
                'name' => 'Renata Vieira',
                'email' => 'renata.vieira@uol.com.br',
                'avatar' => self::avatar('renata.vieira@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(305, 11),
                'canceledAt' => null,
                'opens' => 31,
                'clicks' => 11,
                'lastOpenAt' => self::daysAgo(9, 8),
            ],
            [
                'id' => 14,
                'name' => 'Thiago Barros',
                'email' => 'thiago.barros@me.com',
                'avatar' => self::avatar('thiago.barros@me.com'),
                'status' => 'cancelado',
                'plan' => 'mensal',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(301, 11),
                'canceledAt' => self::daysAgo(74, 16),
                'opens' => 18,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(80, 8),
            ],
            [
                'id' => 15,
                'name' => 'Aline Cardoso',
                'email' => 'aline.cardoso@gmail.com',
                'avatar' => self::avatar('aline.cardoso@gmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(296, 11),
                'canceledAt' => null,
                'opens' => 47,
                'clicks' => 22,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 16,
                'name' => 'Gustavo Pinto',
                'email' => 'gustavo.pinto@empresa.com.br',
                'avatar' => self::avatar('gustavo.pinto@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev', 'rj'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(292, 11),
                'canceledAt' => null,
                'opens' => 22,
                'clicks' => 7,
                'lastOpenAt' => self::daysAgo(18, 8),
            ],
            [
                'id' => 17,
                'name' => 'Fernanda Dias',
                'email' => 'fernanda.dias@outlook.com',
                'avatar' => self::avatar('fernanda.dias@outlook.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design', 'sp'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(288, 11),
                'canceledAt' => null,
                'opens' => 38,
                'clicks' => 15,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 18,
                'name' => 'Rodrigo Menezes',
                'email' => 'rodrigo.menezes@gmail.com',
                'avatar' => self::avatar('rodrigo.menezes@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(283, 11),
                'canceledAt' => null,
                'opens' => 19,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(27, 8),
            ],
            [
                'id' => 19,
                'name' => 'Beatriz Coelho',
                'email' => 'beatriz.coelho@me.com',
                'avatar' => self::avatar('beatriz.coelho@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(279, 11),
                'canceledAt' => null,
                'opens' => 27,
                'clicks' => 8,
                'lastOpenAt' => self::daysAgo(11, 8),
            ],
            [
                'id' => 20,
                'name' => 'André Fonseca',
                'email' => 'andre.fonseca@protonmail.com',
                'avatar' => self::avatar('andre.fonseca@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['dev', 'fundador'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(275, 11),
                'canceledAt' => null,
                'opens' => 43,
                'clicks' => 20,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 21,
                'name' => 'Sofia Machado',
                'email' => 'sofia.machado@gmail.com',
                'avatar' => self::avatar('sofia.machado@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(270, 11),
                'canceledAt' => null,
                'opens' => 25,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(14, 8),
            ],
            [
                'id' => 22,
                'name' => 'Leonardo Peixoto',
                'email' => 'leonardo.peixoto@uol.com.br',
                'avatar' => self::avatar('leonardo.peixoto@uol.com.br'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(266, 11),
                'canceledAt' => self::daysAgo(132, 16),
                'opens' => 7,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(140, 8),
            ],
            [
                'id' => 23,
                'name' => 'Isabela Ramos',
                'email' => 'isabela.ramos@outlook.com',
                'avatar' => self::avatar('isabela.ramos@outlook.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(261, 11),
                'canceledAt' => null,
                'opens' => 36,
                'clicks' => 14,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 24,
                'name' => 'Marcelo Queiroz',
                'email' => 'marcelo.queiroz@empresa.com.br',
                'avatar' => self::avatar('marcelo.queiroz@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(257, 11),
                'canceledAt' => null,
                'opens' => 21,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(19, 8),
            ],
            [
                'id' => 25,
                'name' => 'Tatiane Duarte',
                'email' => 'tatiane.duarte@gmail.com',
                'avatar' => self::avatar('tatiane.duarte@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design', 'rj'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(252, 11),
                'canceledAt' => null,
                'opens' => 28,
                'clicks' => 10,
                'lastOpenAt' => self::daysAgo(7, 8),
            ],
            [
                'id' => 26,
                'name' => 'Felipe Andrade',
                'email' => 'felipe.andrade@me.com',
                'avatar' => self::avatar('felipe.andrade@me.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(248, 11),
                'canceledAt' => null,
                'opens' => 34,
                'clicks' => 13,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 27,
                'name' => 'Carolina Xavier',
                'email' => 'carolina.xavier@gmail.com',
                'avatar' => self::avatar('carolina.xavier@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(243, 11),
                'canceledAt' => null,
                'opens' => 20,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(23, 8),
            ],
            [
                'id' => 28,
                'name' => 'Henrique Bastos',
                'email' => 'henrique.bastos@protonmail.com',
                'avatar' => self::avatar('henrique.bastos@protonmail.com'),
                'status' => 'rejeitado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(239, 11),
                'canceledAt' => null,
                'opens' => 0,
                'clicks' => 0,
                'lastOpenAt' => null,
            ],
            [
                'id' => 29,
                'name' => 'Priscila Nogueira',
                'email' => 'priscila.nogueira@outlook.com',
                'avatar' => self::avatar('priscila.nogueira@outlook.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador', 'sp'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(234, 11),
                'canceledAt' => null,
                'opens' => 39,
                'clicks' => 18,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 30,
                'name' => 'Otávio Cunha',
                'email' => 'otavio.cunha@uol.com.br',
                'avatar' => self::avatar('otavio.cunha@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(230, 11),
                'canceledAt' => null,
                'opens' => 17,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(30, 8),
            ],
            [
                'id' => 31,
                'name' => 'Débora Antunes',
                'email' => 'debora.antunes@gmail.com',
                'avatar' => self::avatar('debora.antunes@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(225, 11),
                'canceledAt' => null,
                'opens' => 32,
                'clicks' => 12,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 32,
                'name' => 'Ricardo Salles',
                'email' => 'ricardo.salles@empresa.com.br',
                'avatar' => self::avatar('ricardo.salles@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev', 'rj'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(221, 11),
                'canceledAt' => null,
                'opens' => 18,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(25, 8),
            ],
            [
                'id' => 33,
                'name' => 'Manuela Freitas',
                'email' => 'manuela.freitas@me.com',
                'avatar' => self::avatar('manuela.freitas@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(216, 11),
                'canceledAt' => null,
                'opens' => 23,
                'clicks' => 7,
                'lastOpenAt' => self::daysAgo(13, 8),
            ],
            [
                'id' => 34,
                'name' => 'Vinícius Amaral',
                'email' => 'vinicius.amaral@gmail.com',
                'avatar' => self::avatar('vinicius.amaral@gmail.com'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(212, 11),
                'canceledAt' => self::daysAgo(55, 16),
                'opens' => 9,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(62, 8),
            ],
            [
                'id' => 35,
                'name' => 'Luiza Teixeira',
                'email' => 'luiza.teixeira@outlook.com',
                'avatar' => self::avatar('luiza.teixeira@outlook.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['produto', 'fundador'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(207, 11),
                'canceledAt' => null,
                'opens' => 37,
                'clicks' => 16,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 36,
                'name' => 'Fábio Rezende',
                'email' => 'fabio.rezende@protonmail.com',
                'avatar' => self::avatar('fabio.rezende@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(203, 11),
                'canceledAt' => null,
                'opens' => 15,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(28, 8),
            ],
            [
                'id' => 37,
                'name' => 'Natália Guedes',
                'email' => 'natalia.guedes@gmail.com',
                'avatar' => self::avatar('natalia.guedes@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(198, 11),
                'canceledAt' => null,
                'opens' => 30,
                'clicks' => 12,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 38,
                'name' => 'Alexandre Pires',
                'email' => 'alexandre.pires@uol.com.br',
                'avatar' => self::avatar('alexandre.pires@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(194, 11),
                'canceledAt' => null,
                'opens' => 13,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(34, 8),
            ],
            [
                'id' => 39,
                'name' => 'Bianca Moura',
                'email' => 'bianca.moura@me.com',
                'avatar' => self::avatar('bianca.moura@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(189, 11),
                'canceledAt' => null,
                'opens' => 22,
                'clicks' => 8,
                'lastOpenAt' => self::daysAgo(10, 8),
            ],
            [
                'id' => 40,
                'name' => 'Sérgio Lacerda',
                'email' => 'sergio.lacerda@empresa.com.br',
                'avatar' => self::avatar('sergio.lacerda@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['dev', 'rj'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(185, 11),
                'canceledAt' => null,
                'opens' => 27,
                'clicks' => 11,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 41,
                'name' => 'Cristina Paiva',
                'email' => 'cristina.paiva@gmail.com',
                'avatar' => self::avatar('cristina.paiva@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(180, 11),
                'canceledAt' => null,
                'opens' => 19,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(17, 8),
            ],
            [
                'id' => 42,
                'name' => 'Danilo Vasques',
                'email' => 'danilo.vasques@outlook.com',
                'avatar' => self::avatar('danilo.vasques@outlook.com'),
                'status' => 'rejeitado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(176, 11),
                'canceledAt' => null,
                'opens' => 2,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(170, 8),
            ],
            [
                'id' => 43,
                'name' => 'Elisa Correia',
                'email' => 'elisa.correia@gmail.com',
                'avatar' => self::avatar('elisa.correia@gmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['design', 'fundador'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(171, 11),
                'canceledAt' => null,
                'opens' => 33,
                'clicks' => 15,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 44,
                'name' => 'Murilo Bittencourt',
                'email' => 'murilo.bittencourt@me.com',
                'avatar' => self::avatar('murilo.bittencourt@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(167, 11),
                'canceledAt' => null,
                'opens' => 16,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(22, 8),
            ],
            [
                'id' => 45,
                'name' => 'Roberta Siqueira',
                'email' => 'roberta.siqueira@uol.com.br',
                'avatar' => self::avatar('roberta.siqueira@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(162, 11),
                'canceledAt' => null,
                'opens' => 25,
                'clicks' => 10,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 46,
                'name' => 'Igor Sampaio',
                'email' => 'igor.sampaio@protonmail.com',
                'avatar' => self::avatar('igor.sampaio@protonmail.com'),
                'status' => 'cancelado',
                'plan' => 'mensal',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(158, 11),
                'canceledAt' => self::daysAgo(41, 16),
                'opens' => 11,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(48, 8),
            ],
            [
                'id' => 47,
                'name' => 'Vanessa Aguiar',
                'email' => 'vanessa.aguiar@gmail.com',
                'avatar' => self::avatar('vanessa.aguiar@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto', 'sp'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(153, 11),
                'canceledAt' => null,
                'opens' => 18,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(12, 8),
            ],
            [
                'id' => 48,
                'name' => 'Lucas Portela',
                'email' => 'lucas.portela@empresa.com.br',
                'avatar' => self::avatar('lucas.portela@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(149, 11),
                'canceledAt' => null,
                'opens' => 14,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(26, 8),
            ],
            [
                'id' => 49,
                'name' => 'Simone Rangel',
                'email' => 'simone.rangel@outlook.com',
                'avatar' => self::avatar('simone.rangel@outlook.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(144, 11),
                'canceledAt' => null,
                'opens' => 29,
                'clicks' => 14,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 50,
                'name' => 'Antônio Meireles',
                'email' => 'antonio.meireles@gmail.com',
                'avatar' => self::avatar('antonio.meireles@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(140, 11),
                'canceledAt' => null,
                'opens' => 10,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(44, 8),
            ],
            [
                'id' => 51,
                'name' => 'Paula Brandão',
                'email' => 'paula.brandao@me.com',
                'avatar' => self::avatar('paula.brandao@me.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design', 'rj'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(135, 11),
                'canceledAt' => null,
                'opens' => 24,
                'clicks' => 9,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 52,
                'name' => 'Guilherme Sá',
                'email' => 'guilherme.sa@uol.com.br',
                'avatar' => self::avatar('guilherme.sa@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(131, 11),
                'canceledAt' => null,
                'opens' => 15,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(15, 8),
            ],
            [
                'id' => 53,
                'name' => 'Letícia Vargas',
                'email' => 'leticia.vargas@gmail.com',
                'avatar' => self::avatar('leticia.vargas@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(126, 11),
                'canceledAt' => null,
                'opens' => 17,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(9, 8),
            ],
            [
                'id' => 54,
                'name' => 'Nelson Ribas',
                'email' => 'nelson.ribas@protonmail.com',
                'avatar' => self::avatar('nelson.ribas@protonmail.com'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(122, 11),
                'canceledAt' => self::daysAgo(33, 16),
                'opens' => 5,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(40, 8),
            ],
            [
                'id' => 55,
                'name' => 'Adriana Falcão',
                'email' => 'adriana.falcao@outlook.com',
                'avatar' => self::avatar('adriana.falcao@outlook.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['produto', 'sp'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(117, 11),
                'canceledAt' => null,
                'opens' => 21,
                'clicks' => 8,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 56,
                'name' => 'Emerson Britto',
                'email' => 'emerson.britto@empresa.com.br',
                'avatar' => self::avatar('emerson.britto@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(113, 11),
                'canceledAt' => null,
                'opens' => 12,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(20, 8),
            ],
            [
                'id' => 57,
                'name' => 'Yasmin Castro',
                'email' => 'yasmin.castro@gmail.com',
                'avatar' => self::avatar('yasmin.castro@gmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['design', 'fundador'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(108, 11),
                'canceledAt' => null,
                'opens' => 26,
                'clicks' => 12,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 58,
                'name' => 'Fernando Leal',
                'email' => 'fernando.leal@me.com',
                'avatar' => self::avatar('fernando.leal@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(104, 11),
                'canceledAt' => null,
                'opens' => 13,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(18, 8),
            ],
            [
                'id' => 59,
                'name' => 'Michele Prates',
                'email' => 'michele.prates@uol.com.br',
                'avatar' => self::avatar('michele.prates@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(99, 11),
                'canceledAt' => null,
                'opens' => 16,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(7, 8),
            ],
            [
                'id' => 60,
                'name' => 'Rogério Bandeira',
                'email' => 'rogerio.bandeira@gmail.com',
                'avatar' => self::avatar('rogerio.bandeira@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['dev', 'rj'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(95, 11),
                'canceledAt' => null,
                'opens' => 19,
                'clicks' => 7,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 61,
                'name' => 'Clarice Monteiro',
                'email' => 'clarice.monteiro@outlook.com',
                'avatar' => self::avatar('clarice.monteiro@outlook.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(90, 11),
                'canceledAt' => null,
                'opens' => 14,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(11, 8),
            ],
            [
                'id' => 62,
                'name' => 'Wagner Estrela',
                'email' => 'wagner.estrela@protonmail.com',
                'avatar' => self::avatar('wagner.estrela@protonmail.com'),
                'status' => 'rejeitado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(86, 11),
                'canceledAt' => null,
                'opens' => 0,
                'clicks' => 0,
                'lastOpenAt' => null,
            ],
            [
                'id' => 63,
                'name' => 'Amanda Perez',
                'email' => 'amanda.perez@gmail.com',
                'avatar' => self::avatar('amanda.perez@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(81, 11),
                'canceledAt' => null,
                'opens' => 15,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(8, 8),
            ],
            [
                'id' => 64,
                'name' => 'Joaquim Serra',
                'email' => 'joaquim.serra@empresa.com.br',
                'avatar' => self::avatar('joaquim.serra@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(77, 11),
                'canceledAt' => null,
                'opens' => 17,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 65,
                'name' => 'Elaine Bezerra',
                'email' => 'elaine.bezerra@me.com',
                'avatar' => self::avatar('elaine.bezerra@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(72, 11),
                'canceledAt' => null,
                'opens' => 11,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(19, 8),
            ],
            [
                'id' => 66,
                'name' => 'Sandro Vilela',
                'email' => 'sandro.vilela@uol.com.br',
                'avatar' => self::avatar('sandro.vilela@uol.com.br'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(68, 11),
                'canceledAt' => self::daysAgo(24, 16),
                'opens' => 4,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(31, 8),
            ],
            [
                'id' => 67,
                'name' => 'Milena Arruda',
                'email' => 'milena.arruda@gmail.com',
                'avatar' => self::avatar('milena.arruda@gmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['design', 'fundador'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(63, 11),
                'canceledAt' => null,
                'opens' => 18,
                'clicks' => 9,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 68,
                'name' => 'Otto Kessler',
                'email' => 'otto.kessler@outlook.com',
                'avatar' => self::avatar('otto.kessler@outlook.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev', 'rj'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(59, 11),
                'canceledAt' => null,
                'opens' => 9,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(14, 8),
            ],
            [
                'id' => 69,
                'name' => 'Rosana Padilha',
                'email' => 'rosana.padilha@gmail.com',
                'avatar' => self::avatar('rosana.padilha@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['produto'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(54, 11),
                'canceledAt' => null,
                'opens' => 14,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 70,
                'name' => 'Cássio Vidal',
                'email' => 'cassio.vidal@protonmail.com',
                'avatar' => self::avatar('cassio.vidal@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(50, 11),
                'canceledAt' => null,
                'opens' => 10,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(10, 8),
            ],
            [
                'id' => 71,
                'name' => 'Talita Marinho',
                'email' => 'talita.marinho@me.com',
                'avatar' => self::avatar('talita.marinho@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(45, 11),
                'canceledAt' => null,
                'opens' => 11,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 72,
                'name' => 'Everton Godoy',
                'email' => 'everton.godoy@empresa.com.br',
                'avatar' => self::avatar('everton.godoy@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(41, 11),
                'canceledAt' => null,
                'opens' => 6,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(24, 8),
            ],
            [
                'id' => 73,
                'name' => 'Bruna Cordeiro',
                'email' => 'bruna.cordeiro@gmail.com',
                'avatar' => self::avatar('bruna.cordeiro@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(36, 11),
                'canceledAt' => null,
                'opens' => 12,
                'clicks' => 5,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 74,
                'name' => 'Silvio Mendonça',
                'email' => 'silvio.mendonca@uol.com.br',
                'avatar' => self::avatar('silvio.mendonca@uol.com.br'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(32, 11),
                'canceledAt' => self::daysAgo(9, 16),
                'opens' => 3,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(15, 8),
            ],
            [
                'id' => 75,
                'name' => 'Kelly Bonfim',
                'email' => 'kelly.bonfim@outlook.com',
                'avatar' => self::avatar('kelly.bonfim@outlook.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design', 'rj'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(29, 11),
                'canceledAt' => null,
                'opens' => 8,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 76,
                'name' => 'Ivan Lustosa',
                'email' => 'ivan.lustosa@gmail.com',
                'avatar' => self::avatar('ivan.lustosa@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(26, 11),
                'canceledAt' => null,
                'opens' => 5,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(12, 8),
            ],
            [
                'id' => 77,
                'name' => 'Nádia Rebello',
                'email' => 'nadia.rebello@me.com',
                'avatar' => self::avatar('nadia.rebello@me.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador', 'sp'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(23, 11),
                'canceledAt' => null,
                'opens' => 10,
                'clicks' => 6,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 78,
                'name' => 'Tomás Aleixo',
                'email' => 'tomas.aleixo@protonmail.com',
                'avatar' => self::avatar('tomas.aleixo@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(21, 11),
                'canceledAt' => null,
                'opens' => 6,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(7, 8),
            ],
            [
                'id' => 79,
                'name' => 'Verônica Sales',
                'email' => 'veronica.sales@gmail.com',
                'avatar' => self::avatar('veronica.sales@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(18, 11),
                'canceledAt' => null,
                'opens' => 7,
                'clicks' => 3,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 80,
                'name' => 'Alan Quintela',
                'email' => 'alan.quintela@empresa.com.br',
                'avatar' => self::avatar('alan.quintela@empresa.com.br'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['dev'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(16, 11),
                'canceledAt' => null,
                'opens' => 8,
                'clicks' => 4,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 81,
                'name' => 'Heloísa Drummond',
                'email' => 'heloisa.drummond@outlook.com',
                'avatar' => self::avatar('heloisa.drummond@outlook.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(14, 11),
                'canceledAt' => null,
                'opens' => 5,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 82,
                'name' => 'Norberto Cabral',
                'email' => 'norberto.cabral@uol.com.br',
                'avatar' => self::avatar('norberto.cabral@uol.com.br'),
                'status' => 'rejeitado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(12, 11),
                'canceledAt' => null,
                'opens' => 0,
                'clicks' => 0,
                'lastOpenAt' => null,
            ],
            [
                'id' => 83,
                'name' => 'Priscilla Feitosa',
                'email' => 'priscilla.feitosa@gmail.com',
                'avatar' => self::avatar('priscilla.feitosa@gmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['design', 'sp'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(11, 11),
                'canceledAt' => null,
                'opens' => 4,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(5, 8),
            ],
            [
                'id' => 84,
                'name' => 'Alberto Nazário',
                'email' => 'alberto.nazario@me.com',
                'avatar' => self::avatar('alberto.nazario@me.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(9, 11),
                'canceledAt' => null,
                'opens' => 3,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 85,
                'name' => 'Giovana Sarti',
                'email' => 'giovana.sarti@gmail.com',
                'avatar' => self::avatar('giovana.sarti@gmail.com'),
                'status' => 'ativo',
                'plan' => 'mensal',
                'tags' => ['design'],
                'source' => 'evento',
                'joinedAt' => self::daysAgo(8, 11),
                'canceledAt' => null,
                'opens' => 4,
                'clicks' => 2,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 86,
                'name' => 'Ubiratan Melo',
                'email' => 'ubiratan.melo@protonmail.com',
                'avatar' => self::avatar('ubiratan.melo@protonmail.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['dev', 'rj'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(7, 11),
                'canceledAt' => null,
                'opens' => 2,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(6, 8),
            ],
            [
                'id' => 87,
                'name' => 'Dandara Lopes',
                'email' => 'dandara.lopes@outlook.com',
                'avatar' => self::avatar('dandara.lopes@outlook.com'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto'],
                'source' => 'indicacao',
                'joinedAt' => self::daysAgo(6, 11),
                'canceledAt' => null,
                'opens' => 3,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(3, 8),
            ],
            [
                'id' => 88,
                'name' => 'Ezequiel Roso',
                'email' => 'ezequiel.roso@empresa.com.br',
                'avatar' => self::avatar('ezequiel.roso@empresa.com.br'),
                'status' => 'cancelado',
                'plan' => 'gratis',
                'tags' => ['dev'],
                'source' => 'importado',
                'joinedAt' => self::daysAgo(5, 11),
                'canceledAt' => self::daysAgo(2, 16),
                'opens' => 1,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(4, 8),
            ],
            [
                'id' => 89,
                'name' => 'Sabrina Klein',
                'email' => 'sabrina.klein@gmail.com',
                'avatar' => self::avatar('sabrina.klein@gmail.com'),
                'status' => 'ativo',
                'plan' => 'anual',
                'tags' => ['fundador', 'design'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(4, 11),
                'canceledAt' => null,
                'opens' => 2,
                'clicks' => 1,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
            [
                'id' => 90,
                'name' => 'Matheus Vergara',
                'email' => 'matheus.vergara@uol.com.br',
                'avatar' => self::avatar('matheus.vergara@uol.com.br'),
                'status' => 'ativo',
                'plan' => 'gratis',
                'tags' => ['produto', 'sp'],
                'source' => 'site',
                'joinedAt' => self::daysAgo(2, 11),
                'canceledAt' => null,
                'opens' => 1,
                'clicks' => 0,
                'lastOpenAt' => self::daysAgo(2, 8),
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function segments(): array
    {
        return self::$cache['segments'] ??= [
            [
                'id' => 1,
                'name' => 'Quem apoia',
                'color' => '#465fff',
                'conditions' => [
                    ['field' => 'plano', 'operator' => 'diferente', 'value' => 'gratis'],
                    ['field' => 'status', 'operator' => 'igual', 'value' => 'ativo'],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Leitores engajados',
                'color' => '#12b76a',
                'conditions' => [
                    ['field' => 'abriu', 'operator' => 'ultimos-dias', 'value' => '30'],
                    ['field' => 'status', 'operator' => 'igual', 'value' => 'ativo'],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Chegaram esta semana',
                'color' => '#f79009',
                'conditions' => [
                    ['field' => 'inscricao', 'operator' => 'ultimos-dias', 'value' => '7'],
                ],
            ],
            [
                'id' => 4,
                'name' => 'Time de produto',
                'color' => '#0ba5ec',
                'conditions' => [
                    ['field' => 'tags', 'operator' => 'contem', 'value' => 'produto'],
                    ['field' => 'status', 'operator' => 'igual', 'value' => 'ativo'],
                ],
            ],
            [
                'id' => 5,
                'name' => 'Veio de evento',
                'color' => '#f04438',
                'conditions' => [
                    ['field' => 'origem', 'operator' => 'igual', 'value' => 'evento'],
                ],
            ],
        ];
    }

    /** 16 campanhas — 10 enviadas, 2 agendadas, 4 rascunhos. */
    /** @return array<int,array<string,mixed>> */
    public static function campaigns(): array
    {
        return self::$cache['campaigns'] ??= [
            [
                'id' => 1,
                'slug' => 'a-lista-vale-mais-que-o-trafego',
                'title' => 'A lista vale mais que o tráfego',
                'subject' => 'A lista vale mais que o tráfego',
                'preheader' => 'Por que 300 e-mails valem mais do que 30 mil visitas que passam e somem.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(168, 9),
                'sent' => 24,
                'opened' => 15,
                'clicked' => 5,
                'unsubscribed' => 0,
                'bounced' => 1,
                'series' => 'Edição semanal',
                'tags' => ['audiencia', 'estrategia'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Passei três anos otimizando título de post para o buscador. No mês em que o algoritmo mudou, metade do tráfego evaporou em uma tarde. A lista de e-mail não mudou uma linha.',
                    ],
                    ['type' => 'heading', 'text' => 'O que uma lista tem que uma audiência alugada não tem'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Você fala com a pessoa sem intermediário decidindo se ela merece ver.',
                            'A caixa de entrada não tem feed infinito competindo pela atenção.',
                            'Se a plataforma cair amanhã, você exporta um CSV e continua.',
                        ],
                    ],
                    ['type' => 'quote', 'text' => 'Tráfego é aluguel. Lista é escritura.'],
                    [
                        'type' => 'paragraph',
                        'text' => 'Não estou dizendo para abandonar o resto. Estou dizendo para tratar cada visita como uma chance de virar endereço, e cada endereço como alguém que pode cancelar a qualquer momento — porque pode.',
                    ],
                    ['type' => 'button', 'label' => 'Assinar o Boletim', 'href' => '/assinar'],
                ],
            ],
            [
                'id' => 2,
                'slug' => 'o-primeiro-mil',
                'title' => 'O primeiro mil',
                'subject' => 'O primeiro mil assinantes é o mais caro',
                'preheader' => 'Sem truque, sem sorteio: como saíram os primeiros mil endereços.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(154, 9),
                'sent' => 29,
                'opened' => 17,
                'clicked' => 6,
                'unsubscribed' => 1,
                'bounced' => 0,
                'series' => 'Edição semanal',
                'tags' => ['audiencia'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Levei catorze meses para chegar aos primeiros mil. Depois, seis meses para os mil seguintes. A parte difícil não é escalar: é começar sem nenhum leitor para indicar você.',
                    ],
                    [
                        'type' => 'image',
                        'seed' => 'edicao-primeiro-mil',
                        'text' => 'A planilha em que eu anotava, à mão, de onde vinha cada inscrição.',
                    ],
                    ['type' => 'heading', 'text' => 'As três fontes que realmente trouxeram gente'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Um texto longo publicado em um fórum onde eu já respondia há anos.',
                            'Duas edições escritas junto com outra newsletter do mesmo tamanho.',
                            'O rodapé da assinatura de e-mail — sem graça, mas constante.',
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Nenhuma delas escala. Todas dependem de aparecer onde as pessoas já estavam conversando sobre o assunto.',
                    ],
                ],
            ],
            [
                'id' => 3,
                'slug' => 'escrever-para-uma-pessoa-so',
                'title' => 'Escrever para uma pessoa só',
                'subject' => 'Escreva para uma pessoa, não para uma lista',
                'preheader' => 'O truque mais barato para melhorar o texto de qualquer edição.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => 2,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(133, 7),
                'sent' => 34,
                'opened' => 21,
                'clicked' => 8,
                'unsubscribed' => 1,
                'bounced' => 1,
                'series' => 'Edição semanal',
                'tags' => ['escrita'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Toda vez que eu escrevo "pessoal" ou "galera", o texto fica pior. A caixa de entrada é um lugar de uma pessoa só, e ninguém abre um e-mail para se sentir parte de uma multidão.',
                    ],
                    ['type' => 'heading', 'text' => 'Escolha um leitor de verdade'],
                    [
                        'type' => 'paragraph',
                        'text' => 'Eu tenho um nome na cabeça quando escrevo: uma leitora que trabalha com produto, tem pouco tempo e desconfia de conselho fácil. Se a frase não convence ela, corto.',
                    ],
                    [
                        'type' => 'quote',
                        'text' => 'Se você não sabe para quem está escrevendo, o texto sai no tom de comunicado interno.',
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Troque "vocês" por "você" e leia em voz alta.',
                            'Corte a primeira frase — quase sempre ela é aquecimento.',
                            'Responda a uma pergunta que alguém realmente te fez esta semana.',
                        ],
                    ],
                    ['type' => 'divider'],
                    [
                        'type' => 'link',
                        'label' => 'O guia de estilo que eu uso há três anos',
                        'href' => 'https://boletim.com/guia-de-estilo',
                        'text' => 'Seis páginas com as regras que eu aplico antes de apertar enviar.',
                    ],
                ],
            ],
            [
                'id' => 4,
                'slug' => 'sete-assuntos-que-salvaram-uma-edicao',
                'title' => 'Sete assuntos que salvaram uma edição',
                'subject' => 'Sete assuntos que salvaram uma edição ruim',
                'preheader' => 'O assunto não conserta o texto, mas decide se ele vai ser lido.',
                'subjectB' => 'A edição era mediana. O assunto salvou.',
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(112, 18),
                'sent' => 41,
                'opened' => 22,
                'clicked' => 7,
                'unsubscribed' => 2,
                'bounced' => 0,
                'series' => 'Edição semanal',
                'tags' => ['escrita', 'metricas'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Testei duas versões de assunto nesta edição. A diferença de abertura foi de nove pontos — mais do que qualquer mudança que eu fiz no corpo do texto no semestre inteiro.',
                    ],
                    ['type' => 'heading', 'text' => 'O que funcionou'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Assunto curto o bastante para caber no celular sem cortar.',
                            'Uma promessa concreta em vez de uma pergunta retórica.',
                            'Nenhum emoji — na minha lista, eles derrubam a abertura.',
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Uma ressalva importante: assunto bom com texto ruim compra uma abertura e perde um leitor. O teste A/B mede a primeira coisa, não a segunda.',
                    ],
                    ['type' => 'button', 'label' => 'Ver o relatório completo', 'href' => '/app/relatorios'],
                ],
            ],
            [
                'id' => 5,
                'slug' => 'o-arquivo-e-o-produto',
                'title' => 'O arquivo é o produto',
                'subject' => 'O seu arquivo é o produto, não o e-mail de hoje',
                'preheader' => 'Edições antigas continuam trazendo gente nova — se estiverem publicadas.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(91, 9),
                'sent' => 48,
                'opened' => 29,
                'clicked' => 11,
                'unsubscribed' => 1,
                'bounced' => 1,
                'series' => 'Fundo de arquivo',
                'tags' => ['estrategia'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Metade das inscrições deste mês veio de três edições publicadas no ano passado. O e-mail de hoje conversa com quem já está aqui; o arquivo conversa com quem ainda não chegou.',
                    ],
                    [
                        'type' => 'image',
                        'seed' => 'edicao-arquivo',
                        'text' => 'A página de arquivo, agrupada por mês, é a segunda mais visitada do site.',
                    ],
                    ['type' => 'heading', 'text' => 'Três coisas que eu mudei no arquivo'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Cada edição virou uma página com endereço próprio e resumo legível.',
                            'Agrupei por mês, porque é assim que as pessoas lembram do que leram.',
                            'Coloquei a caixa de assinatura no fim de cada edição, não só na home.',
                        ],
                    ],
                    [
                        'type' => 'quote',
                        'text' => 'Uma newsletter sem arquivo público é um livro que só existe na estante de quem já comprou.',
                    ],
                    [
                        'type' => 'link',
                        'label' => 'Todas as edições publicadas',
                        'href' => '/edicoes',
                        'text' => 'O arquivo completo, com busca e filtro por série.',
                    ],
                ],
            ],
            [
                'id' => 6,
                'slug' => 'como-eu-cobro-por-uma-newsletter',
                'title' => 'Como eu cobro por uma newsletter',
                'subject' => 'Como eu cobro por uma newsletter (e o que eu erraria de novo)',
                'preheader' => 'Números abertos do primeiro ano de plano pago.',
                'subjectB' => 'Os números do meu primeiro ano cobrando',
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(70, 12),
                'sent' => 55,
                'opened' => 36,
                'clicked' => 16,
                'unsubscribed' => 2,
                'bounced' => 0,
                'series' => 'Edição semanal',
                'tags' => ['dinheiro', 'metricas'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Demorei dois anos para pedir dinheiro. Quando pedi, a conversão foi menor do que eu esperava e a receita, maior — porque quem apoia costuma escolher o plano anual.',
                    ],
                    ['type' => 'heading', 'text' => 'O que eu faria igual'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Manter a edição semanal aberta e cobrar pelo material extra.',
                            'Oferecer o plano anual com desconto claro, sem letra miúda.',
                            'Escrever um e-mail de agradecimento pessoal para cada assinante pago.',
                        ],
                    ],
                    ['type' => 'heading', 'text' => 'O que eu faria diferente'],
                    [
                        'type' => 'paragraph',
                        'text' => 'Eu esperaria menos. A parte difícil não era o preço: era eu me convencer de que valia. Os primeiros vinte apoiadores já estavam prontos para pagar meses antes de eu perguntar.',
                    ],
                    ['type' => 'button', 'label' => 'Conhecer os planos', 'href' => '/assinar'],
                ],
            ],
            [
                'id' => 7,
                'slug' => 'entregabilidade-sem-misterio',
                'title' => 'Entregabilidade sem mistério',
                'subject' => 'Entregabilidade sem mistério',
                'preheader' => 'SPF, DKIM e a lista de higiene que eu rodo todo mês.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => 4,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(56, 7),
                'sent' => 61,
                'opened' => 33,
                'clicked' => 12,
                'unsubscribed' => 1,
                'bounced' => 2,
                'series' => 'Edição semanal',
                'tags' => ['tecnico'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Entregabilidade parece assunto de especialista até você entender que são três registros no DNS e uma rotina de limpeza. Depois disso, vira manutenção.',
                    ],
                    ['type' => 'heading', 'text' => 'O mínimo que precisa estar configurado'],
                    [
                        'type' => 'list',
                        'items' => [
                            'SPF autorizando o serviço que envia em nome do seu domínio.',
                            'DKIM assinando cada mensagem com a chave do domínio.',
                            'DMARC em modo de relatório antes de endurecer a política.',
                        ],
                    ],
                    [
                        'type' => 'quote',
                        'text' => 'Endereço que nunca abriu em seis meses não é assinante: é peso morto que derruba a sua reputação.',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Todo mês eu removo os endereços que rejeitaram duas vezes seguidas e marco como inativo quem não abre há seis meses. A lista encolhe e a taxa de abertura sobe — é a mesma matemática, com um denominador honesto.',
                    ],
                    [
                        'type' => 'link',
                        'label' => 'Checklist de entregabilidade',
                        'href' => 'https://boletim.com/entregabilidade',
                        'text' => 'A lista de verificação que eu rodo antes de cada envio grande.',
                    ],
                ],
            ],
            [
                'id' => 8,
                'slug' => 'uma-pauta-que-se-escreve-sozinha',
                'title' => 'Uma pauta que se escreve sozinha',
                'subject' => 'Uma pauta que se escreve sozinha',
                'preheader' => 'Como eu nunca mais sentei na frente de uma página em branco.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(35, 9),
                'sent' => 68,
                'opened' => 41,
                'clicked' => 15,
                'unsubscribed' => 2,
                'bounced' => 1,
                'series' => 'Edição semanal',
                'tags' => ['escrita', 'rotina'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'A pauta não nasce na hora de escrever. Ela nasce nas respostas dos leitores, nas dúvidas repetidas e nas coisas que eu explico três vezes na mesma semana.',
                    ],
                    [
                        'type' => 'image',
                        'seed' => 'edicao-pauta',
                        'text' => 'O caderno onde as ideias esperam a vez. Nem metade vira edição.',
                    ],
                    ['type' => 'heading', 'text' => 'O ciclo de quatro passos'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Captura: qualquer ideia entra, sem julgamento, com uma frase só.',
                            'Espera: nada é escrito na semana em que foi anotado.',
                            'Prova: se eu não consigo resumir em duas linhas, não está pronto.',
                            'Corte: no fim, tiro 20% do texto — sempre melhora.',
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'A parte que mais me ajudou foi a espera. Ideia boa continua boa em uma semana; ideia empolgante quase sempre esfria sozinha.',
                    ],
                    ['type' => 'divider'],
                    ['type' => 'button', 'label' => 'Ler as edições anteriores', 'href' => '/edicoes'],
                ],
            ],
            [
                'id' => 9,
                'slug' => 'cem-edicoes',
                'title' => 'O que eu aprendi em cem edições',
                'subject' => 'Cem edições depois',
                'preheader' => 'O balanço honesto: o que funcionou, o que eu abandonei.',
                'subjectB' => 'O que eu aprendi escrevendo cem edições',
                'status' => 'enviada',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(21, 21),
                'sent' => 74,
                'opened' => 39,
                'clicked' => 13,
                'unsubscribed' => 1,
                'bounced' => 0,
                'series' => 'Especial',
                'tags' => ['bastidores'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Cem edições é pouco para dar conselho e o suficiente para reconhecer padrão. Este é o balanço, com as partes que não saíram como eu esperava.',
                    ],
                    ['type' => 'heading', 'text' => 'O que eu manteria'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Um dia fixo de envio, mesmo em semana ruim.',
                            'Assinar com o meu nome e responder pessoalmente cada resposta.',
                            'Publicar o arquivo aberto, sem muro.',
                        ],
                    ],
                    ['type' => 'heading', 'text' => 'O que eu abandonei'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Seção de links soltos: dava trabalho e ninguém clicava.',
                            'Edição extra no meio da semana — cansou a lista e a mim.',
                            'Enviar às segundas de manhã: a caixa de entrada está cheia demais.',
                        ],
                    ],
                    [
                        'type' => 'quote',
                        'text' => 'Constância vence intensidade. Cem edições medianas entregues valem mais que dez perfeitas e abandonadas.',
                    ],
                ],
            ],
            [
                'id' => 10,
                'slug' => 'segmentar-nao-e-dividir',
                'title' => 'Segmentar não é dividir',
                'subject' => 'Segmentar não é dividir a lista em pedaços',
                'preheader' => 'Segmento é uma pergunta sobre as pessoas, não uma gaveta.',
                'subjectB' => null,
                'status' => 'enviada',
                'segmentId' => 1,
                'scheduledAt' => null,
                'sentAt' => self::daysAgo(7, 9),
                'sent' => 78,
                'opened' => 50,
                'clicked' => 21,
                'unsubscribed' => 1,
                'bounced' => 1,
                'series' => 'Edição semanal',
                'tags' => ['metricas', 'estrategia'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Segmento não é uma pasta onde você guarda gente. É uma pergunta que a lista responde toda vez que você faz: quem abriu nos últimos trinta dias? Quem chegou por indicação e ainda não clicou em nada?',
                    ],
                    ['type' => 'heading', 'text' => 'Três segmentos que valem o trabalho'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Quem apoia: merece o material extra antes de todo mundo.',
                            'Engajados dos últimos 30 dias: o público de qualquer pedido.',
                            'Sumidos há seis meses: candidatos à sequência de reengajamento.',
                        ],
                    ],
                    [
                        'type' => 'quote',
                        'text' => 'Se o segmento não muda o que você vai escrever, ele não precisa existir.',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'O erro comum é criar quinze segmentos e enviar a mesma coisa para todos. A conta só fecha quando o recorte muda o texto.',
                    ],
                    [
                        'type' => 'link',
                        'label' => 'Como eu monto um segmento',
                        'href' => '/app/segmentos',
                        'text' => 'O construtor de condições, com a contagem atualizando enquanto você mexe.',
                    ],
                ],
            ],
            [
                'id' => 11,
                'slug' => 'cinco-ferramentas-que-eu-uso',
                'title' => 'Cinco ferramentas que eu realmente uso',
                'subject' => 'Cinco ferramentas que eu realmente uso',
                'preheader' => 'Sem lista de cinquenta apps: só o que abre todo dia.',
                'subjectB' => null,
                'status' => 'agendada',
                'segmentId' => null,
                'scheduledAt' => self::daysAgo(-2, 9),
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => 'Edição semanal',
                'tags' => ['rotina'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Toda newsletter de ferramenta lista quarenta aplicativos que o autor abriu uma vez. Esta lista tem cinco, e eu abro todos antes do café.',
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Um editor de texto sem nenhuma barra de formatação.',
                            'Uma planilha com a pauta e a data de cada envio.',
                            'Um leitor de RSS, para não depender do que o feed decide mostrar.',
                            'A caixa de entrada de respostas dos leitores, separada do resto.',
                            'Um cronômetro de 50 minutos, que é o meu bloco de escrita.',
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Se alguma delas sumisse amanhã, eu trocaria por outra parecida em uma tarde. É esse o ponto: nenhuma é insubstituível, e nenhuma escreve por mim.',
                    ],
                ],
            ],
            [
                'id' => 12,
                'slug' => 'o-boletim-de-meio-de-mes',
                'title' => 'O boletim de meio de mês',
                'subject' => 'O que eu li e guardei neste mês',
                'preheader' => 'Seis leituras que sobreviveram à segunda lida.',
                'subjectB' => null,
                'status' => 'agendada',
                'segmentId' => 2,
                'scheduledAt' => self::daysAgo(3, 9),
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => 'Fundo de arquivo',
                'tags' => ['leituras'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Guardo tudo que leio em uma pasta e volto no fim do mês. O que ainda parece bom na segunda leitura entra aqui; o resto some sem cerimônia.',
                    ],
                    ['type' => 'heading', 'text' => 'As leituras do mês'],
                    [
                        'type' => 'list',
                        'items' => [
                            'Um ensaio sobre por que produto bom envelhece devagar.',
                            'Um relato de migração de banco de dados contado sem heroísmo.',
                            'Uma entrevista antiga que envelheceu melhor do que a maioria.',
                        ],
                    ],
                    [
                        'type' => 'link',
                        'label' => 'A pasta pública de leituras',
                        'href' => 'https://boletim.com/leituras',
                        'text' => 'Tudo que entrou na pasta, inclusive o que não virou edição.',
                    ],
                ],
            ],
            [
                'id' => 13,
                'slug' => 'a-economia-de-uma-newsletter-paga',
                'title' => 'A economia de uma newsletter paga',
                'subject' => 'Quanto custa manter uma newsletter paga',
                'preheader' => 'Custo por envio, imposto e o que sobra no fim do mês.',
                'subjectB' => null,
                'status' => 'rascunho',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => 'Especial',
                'tags' => ['dinheiro'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Rascunho: abrir a planilha de custos do ano e explicar cada linha, incluindo a parte chata de imposto e taxa de pagamento.',
                    ],
                    [
                        'type' => 'list',
                        'items' => ['Custo por mil envios', 'Taxa do meio de pagamento', 'Imposto e contador'],
                    ],
                ],
            ],
            [
                'id' => 14,
                'slug' => 'entrevista-com-quem-cancelou',
                'title' => 'Entrevista com quem cancelou',
                'subject' => 'Eu liguei para quem cancelou a assinatura',
                'preheader' => 'Cinco conversas com quem saiu — e o que elas ensinaram.',
                'subjectB' => null,
                'status' => 'rascunho',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => null,
                'tags' => ['bastidores', 'metricas'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Rascunho: transcrever as cinco conversas e separar o que é reclamação de frequência do que é reclamação de conteúdo.',
                    ],
                ],
            ],
            [
                'id' => 15,
                'slug' => 'o-guia-de-boas-vindas',
                'title' => 'O guia de boas-vindas',
                'subject' => 'Bem-vinda ao Boletim — comece por aqui',
                'preheader' => 'As três edições que explicam o resto.',
                'subjectB' => null,
                'status' => 'rascunho',
                'segmentId' => 3,
                'scheduledAt' => null,
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => null,
                'tags' => ['onboarding'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Rascunho da primeira mensagem da sequência de boas-vindas: apresentar a publicação em três parágrafos e indicar as edições de entrada.',
                    ],
                    [
                        'type' => 'button',
                        'label' => 'Ler a edição de estreia',
                        'href' => '/edicao/a-lista-vale-mais-que-o-trafego',
                    ],
                ],
            ],
            [
                'id' => 16,
                'slug' => 'numeros-abertos-de-2026',
                'title' => 'Números abertos de 2026',
                'subject' => 'Os números abertos do Boletim em 2026',
                'preheader' => 'Assinantes, receita, abertura e o que eu errei.',
                'subjectB' => null,
                'status' => 'rascunho',
                'segmentId' => null,
                'scheduledAt' => null,
                'sentAt' => null,
                'sent' => 0,
                'opened' => 0,
                'clicked' => 0,
                'unsubscribed' => 0,
                'bounced' => 0,
                'series' => 'Especial',
                'tags' => ['metricas', 'dinheiro'],
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Rascunho: publicar o relatório anual com os números crus, do jeito que eu gostaria de ter lido quando comecei.',
                    ],
                    [
                        'type' => 'image',
                        'seed' => 'edicao-numeros-abertos',
                        'text' => 'Sugestão de capa para a edição de balanço.',
                    ],
                ],
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function automations(): array
    {
        return self::$cache['automations'] ??= [
            [
                'id' => 1,
                'name' => 'Boas-vindas em três atos',
                'trigger' => 'inscricao',
                'active' => true,
                'steps' => [
                    [
                        'id' => 1,
                        'waitDays' => 0,
                        'campaignTitle' => 'Bem-vinda ao Boletim',
                        'subject' => 'Você está dentro — comece por aqui',
                        'sent' => 88,
                        'opened' => 71,
                    ],
                    [
                        'id' => 2,
                        'waitDays' => 3,
                        'campaignTitle' => 'As três edições de entrada',
                        'subject' => 'Se você só ler três edições, leia estas',
                        'sent' => 82,
                        'opened' => 54,
                    ],
                    [
                        'id' => 3,
                        'waitDays' => 7,
                        'campaignTitle' => 'Me conta o que você faz',
                        'subject' => 'Uma pergunta rápida (é sério, é rápida)',
                        'sent' => 76,
                        'opened' => 41,
                    ],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Obrigada por apoiar',
                'trigger' => 'plano-pago',
                'active' => true,
                'steps' => [
                    [
                        'id' => 1,
                        'waitDays' => 0,
                        'campaignTitle' => 'Obrigada, de verdade',
                        'subject' => 'Obrigada por apoiar o Boletim',
                        'sent' => 29,
                        'opened' => 27,
                    ],
                    [
                        'id' => 2,
                        'waitDays' => 14,
                        'campaignTitle' => 'O material extra de apoiador',
                        'subject' => 'O arquivo completo e as anotações de bastidor',
                        'sent' => 27,
                        'opened' => 21,
                    ],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Reengajar quem sumiu',
                'trigger' => 'tag',
                'active' => false,
                'steps' => [
                    [
                        'id' => 1,
                        'waitDays' => 0,
                        'campaignTitle' => 'Faz tempo que a gente não se fala',
                        'subject' => 'Ainda quer receber o Boletim?',
                        'sent' => 34,
                        'opened' => 12,
                    ],
                    [
                        'id' => 2,
                        'waitDays' => 5,
                        'campaignTitle' => 'A melhor edição do semestre',
                        'subject' => 'Se for para ler uma só, que seja esta',
                        'sent' => 31,
                        'opened' => 9,
                    ],
                    [
                        'id' => 3,
                        'waitDays' => 10,
                        'campaignTitle' => 'Última chamada',
                        'subject' => 'Vou tirar o seu e-mail da lista',
                        'sent' => 28,
                        'opened' => 7,
                    ],
                ],
            ],
        ];
    }

    // ─── Lookups ────────────────────────────────────────────────────────────

    /** @return array<string,mixed>|null */
    public static function campaignById(int $id): ?array
    {
        foreach (self::campaigns() as $c) {
            if ($c['id'] === $id) {
                return $c;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function campaignBySlug(string $slug): ?array
    {
        foreach (self::campaigns() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function segmentById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::segments() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function subscriberById(int $id): ?array
    {
        foreach (self::subscribers() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }

        return null;
    }

    // ─── Taxas: sempre derivadas, nunca gravadas ────────────────────────────

    /** Divisão segura: `null` quando não há denominador (rascunho, por exemplo). */
    private static function ratio(int $part, int $total): ?float
    {
        if ($total <= 0) {
            return null;
        }

        return $part / $total;
    }

    /**
     * Todas as taxas de uma campanha. Campanha não enviada devolve `null` em
     * tudo — a interface mostra "—" em vez de 0%.
     *
     * @param  array<string,mixed>  $c
     * @return array{openRate:?float,clickRate:?float,ctor:?float,unsubRate:?float,bounceRate:?float}
     */
    public static function rates(array $c): array
    {
        if ($c['status'] !== 'enviada' || $c['sent'] <= 0) {
            return ['openRate' => null, 'clickRate' => null, 'ctor' => null, 'unsubRate' => null, 'bounceRate' => null];
        }

        return [
            'openRate' => self::ratio($c['opened'], $c['sent']),
            'clickRate' => self::ratio($c['clicked'], $c['sent']),
            'ctor' => self::ratio($c['clicked'], $c['opened']),
            'unsubRate' => self::ratio($c['unsubscribed'], $c['sent']),
            'bounceRate' => self::ratio($c['bounced'], $c['sent']),
        ];
    }

    /** Agendada com data no passado — estado derivado, não gravado. */
    /** @param  array<string,mixed>  $c */
    public static function isLate(array $c): bool
    {
        return $c['status'] === 'agendada'
            && $c['scheduledAt'] !== null
            && strtotime($c['scheduledAt']) < time();
    }

    // ─── Listas de campanhas ────────────────────────────────────────────────

    /**
     * Edições publicadas — é o que o site público mostra.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function publishedCampaigns(): array
    {
        $list = array_values(array_filter(
            self::campaigns(),
            fn ($c) => $c['status'] === 'enviada' && $c['sentAt'] !== null
        ));
        usort($list, fn ($a, $b) => strtotime($b['sentAt']) <=> strtotime($a['sentAt']));

        return $list;
    }

    /**
     * @param  array<int,array<string,mixed>>  $list
     * @return array<int,array<string,mixed>>
     */
    public static function campaignsByStatus(string $status): array
    {
        return array_values(array_filter(self::campaigns(), fn ($c) => $c['status'] === $status));
    }

    /** Séries usadas nas edições (para o filtro do arquivo). */
    /** @return array<int,string> */
    public static function allSeries(): array
    {
        $out = [];
        foreach (self::campaigns() as $c) {
            if ($c['series'] && ! in_array($c['series'], $out, true)) {
                $out[] = $c['series'];
            }
        }
        sort($out, SORT_LOCALE_STRING);

        return $out;
    }

    /** @return array<int,string> */
    public static function allCampaignTags(): array
    {
        $out = [];
        foreach (self::campaigns() as $c) {
            foreach ($c['tags'] as $t) {
                if (! in_array($t, $out, true)) {
                    $out[] = $t;
                }
            }
        }
        sort($out, SORT_LOCALE_STRING);

        return $out;
    }

    /**
     * Edições da mesma série (ou com tag em comum), fora a atual.
     *
     * @param  array<string,mixed>  $current
     * @return array<int,array<string,mixed>>
     */
    public static function relatedCampaigns(array $current, int $limit = 3): array
    {
        $published = array_values(array_filter(
            self::publishedCampaigns(),
            fn ($c) => $c['id'] !== $current['id']
        ));
        $score = function (array $c) use ($current): int {
            $s = ($c['series'] && $c['series'] === $current['series']) ? 10 : 0;

            return $s + count(array_intersect($c['tags'], $current['tags']));
        };
        usort($published, fn ($a, $b) => $score($b) <=> $score($a));

        return array_slice($published, 0, $limit);
    }

    // ─── Corpo em blocos ────────────────────────────────────────────────────

    /** @param  array<int,array<string,mixed>>  $blocks */
    public static function blockWords(array $blocks): int
    {
        $total = 0;
        foreach ($blocks as $b) {
            $parts = [$b['text'] ?? '', $b['label'] ?? ''];
            foreach ($b['items'] ?? [] as $item) {
                $parts[] = $item;
            }
            $text = trim(implode(' ', $parts));
            if ($text !== '') {
                $total += count(array_filter(preg_split('/\s+/', $text) ?: []));
            }
        }

        return $total;
    }

    /** Tempo de leitura da edição, a 200 palavras por minuto. */
    /** @param  array<int,array<string,mixed>>  $blocks */
    public static function readingMinutes(array $blocks): int
    {
        return max(1, (int) round(self::blockWords($blocks) / 200));
    }

    /** Primeiro parágrafo (cortado) — usado como resumo nos cartões. */
    /** @param  array<int,array<string,mixed>>  $blocks */
    public static function excerptFromBlocks(array $blocks, int $max = 160): string
    {
        $text = '';
        foreach ($blocks as $b) {
            if ($b['type'] === 'paragraph' && trim($b['text'] ?? '') !== '') {
                $text = trim($b['text']);
                break;
            }
        }
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return preg_replace('/\s+\S*$/u', '', mb_substr($text, 0, $max)).'…';
    }

    /** Todos os links clicáveis do corpo (blocos `link` e `button`). */
    /**
     * @param  array<int,array<string,mixed>>  $blocks
     * @return array<int,array{href:string,label:string}>
     */
    public static function bodyLinks(array $blocks): array
    {
        $out = [];
        foreach ($blocks as $b) {
            if (($b['type'] === 'link' || $b['type'] === 'button') && ! empty($b['href'])) {
                $out[] = ['href' => $b['href'], 'label' => $b['label'] ?? $b['href']];
            }
        }

        return $out;
    }

    // ─── Assinantes ─────────────────────────────────────────────────────────

    /** @return array<int,array<string,mixed>> */
    public static function activeSubscribers(): array
    {
        return array_values(array_filter(self::subscribers(), fn ($s) => $s['status'] === 'ativo'));
    }

    /** Receita recorrente mensal: mensalidade cheia + anuidade dividida por 12. */
    public static function monthlyRevenue(): float
    {
        $price = [];
        foreach (self::plans() as $p) {
            $price[$p['id']] = $p['price'];
        }
        $total = 0.0;
        foreach (self::activeSubscribers() as $s) {
            if ($s['plan'] === 'mensal') {
                $total += $price['mensal'];
            } elseif ($s['plan'] === 'anual') {
                $total += $price['anual'] / 12;
            }
        }

        return $total;
    }

    // ─── Slug ───────────────────────────────────────────────────────────────

    private const ACCENTS = [
        'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n', 'ý' => 'y',
    ];

    /** Slug simples — mesma normalização do gêmeo React (NFD + remoção de marcas). */
    public static function slugify(string $value): string
    {
        $decomposed = class_exists(\Normalizer::class)
            ? (\Normalizer::normalize($value, \Normalizer::FORM_D) ?: $value)
            : strtr(mb_strtolower($value), self::ACCENTS);
        $ascii = preg_replace('/\p{Mn}/u', '', $decomposed) ?? $value;
        $slug = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower($ascii));

        return trim((string) $slug, '-');
    }
}
