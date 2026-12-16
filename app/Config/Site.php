<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/** Site-wide text. Edit here, not in the views. */
class Site extends BaseConfig
{
    public string $team    = 'BSIS-3B Dev Duo';
    public string $school  = 'City College of Calapan';
    public string $program = 'BS Information Systems';
    public string $section = 'BSIS-3B';
    public string $subject = 'WEB 3';

    // Source: https://ccc-dlc.cityofcalapan.gov.ph/vmp.php
    public string $vmpSource = 'https://ccc-dlc.cityofcalapan.gov.ph/vmp.php';
    public string $vision    = 'Center of Inclusive Education in Building Discipline and Good Character for God and Humanity';

    public string $missionIntro = 'In the pursuit of the vision of the City College of Calapan as an educational institution subscribing to the total development of the youth, the following are the mission statements of the City College of Calapan:';
    public array $mission = [
        'To foster the intellectual, moral, social, and creative life of its students through quality, accessible and affordable education.',
        'To provide for a general education that will develop the whole human personality and seek to create a cultural environment that will prepare him to be professionally competent for life.',
        'To foster awareness of the socio-economic situation, a commitment to its improvement, the development of Civil and Social Responsibility and Discipline.',
        'To provide training and experiences in the sciences and professions.',
        'To enhance the promotion of our cultural values and foster social awareness and responsiveness towards the upliftment of the youths of Calapan.',
    ];

    public string $philosophy = 'We create possibilities for lifelong learning.';
    public string $coreValues = 'Discipline, Literacy, Competency';
}
