<?php

namespace App\Admin\Repositories;

use App\Models\ArtDt as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class ArtDt extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
