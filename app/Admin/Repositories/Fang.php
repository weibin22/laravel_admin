<?php

namespace App\Admin\Repositories;

use App\Models\Fang as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Fang extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
