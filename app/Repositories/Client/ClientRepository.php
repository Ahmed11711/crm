<?php

namespace App\Repositories\Client;

use App\Repositories\Client\ClientRepositoryInterface;
use App\Repositories\BaseRepository\BaseRepository;
use App\Models\Client;

/**
 * Class ClientRepository
 * @package App\Repositories\Client
 */
class ClientRepository extends BaseRepository implements ClientRepositoryInterface
{
    /**
     * ClientRepository constructor.
     *
     * @param Client $model
     */
    public function __construct(Client $model)
    {
        parent::__construct($model);
    }
}