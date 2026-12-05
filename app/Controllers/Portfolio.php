<?php

namespace App\Controllers;

use App\Models\SubmissionModel;
use App\Services\CurriculumService;

// Portofolio: submit lulus terakhir per level boss + target boss berikutnya
class Portfolio extends BaseController
{
    public function index()
    {
        $map     = (new CurriculumService())->map($this->userId(), $this->user()?->ingroup('admin') ?? false);
        $bosses  = 0;
        $targets = [];

        foreach ($map as $chapter) {
            $passedBefore = 0;

            foreach ($chapter['levels'] as $level) {
                if ($level['type'] !== 'quiz') {
                    $bosses++;

                    if ($level['state'] !== 'passed' && count($targets) < 3) {
                        $targets[] = [
                            'chapter' => $chapter,
                            'level'   => $level,
                            'done'    => $passedBefore, // level lulus sebelum boss ini di bab yang sama
                            'need'    => (int) $level['level_no'] - 1,
                        ];
                    }
                }

                $passedBefore += $level['state'] === 'passed' ? 1 : 0;
            }
        }

        return $this->render('portfolio/index', [
            'items'   => model(SubmissionModel::class)->portfolio($this->userId()),
            'bosses'  => $bosses,
            'targets' => $targets,
        ]);
    }
}
