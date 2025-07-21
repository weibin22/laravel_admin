<?php

namespace App\Admin\Repositories;

use App\Models\ArtType as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class ArtType extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
