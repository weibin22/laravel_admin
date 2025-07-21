<?php

namespace App\Admin\Repositories;

use App\Models\ArtInfo as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class ArtInfo extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
