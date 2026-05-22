<?php

namespace App\Http\Controllers\API\SuperAdmin;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Models\AddOn;
use Illuminate\Http\Request;

class AddOnAPIController extends AppBaseController
{
    public function addOnsData()
    {
        $addOnDatas = AddOn::all();

        if (!$addOnDatas) {
            return $this->sendError('No Slack Integration data found.');
        }

        foreach ($addOnDatas as $addOnData) {
            $data[] = [
                'id' => $addOnData->id,
                'name' => $addOnData->name,
                'status' => $addOnData->status,
            ];
        }

        return $this->sendResponse($data, 'Add Ons Data Retrieve Successfully.');
    }
}
