<?php

namespace App\Models;

use App\Entities\Project;

class ProjectModel
{
    /** @return Project[] */
    public function all(): array
    {
        return [
            new Project('AgriStock', 'Inventory and warehouse system', 'Web-based inventory and warehouse management for Concepcion Agricultural Supply.', ['PHP', 'MySQL']),
            new Project('MegaPharm', 'Pharmacy management system', 'Web-based system for Megalife pharmacy with admin and staff roles.', ['MySQL', 'Web']),
            new Project('Barangay Records System', 'Resident records', 'Issues residency, indigency and clearance certificates and keeps resident records.', ['PHP', 'MySQL']),
            new Project('Org Membership System', 'School organization tool', 'Students join organizations and officers approve members from a simple dashboard.', ['PHP', 'MySQL']),
            new Project('Library Management System', 'Desktop app', 'Java library system built as the final requirement for Programming NC III.', ['Java']),
new Project('Team Portfolio', 'Website', 'Our portfolio built with CodeIgniter 4.', ['PHP', 'Bootstrap']),
        ];
    }

    /** @return Project[] */
    public function featured(int $count = 3): array
    {
        return array_slice($this->all(), 0, $count);
    }
}
