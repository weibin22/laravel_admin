<?php

namespace App\Admin\Repositories;

use App\Models\ArtGw as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class ArtGw extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
