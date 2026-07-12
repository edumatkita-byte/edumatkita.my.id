<?php

namespace App\Plugins\certificate;

use App\Module\PluginBase;

class certificatePlugin extends PluginBase
{
    public $name = 'Certificate Plugin';
    public $slug = 'certificate';
    public $description = 'Plugin untuk menghasilkan dan mengelola sertifikat penyelesaian kursus';
    public $author = 'LMS Developer';
    public $author_url = '';
    public $url = '';
    public $version = '1.0.0';
    public $lms_version = '1.0.0';

    public function boot()
    {
        $this->enableViews('views');
        $this->enableRoutes('routes.php');
    }
}
