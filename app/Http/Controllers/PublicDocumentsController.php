<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exceptions\ErrorException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use App\Notifications\UserNotification;


class PublicDocumentsController extends Controller
{
    public function PublicOfferta () {
        return view('PublicDocuments.PublicOfferta');
    }

    public function UsersAgreement () {
        return view('PublicDocuments.UsersAgreement');
    }
    public function FAQs () {
        return view('PublicDocuments.FAQs');
    }
}
