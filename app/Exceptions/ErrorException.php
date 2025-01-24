<?php

namespace App\Exceptions;

use Exception;

class ErrorException extends Exception
{
    public function context()
    {
        return ['data' => 'data'];
    }

    
    public function render()
    {
        return 'my_ferst_Exception';
    }
}
