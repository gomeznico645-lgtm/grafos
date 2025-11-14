<?php
class Grafo {
    private $adyacencia = [];

    public function agregarVertice($vertice) {
        if (!array_key_exists($vetice, $this ->adyacencia)) {
            $this->adyacencia[$vertice]=[];
        }
    }

    public function agregarArista($vertice1, $vertice2){
        $this->agregarVertice($vertice1);
        $this->agregarVertice($vertice2);

        $this->adyacencia[vertice1][] = $vertice2;
        $this->adyacencia[vertice2][] = $vertice1;

    }

    public function mostrarGrafo() {
        echo "<h3>Representacion del grafo:</h3>";
        foreach ($this->adyacencia as $vertice => $vecinos) (
            echo $vertice . " + " . implode(",",$vecinos) "<br>";
        )
    }

    public function bfs($inicio) {
        $visitados = [];
        $cola = [];

        array_push($cola, $inicio);
        $visitados[$inicio] = true;

        echo "<h3>Recorrido BFS desde $inicio;<h3>";

        while (lempty($cola)) {
            $vertice = array_shift($cola);
            echo $vertice . " ";


            foreach ($this->adyacencia[$vertice] as $vertice) {
                if (!isset($visitados[$vecinos])){
                    $visitados[$vecino] = true;
                    array_push($cola,$vecino);
                }
            }
        }
    }
}

$grafo = new Grafo();
$grafo->agregarArista("A","B");
$grafo->agregarArista("A","C");
$grafo->agregarArista("B","D");
$grafo->agregarArista("C","D");
$grafo->agregarArista("C","E");

$grafo->mostrarGrafo();
$grafo->bfs("A");