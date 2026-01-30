<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

$token = Str::random(64);

class PugitoDocumentController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate PDF
        $request->validate([
            'document' => 'required|mimes:pdf'
        ]);

        // 2. Store file
        $path = $request->file('document')->store('documents');

        // 3. Insert into documents table
        DB::table('documents')->insert(['user_id' => auth()->id() ?? 1,
            'file_path' => $path,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'message' => 'Document created successfully'
        ]);
    }
}

public function addSigners(Request $request, $id)
{
    // 1. Validate signer emails
    $request->validate([
        'emails' => 'required|array',
        'emails.*' => 'required|email'
    ]);

    // 2. Insert signers
    foreach ($request->emails as $email) {
        DB::table('document_signers')->insert([
            'document_id' => $id,
            'email' => $email,
            'token' => $token,          
             'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    return response()->json([
        'message' => 'Signers added successfully'
    ]);
}

public function send($id)
{
    // 1. Check document exists
    $document = DB::table('pugito_sign_documents')->where('id', $id)->first();

    if (!$document) {
        abort(404, 'Document not found');
    }

    // 2. Change status to sent
    DB::table('pugito_sign_documents')
        ->where('id', $id)
        ->update([
            'status' => 'sent',
            'sent_at' => now()
        ]);

    // 3. (Later) trigger email / GlobalSign

    return redirect()->back()->with('success', 'Document sent successfully');
}

$link = url('/sign/' . $token);

