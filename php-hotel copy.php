<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Php-hotel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    
    <body>
        <?php
            $hotels = [
                [
                    'name' => 'Hotel Belvedere',
                    'description' => 'Hotel Belvedere Descrizione',
                    'parking' => true,
                    'vote' => 4,
                    'distance_to_center' => 10.4
                ],
                [
                    'name' => 'Hotel Futuro',
                    'description' => 'Hotel Futuro Descrizione',
                    'parking' => true,
                    'vote' => 2,
                    'distance_to_center' => 2
                ],
                [
                    'name' => 'Hotel Rivamare',
                    'description' => 'Hotel Rivamare Descrizione',
                    'parking' => false,
                    'vote' => 1,
                    'distance_to_center' => 1
                ],
                [
                    'name' => 'Hotel Bellavista',
                    'description' => 'Hotel Bellavista Descrizione',
                    'parking' => false,
                    'vote' => 5,
                    'distance_to_center' => 5.5
                ],
                [
                    'name' => 'Hotel Milano',
                    'description' => 'Hotel Milano Descrizione',
                    'parking' => true,
                    'vote' => 2,
                    'distance_to_center' => 50
                ],
            ];

            // LOGICA DI FILTRAGGIO
            $filtered_hotels = $hotels;

            // Filtro Parcheggio: se è settato e non è "all"
            if (isset($_GET['parking']) && $_GET['parking'] !== 'all' && $_GET['parking'] !== '') {
                $temp = [];

                $parking_needed = $_GET['parking'] === '1'; // trasforma stringa "1" in true e "0" in false


                foreach ($filtered_hotels as $hotel) {
                    if ($hotel['parking'] === $parking_needed) {
                        $temp[] = $hotel;
                    }
                }
                $filtered_hotels = $temp;
            }

            // Filtro Voto: se è settato
            if (isset($_GET['vote']) && $_GET['vote'] !== '') {
                $temp = [];
                $min_vote = (int)$_GET['vote'];
                foreach ($filtered_hotels as $hotel) {
                    if ($hotel['vote'] >= $min_vote) {
                        $temp[] = $hotel;
                    }
                }
                $filtered_hotels = $temp;
            }
        ?>

        <div class="container py-5">
            <form action="" method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Parcheggio</label>
                    <select name="parking" class="form-select">
                        <option value="all">Tutti</option>
                        <option value="1">Con parcheggio</option>
                        <option value="0">Senza parcheggio</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Voto Minimo</label>
                    <select name="vote" class="form-select">
                        <option value="">Qualsiasi</option>
                        <option value="1">1 Stella</option>
                        <option value="2">2 Stelle</option>
                        <option value="3">3 Stelle</option>
                        <option value="4">4 Stelle</option>
                        <option value="5">5 Stelle</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtra Risultati</button>
                </div>
            </form>

            <table class="table table-striped border">
                <thead>
                    <tr>
                        <?php
                            // Nomi colonne presi dal primo hotel disponibile
                            if (!empty($filtered_hotels)) {
                                foreach ($filtered_hotels[0] as $key => $value) {
                                    echo "<th>" . ucfirst(str_replace('_', ' ', $key)) . "</th>";
                                }
                            }
                        ?>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        foreach($filtered_hotels as $hotel) {
                            echo "<tr>";
                            foreach($hotel as $value) {
                                // Se il valore è booleano stampiamo Sì/No
                                $displayValue = is_bool($value) ? ($value ? 'Sì' : 'No') : $value;
                                echo "<td>" . $displayValue . "</td>";
                            }
                            echo "</tr>";
                        }
                    ?>             
                </tbody>
            </table>

            <?php if (empty($filtered_hotels)): ?>
                <div class="alert alert-info">Nessun hotel trovato con questi criteri.</div>
            <?php endif; ?>
        </div>
    </body>
</html>