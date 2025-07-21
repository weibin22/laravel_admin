<?php

namespace App\Admin\Repositories;

use App\Models\Hui as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Hui extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
