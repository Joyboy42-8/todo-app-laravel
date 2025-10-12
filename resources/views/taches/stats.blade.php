<x-app>
    <x-slot:title>Statistiques</x-slot:title>

    <section class="grid grid-cols-2 gap-5">
        <section class="flex flex-col gap-6">
            <article class="rounded-xl shadow-lg p-5 flex justify-between item-center">
                <h3>Total des taches</h3>
                <p>{{ $total }}</p>
            </article>
            <article class="rounded-xl shadow-lg p-5 flex justify-between item-center">
                <h3>Taches à Faire</h3>
                <p class="text-warning">{{ $stats["tachesTodo"] }}</p>
            </article>
            <article class="rounded-xl shadow-lg p-5 flex justify-between item-center">
                <h3>Taches Terminées</h3>
                <p class="text-success">{{ $stats["tachesTermines"] }}</p>
            </article>
            <article class="rounded-xl shadow-lg p-5 flex justify-between item-center">
                <h3>Taches Supprimées</h3>
                <p class="text-error">{{ $stats["tachesSupprimes"] }}</p>
            </article>
        </section>
        <article class="card border border-accent rounded-xl">
            <div class="card-body">
                <h4 class="card-title">Taches par Jour</h4>
                <canvas id="g3"></canvas>
            </div>
        </article>
        <article class="card border border-accent rounded-xl">
            <div class="card-body">
                <h4 class="card-title">Répartition par priorité</h4>
                <canvas id="g1"></canvas>
            </div>
        </article>
        <article class="card border border-accent rounded-xl">
            <div class="card-body">
                <h4 class="card-title">Répartition par Statut</h4>
                <canvas id="g2"></canvas>
            </div>
        </article>
    </section>

    @push("script")
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
        <script>
            const ctx1 = document.getElementById("g1");
            const ctx2 = document.getElementById("g2");
            const ctx3 = document.getElementById("g3");
            const data = @json($priorite);
            const stats = @json($stats);
            const tachesParJour = @json($tachesParJour);

            new Chart(ctx1, {
                type: "doughnut",
                data: {
                    labels: Object.keys(data),
                    datasets: [
                        {
                            data: Object.values(data),
                            backgroundColor: ["#36A2EB", "#FF6384", "#FFCE56"]
                        }
                    ],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: "bottom" }
                    }
                }
            });
        
            new Chart(ctx2, {
                type: "doughnut",
                data: {
                    labels: Object.keys(stats),
                    datasets: [
                        {
                            data: Object.values(stats),
                            backgroundColor: ["#36A2EB", "#FF6384", "#FFCE56"]
                        }
                    ],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: "bottom" }
                    }
                }
            });

            new Chart(ctx3, {
                type: "line",
                data: {
                    labels: Object.keys(tachesParJour),
                    datasets: [
                        {
                            data: Object.values(tachesParJour),
                            backgroundColor: "#FFCE56",
                            borderColor: "#fff",
                            tension: 0.5,
                            fill: true,
                            pointRadius: 6,
                            borderWidth: 3,
                        }
                    ],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: "bottom" }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: "easeInOutQuad",
                    }
                }
            });
        </script>
    @endpush
</x-app>