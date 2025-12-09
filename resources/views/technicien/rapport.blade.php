<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📝 Rapport d'Intervention : {{ $intervention->client->nom_entreprise }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('rapport.store', $intervention->id) }}">
                    @csrf

                    <!-- Description du travail -->
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Description du travail effectué</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $intervention->description }} - Travail terminé avec succès.</textarea>
                    </div>

                    <!-- Zone de Signature -->
                    <div class="mb-6">
                        <label class="block font-bold mb-2">Signature du Client (Doigt ou Souris)</label>
                        <div class="border-2 border-dashed border-gray-400 rounded-lg flex justify-center bg-gray-50">
                            <canvas id="signature-pad" class="w-full h-64 touch-none"></canvas>
                        </div>
                        <button type="button" id="clear" class="text-sm text-red-600 mt-2 underline">Effacer et recommencer</button>
                        
                        <!-- Champ caché qui va contenir l'image encodée -->
                        <input type="hidden" name="signature" id="signature-input">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" id="submit-btn" class="bg-green-600 text-white px-6 py-3 rounded font-bold hover:bg-green-700">
                            ✅ Valider et Clôturer
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Script pour gérer le dessin -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        var canvas = document.getElementById('signature-pad');
        
        // Ajuster la taille du canvas
        function resizeCanvas() {
            var ratio =  Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }
        window.onresize = resizeCanvas;
        resizeCanvas();

        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)' // Fond transparent
        });

        document.getElementById('clear').addEventListener('click', function () {
            signaturePad.clear();
        });

        // Au moment d'envoyer, on met le dessin dans l'input caché
        document.getElementById('submit-btn').addEventListener('click', function (e) {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert("Le client doit signer avant de valider !");
            } else {
                var data = signaturePad.toDataURL('image/png');
                document.getElementById('signature-input').value = data;
            }
        });
    </script>
</x-app-layout>