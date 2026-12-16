<?php

namespace App\Models;

use App\Entities\Member;

/** Sample data (no database needed). Edit the members here. */
class MemberModel
{
    /** @return Member[] */
    public function all(): array
    {
        return [
            new Member(
                'Achilles Francisco', 'Student Developer',
                'BSIS-3B humble student who enjoys vibe coding, from scratch to output HAHA.',
                'img/members/achilles.jpg',
                ['PHP', 'CodeIgniter 4', 'MySQL', 'Java', 'Bootstrap'],
                'https://github.com/Franciscoaki21',
                'Controllers, Models and OOP classes',
            ),
            new Member(
                'Jessa Muares', 'Student Developer',
                'BSIS-3B student with a passion for web development and user experience design.',
                'img/members/jessa.jpg',
                ['HTML', 'CSS', 'JavaScript', 'MySQL', 'UI Design'],
                'https://github.com/Jssamy056',
                'Views, interface and CSS',
            ),
        ];
    }
}
