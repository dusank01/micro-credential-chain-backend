<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlockchainRecord;
use Illuminate\Support\Facades\Log;

class BlockchainRecordController extends Controller
{
    /**
     * 🔹 GET /api/blockchain-records
     * Vraća sve blockchain zapise sa povezanim korisnikom i sertifikatom.
     */
    public function index()
    {
        try {
            $records = BlockchainRecord::with(['user', 'certificate.organization'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($records);
        } catch (\Throwable $e) {
            Log::error('❌ Greška pri dohvatanju blockchain zapisa:', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Greška pri učitavanju blockchain zapisa.'], 500);
        }
    }

    /**
     * 🔹 POST /api/blockchain-records
     * Kreira novi blockchain zapis nakon izdavanja sertifikata.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'certificate_id' => 'required|exists:certificates,id',
            'issuer_address' => 'required|string|max:255',
            'earner_address' => 'required|string|max:255',
            'tx_hash'        => 'required|string|max:255|unique:blockchain_records,tx_hash',
            'token_uri'      => 'nullable|string|max:255',
        ]);

        try {
            $record = BlockchainRecord::create($validated);

            Log::info('✅ Blockchain zapis kreiran:', $record->toArray());

            return response()->json([
                'message' => 'Blockchain record successfully stored',
                'record'  => $record
            ], 201);

        } catch (\Throwable $e) {
            Log::error('❌ Greška pri čuvanju blockchain zapisa:', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Greška pri upisu u bazu.'], 500);
        }
    }

    /**
     * 🔹 GET /api/blockchain-records/{id}
     * Vraća pojedinačan zapis sa relacijama.
     */
    public function show($id)
    {
        $record = BlockchainRecord::with(['user', 'certificate.organization'])->findOrFail($id);
        return response()->json($record);
    }

    /**
     * 🔹 PUT /api/blockchain-records/{id}
     * Ažurira postojeći blockchain zapis.
     */
    public function update(Request $request, $id)
    {
        $record = BlockchainRecord::findOrFail($id);

        $validated = $request->validate([
            'issuer_address' => 'sometimes|string|max:255',
            'earner_address' => 'sometimes|string|max:255',
            'tx_hash'        => 'sometimes|string|max:255',
            'token_uri'      => 'sometimes|string|max:255',
        ]);

        $record->update($validated);

        Log::info("🛠️ Ažuriran blockchain zapis ID {$id}", $validated);

        return response()->json([
            'message' => 'Blockchain record updated successfully',
            'record'  => $record
        ]);
    }

    /**
     * 🔹 DELETE /api/blockchain-records/{id}
     * Briše blockchain zapis iz baze.
     */
    public function destroy($id)
    {
        $record = BlockchainRecord::findOrFail($id);
        $record->delete();

        Log::info("🗑️ Blockchain zapis obrisan ID {$id}");

        return response()->json(['message' => 'Blockchain record deleted successfully']);
    }
}
