<?php

public function view($token)
{
    $signer = DB::table('pugito_sign_signers')
        ->where('token', $token)
        ->first();

    if (!$signer) {
        abort(403, 'Invalid or expired link');
    }

    $document = DB::table('pugito_sign_documents')
        ->where('id', $signer->document_id)
        ->first();

    return view('signer.view', compact('document', 'signer'));
}

public function sign($token)
{
    $signer = DB::table('pugito_sign_signers')
        ->where('token', $token)
        ->first();

    DB::table('pugito_sign_signers')
        ->where('id', $signer->id)
        ->update([
            'status' => 'signed',
            'signed_at' => now()
        ]);

    return view('signer.success');
}