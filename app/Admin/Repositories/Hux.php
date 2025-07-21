<?php

namespace App\Admin\Repositories;

use App\Models\Hux as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Hux extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
