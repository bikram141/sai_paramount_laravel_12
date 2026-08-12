<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class ProductNotFoundException extends Exception
{
    protected int $id;

    public function __construct(int $id)
    {
        $this->id = $id;

        parent::__construct("Product with ID {$id} not found.", 404);
    }

    public function render(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
        ], 404);
    }
}
