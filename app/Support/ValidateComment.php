<?php

namespace App\Support;

use Illuminate\Http\Request;

trait ValidateComment
{
    public function validateInput(Request $request)
    {
        $commentableType = null;
        $commentableId = null;

        return [
            'commentable_type' => $commentableType,
            'commentable_id' => $commentableId,
        ];
    }
}
