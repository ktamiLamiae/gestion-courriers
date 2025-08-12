<x-employe-layout>
    <div class="container mx-auto p-4">
        <h2 class="text-xl font-bold mb-4">Détails du courrier</h2>

        <div class="bg-white shadow-md rounded-lg p-6">
            <p class="mb-2"><strong>Référence :</strong> {{ $courrier->reference_number }}</p>
            <p class="mb-2"><strong>Titre :</strong> {{ $courrier->titre }}</p>
            <p class="mb-2"><strong>Statut :</strong> 
                <span class="px-2 py-1 rounded bg-gray-200">
                    {{ $courrier->status->nom }}
                </span>
            </p>
            <p class="mb-2"><strong>Contenu :</strong> {{ $courrier->contenu }}</p>
            <p class="mb-2"><strong>Date de création :</strong> {{ $courrier->created_at->format('d/m/Y H:i') }}</p>

            <a href="{{ route('employe.courriers.index') }}" 
               class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                Retour à la liste
            </a>
        </div>
    </div>
</x-employe-layout>
