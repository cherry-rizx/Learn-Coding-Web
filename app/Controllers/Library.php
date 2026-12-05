<?php

namespace App\Controllers;

use App\Models\MaterialCardModel;
use App\Services\CurriculumService;

// Perpustakaan materi: kartu hanya dari level yang sudah terbuka, level terkunci tampil sebagai baris ringkas
class Library extends BaseController
{
    public function index()
    {
        $map = (new CurriculumService())->map($this->userId(), $this->user()?->ingroup('admin') ?? false);
        $ids = [];

        foreach ($map as $chapter) {
            foreach ($chapter['levels'] as $level) {
                if ($level['unlocked']) {
                    $ids[] = (int) $level['id'];
                }
            }
        }

        $cardsByLevel = [];
        $cards        = $ids === [] ? [] : model(MaterialCardModel::class)
            ->whereIn('level_id', $ids)
            ->orderBy('level_id')
            ->orderBy('order_no')
            ->findAll();

        foreach ($cards as $card) {
            $cardsByLevel[(int) $card['level_id']][] = $card;
        }

        // Bab aktif = bab yang memuat level "sekarang", kalau tidak ada pakai bab terbuka terakhir
        $current       = null;
        $activeChapter = null;
        $totalCards    = count($cards);

        foreach ($map as $chapter) {
            if ($chapter['unlocked']) {
                $activeChapter = $chapter['slug'];
            }
            foreach ($chapter['levels'] as $level) {
                if ($level['is_current'] && $current === null) {
                    $current       = $level;
                    $activeChapter = $chapter['slug'];
                }
            }
        }

        return $this->render('library/index', [
            'map'           => $map,
            'cardsByLevel'  => $cardsByLevel,
            'totalCards'    => $totalCards,
            'current'       => $current,
            'activeChapter' => $activeChapter,
            'focus'         => (int) ($this->request->getGet('level') ?? 0),
        ]);
    }
}
