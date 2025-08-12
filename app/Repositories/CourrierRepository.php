<?php

namespace App\Repositories;

use App\Models\Courrier;
use App\Models\PieceJointe;
use App\Models\HistoriqueStatut;
use App\Models\Archive;
use Illuminate\Support\Facades\Log;

class CourrierRepository implements CourrierRepositoryInterface
{
    
    public function saveOrUpdate($criteria = [], $data = [])
    {
        try {
            // $courrier = Courrier::updateOrCreate($criteria, $data);
            $validatedData = collect($data)->except('file');

            if (!empty($criteria)) {
                $courrier = Courrier::updateOrCreate($criteria, $validatedData->toArray());
            } else {
                $courrier = Courrier::create($validatedData->toArray());
            }

            if (isset($data['file'])) {
                if ($courrier->pieceJointe) {
                    $filePath = public_path('storage/' . $courrier->pieceJointe->file_path);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $courrier->pieceJointe->delete();
                }

                $fileName = $this->storeFile($data['file'], 'courriers');
                PieceJointe::updateOrCreate(
                    ['courrier_id' => $courrier->id],
                    [
                        'file_path' => 'courriers/' . $fileName,
                        'file_name' => $fileName,
                    ]
                );
            }
            if (isset($data['statut_id']) && $courrier->statut_id !== $data['statut_id']) {
                HistoriqueStatut::create([
                    'courrier_id' => $courrier->id,
                    'statut_id' => $data['statut_id'],
                    'date_statut' => now(),
                ]);
            }
            if (isset($data['statut_id']) && $data['statut_id'] == 4) {
                Archive::updateOrCreate(
                    ['courrier_id' => $courrier->id],
                    ['date_archivage' => now()]
                );
            } else {
                Archive::where('courrier_id', $courrier->id)->delete();
            }
            if (isset($data['statut_id']) && $data['statut_id'] == 5) {
                $courrier->update([
                    'commentaire' => $data['commentaire'] ?? null,
                ]);
            }
            return $courrier;
        } catch (\Exception $e) {
            Log::error('Error during courrier saveOrUpdate: ' . $e->getMessage());
            throw $e;
        }
    }

    public function storeFile($file)
    {
        $fileName = time() . '.' . $file->extension();
        $file->storeAs('courriers', $fileName, 'public');
        return $fileName;
    }

    public function handleStatut(Courrier $courrier, $statutId) {}
}
