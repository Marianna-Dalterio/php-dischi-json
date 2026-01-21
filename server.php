<?php
//leggo il file .json
$read_json = file_get_contents('./dischi.json');


//salvo la lista in formato php con la funzione json_decode, assegno due valori (array, true) per cambiare modalità di accesso ai dati ovvero per generare array associativo
$dischi_array = json_decode($read_json, true);

//controllo che siano presenti dati dal form 
if (isset($_POST["titolo"])) {

    //controllo che i campi non siano vuoti
    if (!empty($_POST["titolo"]) && !empty($_POST["artista"])) {

        //array del nuovo disco
        $new_disco = [
            "titolo" => $_POST["titolo"],
            "artista" => $_POST["artista"],
            "cover"   => "./images/vinile.jpg", // Valore temporaneo
            "anno" => (int)$_POST["anno"],
            "genere" => $_POST["genere"]
        ];

        //aggiungo nuovo array a quello esistente
        $dischi_array[] = $new_disco;

        //trasformo tutto in stringa json di nuovo e salvo nel file dischi.json
        $new_disco_json = json_encode($dischi_array, JSON_PRETTY_PRINT);
        $update_json = file_put_contents("./dischi.json", $new_disco_json);

        //torno automaticamente alla pagina principale per vedere il risultato
        header("Location: ./index.php");
        exit;
    } else {
        //altrimenti se i campi sono vuoti 
        header("Location: ./index.php?error=campi_vuoti");
        exit;
    }
}
