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




        
            $parking=null;
            if(isset($_GET["parking"]))
            {
                if($_GET["parking"]==1){
                    $parking = true;
                }else if($_GET["parking"]==0){
                    $parking = false;
                }
            }
            
        
            $voto = 0;
            if(isset($_GET["vote"])&& is_numeric($_GET["vote"]) && $_GET["vote"]>0 ){
                $voto = (int) $_GET["vote"];
            }
          
        
        ?>


<img src="./img/hero.png" alt="Hero banner Hotel" class="w-100 object-fit-cover" style ="height:400px">

<div class="container pt-5">
    <h1 class="pb-5 text-center">SCEGLI L'HOTEL PERFETTO PER TE</h1>

 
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
            <th>Nome</th>
        <th>Descrizione</th>
        <th>Parcheggio</th>     
        <th>Voto</th>   
        <th>Distanza dal centro</th>
    </tr>
    </thead>
    <tbody>
        <?php
        foreach($hotels as $hotel){
            //se l'utente sscegli il parcheggio
            if($parking !==null){

            
                if($hotel["parking"] !== $parking){
                    
                continue;
                }
            }

            if($hotel["vote"] < $voto){
                continue;

            }
        ?>  
        <tr>
            <td><?php echo $hotel["name"] ?></td>
            <td><?php echo $hotel["description"] ?></td>
            <td><?php echo$hotel["parking"]? "presente":"assente" ?></td>
            <td><?php echo $hotel["vote"] ?></td>
            <td><?php echo $hotel["distance_to_center"] ?></td>

    
        </tr>

        <?php
        }
        ?>
    </tbody>
</table>
</div> 
    </body>
</html>