<?php

namespace App\Controllers;

use App\Models\SubmissionModel;
use App\Services\CurriculumService;
use App\Services\RankService;

// Profil: ringkasan akun, progres per bab, dan lencana yang dihitung dari progres asli
class Profile extends BaseController
{
    public function index()
    {
        $user       = $this->user();
        $isAdmin    = $user?->ingroup('admin') ?? false;
        $curriculum = new CurriculumService();
        $map        = $curriculum->map($this->userId(), $isAdmin);
        $summary    = $curriculum->summary($map);
        $works      = count(model(SubmissionModel::class)->portfolio($this->userId()));

        $bossPassed = 0;
        $perfect    = 0;
        $bosses     = 0;

        foreach ($map as $chapter) {
            foreach ($chapter['levels'] as $level) {
                if ($level['type'] !== 'quiz') {
                    $bosses++;
                    $bossPassed += $level['state'] === 'passed' ? 1 : 0;
                }
                $perfect += $level['best_stars'] === 3 ? 1 : 0;
            }
        }

        $badges = [
            ['footprints', 'play', 'Langkah Pertama', 'Lulus 1 level', $summary['passed_levels'] >= 1],
            ['perfect', 'sparkle', 'Bintang Sempurna', '3 bintang di 1 level', $perfect >= 1],
            ['boss', 'sword', 'Penakluk Boss', 'Kalahkan 1 boss', $bossPassed >= 1],
            ['diligent', 'bolt', 'Rajin Ngoding', 'Lulus 10 level', $summary['passed_levels'] >= 10],
        ];

        return $this->render('profile/index', [
            'map'     => $map,
            'summary' => $summary,
            'rank'    => (int) $user->is_guest === 1 ? null : (new RankService())->rankOf($this->userId()),
            'works'   => $works,
            'bosses'  => $bosses,
            'badges'  => $badges,
        ]);
    }
}
