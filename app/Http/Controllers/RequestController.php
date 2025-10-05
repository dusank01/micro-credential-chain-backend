<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request as HttpRequest;
use App\Models\Request;
use Illuminate\Support\Facades\Log;

class RequestController extends Controller
{
    /**
     * 🔹 Vrati sve zahteve sa povezanim korisnikom i sertifikatom.
     */
    public function index()
    {
        try {
            $requests = Request::with([
                'user',
                'certificate.organization'
            ])
            ->select(
                'id',
                'user_id',
                'certificate_id',
                'status',
                'blockchain_tx_hash',
                'token_uri',
                'blockchain_request_id',
                'created_at',
                'updated_at'
            )
            ->get();

            return response()->json($requests);
        } catch (\Throwable $e) {
            Log::error('❌ Greška pri dohvatanju zahteva:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Greška pri učitavanju zahteva.'], 500);
        }
    }

    /**
     * 🔹 Kreiraj novi zahtev (kad student pošalje zahtev).
     */
    public function store(HttpRequest $request)
    {
        Log::info('📩 Novi zahtev primljen:', $request->all());

        $validated = $request->validate([
            'user_id'                => 'required|exists:users,id',
            'certificate_id'         => 'required|exists:certificates,id',
            'blockchain_request_id'  => 'nullable|integer',
        ]);

        try {
            $req = Request::create([
                'user_id' => $validated['user_id'],
                'certificate_id' => $validated['certificate_id'],
                'status' => 'pending',
                'blockchain_request_id' => $validated['blockchain_request_id'] ?? null,
                'token_uri' => null,
                'blockchain_tx_hash' => null,
            ]);

            Log::info('✅ Zahtev uspešno kreiran:', $req->toArray());
            return response()->json($req, 201);

        } catch (\Throwable $e) {
            Log::error('❌ Greška pri kreiranju zahteva:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Greška pri čuvanju zahteva.'], 500);
        }
    }

    /**
     * 🔹 Prikaži pojedinačan zahtev.
     */
    public function show($id)
    {
        $req = Request::with(['user', 'certificate.organization'])->findOrFail($id);
        return response()->json($req);
    }

    /**
     * 🔹 Ažuriraj zahtev (npr. nakon izdavanja sertifikata).
     */
    public function update(HttpRequest $request, $id)
    {
        $req = Request::findOrFail($id);

        $fields = $request->only([
            'status',
            'blockchain_tx_hash',
            'token_uri',
            'blockchain_request_id'
        ]);

        Log::info("🛠️ Ažuriranje zahteva ID {$id}", $fields);

        $req->update($fields);

        return response()->json($req);
    }

    /**
     * 🔹 Obriši zahtev.
     */
    public function destroy($id)
    {
        $req = Request::findOrFail($id);
        $req->delete();

        return response()->json(['message' => 'Request deleted successfully']);
    }

    /**
     * 🔹 Obeleži zahtev kao izdat.
     */
    public function issue($id, HttpRequest $request)
    {
        $req = Request::findOrFail($id);

        if ($req->status !== 'pending') {
            return response()->json(['error' => 'Request already processed'], 400);
        }

        $validated = $request->validate([
            'blockchain_tx_hash' => 'required|string',
            'token_uri' => 'nullable|string',
        ]);

        $req->update([
            'status' => 'issued',
            'blockchain_tx_hash' => $validated['blockchain_tx_hash'],
            'token_uri' => $validated['token_uri'] ?? $req->token_uri,
        ]);

        Log::info("🏁 Sertifikat izdat za zahtev ID {$id}", [
            'tx' => $validated['blockchain_tx_hash'],
            'uri' => $req->token_uri,
        ]);

        return response()->json([
            'message' => 'Certificate issued successfully',
            'request' => $req
        ]);
    }
}
