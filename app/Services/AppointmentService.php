<?php

namespace App\Services;

use App\Models\Appointment as Model;
use Exception;

class AppointmentService
{
    protected $data;

    public function __construct(Model $data)
    {
        $this->data = $data;
    }

    public function findAll($params = false)
    {
        try {
            $query = $this->data->with(['professional', 'requested', 'requester']);

            if (!empty($params['user_profissional_id'])) {
                $query->where('user_profissional_id', $params['user_profissional_id']);
            }

            if (!empty($params['user_requested_id'])) {
                $query->where('user_requested_id', $params['user_requested_id']);
            }

            if (!empty($params['user_request_id'])) {
                $query->where('user_request_id', $params['user_request_id']);
            }

            if (!empty($params['date_from'])) {
                $query->whereDate('date', '>=', $params['date_from']);
            }

            if (!empty($params['date_to'])) {
                $query->whereDate('date', '<=', $params['date_to']);
            }

            return $query->orderBy('date')->orderBy('time')->get();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    public function findById($uuid)
    {
        try {
            return $this->data->whereUuid($uuid)->with(['professional', 'requested', 'requester'])->first();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    public function store($request)
    {
        try {
            return $this->data->create($request);
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    public function update($uuid, $request)
    {
        try {
            $data = $this->data->whereUuid($uuid)->first();

            if (!$data) {
                throw new Exception('agendamento não encontrado');
            }

            $data->update($request);
            return $data->fresh();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    public function destroy($uuid)
    {
        try {
            $data = $this->data->whereUuid($uuid)->first();

            if (!$data) {
                throw new Exception('agendamento não encontrado');
            }

            return $data->delete();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }
}
