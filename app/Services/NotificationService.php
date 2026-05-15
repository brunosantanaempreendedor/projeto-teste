<?php

namespace App\Services;

use App\Models\Notification as Model;
use Exception;

class NotificationService
{
    protected $data;

    public function __construct(Model $data)
    {
        $this->data = $data;
    }

    /**
     * Find all datas with optional filters.
     *
     * @param array|false $params
     * @return mixed
     */
    public function findAll($params = false)
    {
        try {
            $query = $this->data->with('user', 'account');

            if ($params) {
                if (isset($params['email'])) {
                    $query = $query->where('email', $params['email']);
                }

                if (isset($params['document'])) {
                    $query = $query->where('document', $params['document']);
                }

                if (isset($params['limit'])) {
                    $query = $query->limit($params['limit']);
                }
            }

            return $query->orderByDesc('created_at')->get();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Find data by UUID.
     *
     * @param string $uuid
     * @return mixed
     */
    public function findById($uuid)
    {
        try {
            return $this->data->whereUuid($uuid)->with('user', 'account')->first();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Create a new data.
     *
     * @param array $request
     * @return mixed
     */
    public function store($request)
    {
        try {
            $data = $this->data->create($request);
            return $data;
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Update an data.
     *
     * @param string $uuid
     * @param array $request
     * @return mixed
     */
    public function update($uuid, $request)
    {
        try {
            $data = $this->data->whereUuid($uuid)->first();

            if (!$data) {
                throw new Exception('data not found');
            }

            $data->update($request);
            return $data->fresh();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Delete an data (soft delete).
     *
     * @param string $uuid
     * @return mixed
     */
    public function destroy($uuid)
    {
        try {
            $data = $this->data->whereUuid($uuid)->first();

            if (!$data) {
                throw new Exception('data not found');
            }

            return $data->delete();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }
}
