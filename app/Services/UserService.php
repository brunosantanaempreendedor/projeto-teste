<?php

namespace App\Services;

use App\Models\User as Model;
use Exception;

class UserService
{
    protected $data;

    public function __construct(Model $data)
    {
        $this->data = $data;
    }

    function findAll($params = false)
    {
        try {
            $query = $this->data->with('account');

            if (isset($params['permission'])) {
                $permission = is_array($params['permission']) ? $params['permission'] : [$params['permission']];
                $query = $query->whereIn('permission', $permission);
            }

            if (isset($params['account_id'])) {
                if (!empty($params['include_unassigned'])) {
                    $query = $query->where(function ($sub) use ($params) {
                        $sub->where('account_id', $params['account_id'])
                            ->orWhereNull('account_id');
                    });
                } else {
                    $query = $query->where('account_id', $params['account_id']);
                }
            }

            return $query->orderByDesc('created_at')->get();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function count($params = false)
    {
        try {
            $query = $this->data;

            if (isset($params['permission'])) {
                $permission = is_array($params['permission']) ? $params['permission'] : [$params['permission']];
                $query = $query->whereIn('permission', $permission);
            }

            if (isset($params['account_id'])) {
                if (!empty($params['include_unassigned'])) {
                    $query = $query->where(function ($sub) use ($params) {
                        $sub->where('account_id', $params['account_id'])
                            ->orWhereNull('account_id');
                    });
                } else {
                    $query = $query->where('account_id', $params['account_id']);
                }
            }

            return $query->orderByDesc('created_at')->count();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function findById($uuid)
    {
        try {
            return  $this->data->with(['account'])->whereUuid($uuid)->first();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function store($request)
    {
        try {
            $data =  $this->data->create($request);
            return response()->json(['success' => 'Operation completed successfully', 'response' => $data], 201);
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function create($request)
    {
        try {
            return $this->data->create($request);
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function update($uuid, $request)
    {
        try {
            $this->data->whereUuid($uuid)->update($request);
            return response()->json(['success' => 'Operation completed successfully'], 200);
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    function destroy($uuid)
    {
        try {
            $this->data->whereUuid($uuid)->delete();
            return response()->json(['success' => 'Operation completed successfully'], 200);
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }
}
