<?php
    $projetos = [
        ["id" => 1, "nome" => "Site da Biblioteca", "status" => "Em andamento"],
        ["id" => 2, "nome" => "Sistema de Login", "status" => "Concluído"],
    ];


    $projetos[] = ["id" => 3, "nome" => "Aplicativo Escolar", "status" => "Pendente"];

    echo "<br><p>Projetos cadastrados: <p>" . count($projetos);

    foreach($projetos as $proj) {
        switch ($proj["status"]) {
            case "Pendente":
                $background_color = "red";
                break;

            case "Em andamento":
                $background_color = "yellow";
                break;
            
            case "Concluído":
                $background_color = "green";
                break;
            
            default:
                $background_color = "red";
                break;
        }
        echo "<p style=\"background-color: $background_color;\">";
        echo $proj["nome"];
        echo "</p>";
    }
?>