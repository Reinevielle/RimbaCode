
@extends('layouts.app')

@section('title', 'Jelajahi Rimba - Rimba Code')

@section('content')

<section class="page-banner">
    <h1>🌳 Jelajahi Dunia Rimba</h1>
    <p>
        Kenali berbagai makhluk hidup dan hubungan
        rantai makanan dalam ekosistem.
    </p>
</section>

<section>
    <div class="container">

        <h2 class="section-heading">
            Jalur Rantai Makanan
        </h2>

        <p class="section-description">
            Data berikut diambil langsung dari
            REST API Rimba Code.
        </p>

        <div id="food-chain-container"
             class="grid-2">

            <div class="card">
                <p>🌱 Memuat data rantai makanan...</p>
            </div>

        </div>

        <p id="api-message"
           style="text-align:center; margin-top:25px;">
        </p>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById(
        'food-chain-container'
    );

    const message = document.getElementById(
        'api-message'
    );

    async function loadFoodChains() {

        try {

            const response = await fetch(
                "{{ url('/api/food-chains') }}"
            );

            if (!response.ok) {
                throw new Error(
                    'HTTP Error: ' + response.status
                );
            }

            const result = await response.json();

            if (!result.success || !Array.isArray(result.data)) {
                throw new Error('Format data API tidak sesuai.');
            }

            container.replaceChildren();

            if (result.data.length === 0) {
                message.textContent =
                    'Belum ada data rantai makanan.';
                return;
            }

            result.data.forEach(chain => {

                const card = document.createElement('div');
                card.className = 'card';

                const title = document.createElement('h3');
                title.textContent = chain.title;

                const description = document.createElement('p');
                description.textContent = chain.description || '';

                const habitat = document.createElement('p');
                habitat.textContent =
                    'Habitat: ' + (chain.habitat || '-');

                const steps = document.createElement('div');
                steps.className = 'food-chain';

                const heading = document.createElement('strong');
                heading.textContent = 'Urutan rantai makanan:';
                steps.appendChild(heading);

                (chain.steps || []).forEach(step => {

                    const item = document.createElement('p');

                    const name = typeof step === 'string'
                        ? step
                        : step.name;

                    item.textContent = name || '-';

                    steps.appendChild(item);
                });

                card.appendChild(title);
                card.appendChild(description);
                card.appendChild(habitat);
                card.appendChild(steps);

                container.appendChild(card);

            });

            message.textContent =
                'Berhasil memuat ' +
                result.data.length +
                ' jalur rantai makanan!';

        } catch (error) {

            console.error('API Error:', error);

            message.textContent =
                'Gagal mengambil data. Periksa koneksi API.';

        }
    }

    loadFoodChains();

});
</script>

@endsection
