<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactForm;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactAdminMail;
use App\Mail\ContactUserMail;

class contactFormController extends Controller
{
    function submit(Request $req)
    {
        $validator = Validator::make(
            $req->all(),
            [
                'name' => 'required|string',
                'email' => 'required|email|unique:contact_forms,email',
                'subject' => 'required|string',
                'message' => 'required|string'
            ]
        );
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $data = $validator->validated();

        $contact = ContactForm::create($data);
        if ($contact) {
            //send email to admin
            Mail::to('shivam28203@gmail.com')->send(new ContactAdminMail($data));
            //send confirmation mail to user
            Mail::to($data['email'])->send(new contactUserMail($data));
            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully',
            ]);
        }

    }
}
