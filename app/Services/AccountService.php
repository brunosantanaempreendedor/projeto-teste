<?php

namespace App\Services;

use App\Models\Account as Model;
use Exception;

class AccountService
{
    protected $data;

    public function __construct(Model $data)
    {
        $this->data = $data;
    }

    /**
     * Find all accounts with optional filters.
     *
     * @param array|false $params
     * @return mixed
     */
    public function findAll($params = false)
    {
        try {
            $query = $this->data;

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
     * Find account by UUID.
     *
     * @param string $uuid
     * @return mixed
     */
    public function findById($uuid)
    {
        try {
            return $this->data->whereUuid($uuid)->first();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    public function findByTransactionId($transactionId)
    {
        try {
            return $this->data->where('transaction_id', $transactionId)->first();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Create a new account.
     *
     * @param array $request
     * @return mixed
     */
    public function store($request)
    {
        try {
            // Clean document (remove non-numeric characters)
            if (isset($request['document'])) {
                $request['document'] = preg_replace('/\D/', '', $request['document']);
            }

            // Clean phone (remove non-numeric characters)
            if (isset($request['phone'])) {
                $request['phone'] = preg_replace('/\D/', '', $request['phone']);
            }

            $data = $this->data->create($request);
            return $data;
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Update an account.
     *
     * @param string $uuid
     * @param array $request
     * @return mixed
     */
    public function update($uuid, $request)
    {
        try {
            $account = $this->data->whereUuid($uuid)->first();

            if (!$account) {
                throw new Exception('Account not found');
            }

            // Clean document (remove non-numeric characters)
            if (isset($request['document'])) {
                $request['document'] = preg_replace('/\D/', '', $request['document']);
            }

            // Clean phone (remove non-numeric characters)
            if (isset($request['phone'])) {
                $request['phone'] = preg_replace('/\D/', '', $request['phone']);
            }

            $account->update($request);
            return $account->fresh();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Delete an account (soft delete).
     *
     * @param string $uuid
     * @return mixed
     */
    public function destroy($uuid)
    {
        try {
            $account = $this->data->whereUuid($uuid)->first();

            if (!$account) {
                throw new Exception('Account not found');
            }

            return $account->delete();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Restore a soft deleted account.
     *
     * @param string $uuid
     * @return mixed
     */
    public function restore($uuid)
    {
        try {
            $account = $this->data->withTrashed()->whereUuid($uuid)->first();

            if (!$account) {
                throw new Exception('Account not found');
            }

            return $account->restore();
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }

    /**
     * Check if email already exists.
     *
     * @param string $email
     * @param string|null $excludeUuid
     * @return bool
     */
    public function emailExists($email, $excludeUuid = null)
    {
        try {
            $query = $this->data->byEmail($email);

            if ($excludeUuid) {
                $query->where('uuid', '!=', $excludeUuid);
            }

            return $query->exists();
        } catch (Exception $th) {
            return false;
        }
    }

    /**
     * Check if document already exists.
     *
     * @param string $document
     * @param string|null $excludeUuid
     * @return bool
     */
    public function documentExists($document, $excludeUuid = null)
    {
        try {
            $cleanDocument = preg_replace('/\D/', '', $document);
            $query = $this->data->byDocument($cleanDocument);

            if ($excludeUuid) {
                $query->where('uuid', '!=', $excludeUuid);
            }

            return $query->exists();
        } catch (Exception $th) {
            return false;
        }
    }
}
